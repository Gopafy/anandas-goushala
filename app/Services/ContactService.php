<?php

namespace App\Services;

use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function store(array $data): ContactEnquiry
    {
        $enquiry = ContactEnquiry::create($data);

        // Queue notification email to admin
        if(config('mail.from.address')) {
            Mail::to(config('mail.from.address'))->queue(new \App\Mail\NewEnquiryMail($enquiry));
        }

        return $enquiry;
    }

    public function markAsResponded(ContactEnquiry $enquiry, string $notes = ''): ContactEnquiry
    {
        $enquiry->update([
            'is_responded'  => true,
            'responded_at'  => now(),
            'admin_notes'   => $notes,
        ]);
        return $enquiry->fresh();
    }
}
