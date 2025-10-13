<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->carts()->with('book')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $book->available_copies
        ]);

        $user = Auth::user();

        // Cek apakah buku sudah ada di keranjang
        $existingCart = Cart::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if ($existingCart) {
            // Update quantity jika sudah ada
            $existingCart->update([
                'quantity' => $existingCart->quantity + $request->quantity
            ]);
            return redirect()->back()->with('success', 'Jumlah buku di keranjang berhasil diperbarui.');
        }

        // Cek batas keranjang untuk siswa (2 buku)
        if ($user->role === 'student') {
            $cartCount = Cart::where('user_id', $user->id)->count();
            if ($cartCount >= 2) {
                return redirect()->back()->with('error', 'Siswa hanya dapat menambahkan maksimal 2 buku ke keranjang.');
            }
        }

        // Tambahkan ke keranjang
        Cart::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'quantity' => $request->quantity
        ]);

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart)
    {
        // Pastikan user hanya bisa update keranjangnya sendiri
        if ($cart->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->book->available_copies
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return response()->json(['success' => true]);
    }

    public function destroy(Cart $cart)
    {
        // Pastikan user hanya bisa menghapus keranjangnya sendiri
        if ($cart->user_id !== Auth::id()) {
            return redirect()->route('cart.index')->with('error', 'Anda tidak memiliki akses untuk menghapus item ini.');
        }

        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Buku berhasil dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cartItems = $user->carts()->with('book')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong');
        }
        
        // Cek batas peminjaman untuk siswa
        if ($user->role === 'student') {
            // Hitung buku yang sudah dipinjam/dipesan
            $activeBookCount = \App\Models\Borrowing::where('user_id', $user->id)
                ->whereIn('status', ['booked', 'borrowed'])
                ->count();
                
            // Hitung total buku setelah checkout
            $totalAfterCheckout = $activeBookCount + $cartItems->count();
            
            // Cek apakah melebihi batas
            if ($totalAfterCheckout > 2) {
                return redirect()->route('cart.index')->with('error', 
                    'Melebihi batas peminjaman! Siswa hanya boleh meminjam maksimal 2 buku. ' .
                    'Anda sudah meminjam/memesan ' . $activeBookCount . ' buku. ' .
                    'Silahkan kurangi item di keranjang atau kembalikan buku terlebih dahulu.');
            }
        }

        $successCount = 0;
        $errorMessages = [];
        
        DB::beginTransaction();
        try {
            foreach ($cartItems as $item) {
                // Cek ketersediaan buku berdasarkan quantity
                if ($item->book->available_copies < $item->quantity) {
                    $errorMessages[] = "Buku \"{$item->book->title}\" tidak tersedia dalam jumlah yang diminta";
                    continue;
                }
    
                // Kurangi stok buku berdasarkan quantity
                $item->book->decrement('available_copies', $item->quantity);
    
                // Buat entry peminjaman baru
                $borrowing = new \App\Models\Borrowing();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $item->book_id;
                $borrowing->quantity = $item->quantity;
                $borrowing->status = 'booked'; // Ubah ke 'booked' agar muncul di daftar persetujuan admin
                $borrowing->booked_at = now(); // Tambahkan timestamp booking
                // borrowed_at akan diisi nanti oleh admin saat menyetujui
    
                // Simpan peminjaman
                $borrowing->save();
    
                // Buat notifikasi untuk user (opsional)
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'type' => 'book_booked',
                    'message' => "Buku \"{$item->book->title}\" ({$item->quantity} pcs) telah dipesan. Menunggu persetujuan admin.",
                    'is_read' => false
                ]);
    
                $successCount++;
            }
    
            // Hapus semua item dari keranjang
            $user->carts()->delete();
    
            DB::commit();
    
            if ($successCount > 0) {
                return redirect()->route('user.history', ['tab' => 'borrow'])->with('success', "Berhasil memesan {$successCount} buku. Menunggu persetujuan admin perpustakaan.");
            } else {
                return redirect()->route('cart.index')->with('error', implode('<br>', $errorMessages));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}