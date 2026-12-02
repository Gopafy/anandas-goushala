<?php

namespace App\Services;

use App\Mail\NewEnquiryMail;
use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function store(array $data): ContactEnquiry
    {
        $enquiry = ContactEnquiry::create($data);

        // Notify admin; a mail failure must never lose the enquiry or 500 the form.
        if (config('mail.from.address')) {
            try {
                Mail::to(config('mail.from.address'))->queue(new NewEnquiryMail($enquiry));
            } catch (\Throwable $e) {
                Log::error('Enquiry notification failed: '.$e->getMessage());
            }
        }

        return $enquiry;
    }

    public function markAsResponded(ContactEnquiry $enquiry, string $notes = ''): ContactEnquiry
    {
        $enquiry->update([
            'is_responded' => true,
            'responded_at' => now(),
            'admin_notes' => $notes,
        ]);

        return $enquiry->fresh();
    }
}
