<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Extension;
use App\Models\Notification;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; 
use App\Mail\RegistrationApproved;   
use Illuminate\Support\Facades\Log;   

class AdminController extends Controller
{
        public function dashboard()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('home')->with('error', 'Akses tidak diizinkan.');
        }

        $totalBooks = Book::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $overdueBooks = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->with('book', 'user')
            ->get();
            
        // Ubah query ini untuk mencakup peminjaman dari keranjang
        $pendingBorrowings = Borrowing::whereIn('status', ['booked', 'checkout']) // tambahkan status checkout atau status lain yang relevan
            ->with('book', 'user')
            ->get();
            
        $pendingExtensions = Extension::where('status', 'pending')
            ->with('borrowing.book', 'borrowing.user')
            ->get();

        // Tambahkan query untuk semua user
        $users = User::all();
        
        return view('admin.dashboard', compact('totalBooks', 'activeBorrowings', 'overdueBooks', 'pendingBorrowings', 'pendingExtensions', 'users'));
    }

    public function confirmBorrowing(Request $request, Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        // Set due_date otomatis 7 hari dari sekarang
        $dueDateTime = now()->addDays(7);

        $borrowing->update([
            'status' => 'borrowed',
            'borrowed_at' => now(),
            'due_date' => $dueDateTime,
        ]);

        // Update status antrean (queue) jika ada yang statusnya 'processed'
        $queue = \App\Models\Queue::where('user_id', $borrowing->user_id)
            ->where('book_id', $borrowing->book_id)
            ->whereIn('status', ['waiting', 'processed'])
            ->first();

        if ($queue) {
            $queue->status = 'borrowed';
            $queue->save();
        }

        Notification::create([
            'user_id' => $borrowing->user_id,
            'type' => 'booking_confirmation',
            'message' => "Peminjaman buku '{$borrowing->book->title}' telah dikonfirmasi. Jatuh tempo: {$dueDateTime->format('Y-m-d H:i')}.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Peminjaman dikonfirmasi.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        // Update status peminjaman
        $borrowing->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // Kembalikan stok buku
        $book = $borrowing->book;
        $book->increment('available_copies');

        // Cabut sanksi user
        $user = $borrowing->user;
        $user->update(['is_sanctioned' => false]);

        // (Opsional) Notifikasi ke user
        Notification::create([
            'user_id' => $user->id,
            'type' => 'return_approved',
            'message' => "Pengembalian buku '{$book->title}' telah disetujui dan sanksi dicabut.",
            'is_read' => false,
        ]);

        // (Opsional) Proses antrian
        $nextInQueue = Queue::where('book_id', $book->id)->orderBy('queued_at')->first();
        if ($nextInQueue) {
            $nextUser = $nextInQueue->user;
            // Cek apakah user berikutnya sedang disanksi
            if (!$nextUser->is_sanctioned) {
                Borrowing::create([
                    'user_id' => $nextInQueue->user_id,
                    'book_id' => $book->id,
                    'status' => 'booked',
                    'booked_at' => now(),
                ]);
                Notification::create([
                    'user_id' => $nextInQueue->user_id,
                    'type' => 'queue_allocation',
                    'message' => "Buku '{$book->title}' sekarang tersedia untuk kamu pinjam.",
                    'is_read' => false,
                ]);
                $nextInQueue->delete();
            } else {
                // Jika user disanksi, bisa skip atau kirim notifikasi khusus
                Notification::create([
                    'user_id' => $nextInQueue->user_id,
                    'type' => 'queue_skipped',
                    'message' => "Kesempatan peminjaman buku '{$book->title}' dilewati karena akun Anda sedang disanksi.",
                    'is_read' => false,
                ]);
                // Opsional: hapus dari antrean atau biarkan tetap antre
                // $nextInQueue->delete();
            }
        }

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan dan sanksi user dicabut.');
    }

    public function liftSanction(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        $user->update(['is_sanctioned' => false]);

        Notification::create([
            'user_id' => $user->id,
            'type' => 'sanction_lifted',
            'message' => 'Sanksi akunmu telah dicabut.',
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Sanksi dicabut untuk pengguna.');
    }
    public function approveUser(User $user)
    {
        try {
            Log::info('Starting approval process for user: ' . $user->email);

            // Update user status
            $user->update([
                'status' => 'active',
                'email_verified_at' => now()
            ]);

            Log::info('User status updated successfully');

            try {
                Log::info('Attempting to send approval email');

                // Create mailable instance
                $mail = new RegistrationApproved($user);

                // Send email
                Mail::to($user->email)->send($mail);

                Log::info('Email sent successfully to: ' . $user->email);

                // Create notification
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'registration_approved',
                    'message' => 'Akun Anda telah disetujui. Silakan login.',
                    'is_read' => false
                ]);

                return back()->with('success', 'User berhasil disetujui dan email notifikasi telah dikirim.');
            } catch (\Exception $mailError) {
                Log::error('Mail error: ' . $mailError->getMessage());
                Log::error($mailError->getTraceAsString());

                // Still approve the user but notify admin about email failure
                return back()
                    ->with('success', 'User berhasil disetujui.')
                    ->with('warning', 'Email notifikasi gagal terkirim: ' . $mailError->getMessage());
            }
        } catch (\Exception $e) {
            Log::error('Error in approval process: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan dalam proses persetujuan: ' . $e->getMessage());
        }
    }

    public function approveExtension(Extension $extension)
{
    if (!Auth::user()->isAdmin()) {
        return redirect()->back()->with('error', 'Akses tidak diizinkan.');
    }

    // Update due_date di borrowing
    $extension->borrowing->update(['due_date' => $extension->new_due_date]);
    
    // Update status extension
    $extension->update(['status' => 'approved']);

    // Buat notifikasi untuk user
    Notification::create([
        'user_id' => $extension->borrowing->user_id,
        'type' => 'extension_approved',
        'message' => "Permintaan perpanjangan untuk buku '{$extension->borrowing->book->title}' disetujui. Jatuh tempo baru: {$extension->new_due_date->format('d-m-Y')}.",
        'is_read' => false,
    ]);

    return redirect()->back()->with('success', 'Perpanjangan disetujui.');
}

public function rejectExtension(Extension $extension)
{
    if (!Auth::user()->isAdmin()) {
        return redirect()->back()->with('error', 'Akses tidak diizinkan.');
    }

    $extension->update(['status' => 'rejected']);

    Notification::create([
        'user_id' => $extension->borrowing->user_id,
        'type' => 'extension_rejected',
        'message' => "Permintaan perpanjangan untuk buku '{$extension->borrowing->book->title}' ditolak.",
        'is_read' => false,
    ]);

    return redirect()->back()->with('success', 'Perpanjangan ditolak.');
}

public function verification()
{
    $unverifiedUsers = User::where('status', 'pending')->get();
    $verifiedUsers = User::where('status', 'active')->get(); // atau semua users kecuali admin jika perlu

    return view('admin.users.verification', compact('unverifiedUsers', 'verifiedUsers'));
}

public function deleteUser(User $user)
{
    if (!Auth::user()->isAdmin()) {
        return redirect()->back()->with('error', 'Akses tidak diizinkan.');
    }

    // Pastikan tidak menghapus admin sendiri atau admin lain
    if ($user->role === 'admin') {
        return redirect()->back()->with('error', 'Tidak dapat menghapus admin.');
    }

    $user->delete();

    return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
}


    public function returns()
    {
        $borrowings = Borrowing::where('status', 'borrowed')
            ->with(['user', 'book'])
            ->orderBy('due_date', 'asc')
            ->get();

        return view('admin.returns.index', compact('borrowings'));
    }

    public function approveReturn(Borrowing $borrowing)
    {
        // Update status peminjaman
        $borrowing->update([
            'status' => 'returned',
            'returned_at' => now()
        ]);

        // Increment available copies
        $borrowing->book->increment('available_copies', $borrowing->quantity);

        // Check for overdue and handle sanctions
        if ($borrowing->is_overdue) {
            $borrowing->user->update(['is_sanctioned' => true]);

            Notification::create([
                'user_id' => $borrowing->user_id,
                'type' => 'return_late',
                'message' => "Pengembalian buku '{$borrowing->book->title}' terlambat. Akun Anda dikenakan sanksi.",
                'is_read' => false
            ]);
        } else {
            // Create return notification
            Notification::create([
                'user_id' => $borrowing->user_id,
                'type' => 'return_success',
                'message' => "Buku '{$borrowing->book->title}' telah berhasil dikembalikan.",
                'is_read' => false
            ]);
        }

        // Check queue for this book
        $nextQueue = Queue::where('book_id', $borrowing->book_id)
            ->where('status', 'waiting')
            ->orderBy('created_at', 'asc')
            ->first();

        if ($nextQueue && !$nextQueue->user->is_sanctioned) {
            // Create borrowing for next person in queue
            $newBorrowing = Borrowing::create([
                'user_id' => $nextQueue->user_id,
                'book_id' => $borrowing->book_id,
                'status' => 'borrowed',
                'borrowed_at' => now(),
                'due_date' => now()->addDays(7),
                'quantity' => 1, // Default for queued users
                'booking_time' => now()
            ]);

            // Decrement available copies for new borrowing
            $borrowing->book->decrement('available_copies');

            // Update queue status
            $nextQueue->update(['status' => 'processed']);

            // Notify next user
            Notification::create([
                'user_id' => $nextQueue->user_id,
                'type' => 'queue_processed',
                'message' => "Buku '{$borrowing->book->title}' yang Anda antri sekarang tersedia dan telah dipinjamkan ke Anda.",
                'is_read' => false
            ]);
        } elseif ($nextQueue && $nextQueue->user->is_sanctioned) {
            // Notify sanctioned user
            Notification::create([
                'user_id' => $nextQueue->user_id,
                'type' => 'queue_skipped',
                'message' => "Buku '{$borrowing->book->title}' tersedia, tetapi Anda tidak dapat meminjam karena sedang dalam sanksi.",
                'is_read' => false
            ]);

            // Update queue status
            $nextQueue->update(['status' => 'cancelled']);

            // Check next person in queue
            $this->processNextInQueue($borrowing->book_id);
        }

        return redirect()->back()->with('success', 'Pengembalian buku berhasil disetujui dan antrian diproses.');
    }

    // Helper method to process next person in queue
    private function processNextInQueue($bookId)
    {
        $nextQueue = Queue::where('book_id', $bookId)
            ->where('status', 'waiting')
            ->orderBy('created_at', 'asc')
            ->first();

        if ($nextQueue && !$nextQueue->user->is_sanctioned) {
            // Create borrowing for next person
            $newBorrowing = Borrowing::create([
                'user_id' => $nextQueue->user_id,
                'book_id' => $bookId,
                'status' => 'borrowed',
                'borrowed_at' => now(),
                'due_date' => now()->addDays(7),
                'quantity' => 1,
                'booking_time' => now()
            ]);

            // Update queue status
            $nextQueue->update(['status' => 'processed']);

            // Notify user
            Notification::create([
                'user_id' => $nextQueue->user_id,
                'type' => 'queue_processed',
                'message' => "Buku yang Anda antri sekarang tersedia dan telah dipinjamkan ke Anda.",
                'is_read' => false
            ]);

            return true;
        }

        return false;
    }
}