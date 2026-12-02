<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminOtpMail extends Mailable
{
    public function __construct(public string $otp) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Anandas Goushala admin password reset code');
    }

    public function content(): Content
    {
        return new Content(htmlString: '<p>Your password reset code is:</p>'
            . '<p style="font-size:24px;font-weight:bold;letter-spacing:4px">' . e($this->otp) . '</p>'
            . '<p>It expires in 10 minutes. If you did not request this, ignore this email.</p>');
    }
}
