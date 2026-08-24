<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransferReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(private $recipientName, private $senderName, private $amount)
    {
        //
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Transfer Received',
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.transfer-received',
            with: [
                'recipient_name' => $this->recipientName,
                'sender_name' => $this->senderName,
                'amount' => $this->amount / 100,
            ]
        );
    }

    public function attachments()
    {
        return [];
    }
}
