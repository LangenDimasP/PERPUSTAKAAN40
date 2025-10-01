<?php

namespace App\Mail;

use App\Models\Book;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QueueAllocation extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $book;

    public function __construct(User $user, Book $book)
    {
        $this->user = $user;
        $this->book = $book;
    }

    public function build()
    {
        return $this->subject('Buku Tersedia untuk Peminjaman')
                    ->view('emails.queue_allocation')
                    ->with([
                        'user' => $this->user,
                        'book' => $this->book,
                    ]);
    }
}