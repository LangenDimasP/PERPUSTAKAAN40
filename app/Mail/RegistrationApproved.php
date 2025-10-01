<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->from('admin@perpusmkn40jkt.web.id', 'Perpustakaan SMKN 40 Jakarta')
                    ->subject('Akun Perpustakaan SMKN 40 Anda Telah Disetujui')
                    ->priority(1)
                    ->markdown('emails.registration-approved')
                    ->withSwiftMessage(function ($message) {
                        $message->getHeaders()
                            ->addTextHeader('X-Mail-Priority', '1')
                            ->addTextHeader('Importance', 'high');
                    });
    }
}