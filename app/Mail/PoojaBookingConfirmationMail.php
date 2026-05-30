<?php

namespace App\Mail;

use App\Models\PoojaRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PoojaBookingConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public PoojaRegistration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pooja Registration Confirmation - ' . $this->registration->pooja->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.poojas.confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
