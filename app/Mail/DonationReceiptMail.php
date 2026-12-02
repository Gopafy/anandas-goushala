<?php

namespace App\Mail;

use App\Models\Donation;
use App\Services\ReceiptService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank You for Your Donation to Anandas Goushala - Receipt #'.$this->donation->receipt_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.donations.receipt',
        );
    }

    public function attachments(): array
    {
        if ($this->donation->receipt_path) {
            return [
                Attachment::fromStorageDisk(ReceiptService::DISK, $this->donation->receipt_path)
                    ->as('Donation-Receipt-'.$this->donation->receipt_number.'.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
