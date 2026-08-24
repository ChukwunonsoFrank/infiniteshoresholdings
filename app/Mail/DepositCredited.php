<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DepositCredited extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(private $fullname, private $amount, private $confirmation_status)
    {
        //
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Transaction Notification',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.deposit-credited',
            with: [
                'fullname' => $this->fullname,
                'amount' => $this->amount / 100,
                'confirmation_status' => $this->confirmation_status,
            ]
        );
    }

    public function attachments()
    {
        return [];
    }
}
