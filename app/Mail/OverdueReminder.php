<?php

namespace App\Mail;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OverdueReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $borrowing;

    public function __construct(Borrowing $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    public function build()
    {
        return $this->subject('Pengingat Buku Telat')
                    ->view('emails.overdue_reminder')
                    ->with([
                        'user' => $this->borrowing->user,
                        'book' => $this->borrowing->book,
                        'due_date' => $this->borrowing->due_date->format('d-m-Y'),
                    ]);
    }
}