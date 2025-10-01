<?php
use Illuminate\Console\Scheduling\Schedule;
use App\Models\Borrowing;
use App\Models\Notification;
use Carbon\Carbon;

Artisan::command('booking:release-unclaimed', function () {
    $now = Carbon::now();
    $expiredBookings = Borrowing::where('status', 'booked')
        ->whereHas('user', function($q) {
            $q->where('role', 'teacher');
        })
        ->where('booking_time', '<', $now)
        ->get();

    foreach ($expiredBookings as $booking) {
        $booking->book->increment('available_copies', $booking->quantity);

        Notification::create([
            'user_id' => $booking->user_id,
            'type' => 'booking_expired',
            'message' => "Booking buku '{$booking->book->title}' telah dibatalkan karena tidak diambil sesuai waktu.",
            'is_read' => false,
        ]);

        $booking->delete();
    }

    $this->info('Expired bookings released.');
})->purpose('Release booked books by teachers if not claimed after booking time');

// Tambahkan scheduler di sini, setelah definisi command
app(Schedule::class)->command('booking:release-unclaimed')->everyMinute();