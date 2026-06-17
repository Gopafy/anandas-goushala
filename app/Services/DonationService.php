<?php

namespace App\Services;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class DonationService
{
    /**
     * Create a new pending donation record.
     */
    public function createPending(array $data): Donation
    {
        return Donation::create([
            'donor_name'  => $data['name'] ?? $data['donor_name'],
            'donor_email' => $data['email'] ?? $data['donor_email'],
            'donor_phone' => $data['phone'] ?? $data['donor_phone'],
            'donor_pan'   => $data['pan'] ?? $data['donor_pan'] ?? null,
            'amount'      => $data['amount'],
            'gateway'     => $data['gateway'] ?? 'razorpay',
            'payment_screenshot' => $data['payment_screenshot'] ?? null,
            'payment_status'  => 'pending',
            'approval_status' => 'pending',
        ]);
    }

    /**
     * Mark a donation as paid after successful payment callback.
     */
    public function markAsPaid(Donation $donation, array $gatewayData): Donation
    {
        $donation->update([
            'gateway_order_id'   => $gatewayData['order_id'] ?? null,
            'gateway_payment_id' => $gatewayData['payment_id'] ?? null,
            'gateway_signature'  => $gatewayData['signature'] ?? null,
            'payment_status'     => 'paid',
        ]);

        return $donation->fresh();
    }

    /**
     * Admin approves a donation: generate receipt, send email.
     */
    public function approve(Donation $donation): Donation
    {
        $receiptNumber = Donation::generateReceiptNumber();

        $donation->update([
            'approval_status' => 'approved',
            'receipt_number'  => $receiptNumber,
            'approved_at'     => now(),
        ]);

        $receiptPath = (new ReceiptService())->generate($donation->fresh());

        $donation->update(['receipt_path' => $receiptPath]);

        // Queue email with receipt
        Mail::to($donation->donor_email)->queue(new \App\Mail\DonationReceiptMail($donation));

        return $donation->fresh();
    }

    /**
     * Admin rejects a donation.
     */
    public function reject(Donation $donation, string $reason = ''): Donation
    {
        $donation->update([
            'approval_status'  => 'rejected',
            'rejection_reason' => $reason,
        ]);

        return $donation->fresh();
    }
}
