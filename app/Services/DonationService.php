<?php

namespace App\Services;

use App\Mail\DonationReceiptMail;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DonationService
{
    /**
     * Create a new pending donation record.
     */
    public function createPending(array $data): Donation
    {
        $visibility = !empty($data['show_name']) ? 'public' : 'anonymous';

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
            'donor_visibility' => $visibility,
            'is_anonymous'     => $visibility !== 'public',
        ]);
    }

    /**
     * Mark a donation as paid after a verified payment. Idempotent: a repeated
     * callback/webhook for an already-paid donation changes nothing.
     */
    public function markAsPaid(Donation $donation, array $gatewayData): Donation
    {
        if ($donation->payment_status === 'paid') {
            return $donation;
        }

        $donation->update([
            'gateway_order_id'   => $gatewayData['order_id'] ?? $donation->gateway_order_id,
            'gateway_payment_id' => $gatewayData['payment_id'] ?? null,
            'gateway_signature'  => $gatewayData['signature'] ?? null,
            'payment_status'     => 'paid',
        ]);

        return $donation->fresh();
    }

    /**
     * Admin approves a donation: generate receipt, send email.
     * Manual (screenshot) donations are marked paid at this point.
     */
    public function approve(Donation $donation): Donation
    {
        $donation = DB::transaction(function () use ($donation) {
            $locked = Donation::lockForUpdate()->findOrFail($donation->id);

            if ($locked->approval_status === 'approved') {
                return $locked;
            }

            $locked->update([
                'payment_status'   => 'paid',
                'approval_status'  => 'approved',
                'receipt_number'   => Donation::generateReceiptNumber(),
                'approved_at'      => now(),
                'rejection_reason' => null,
            ]);

            return $locked->fresh();
        });

        if (!$donation->receipt_path) {
            $receiptPath = (new ReceiptService())->generate($donation);
            $donation->update(['receipt_path' => $receiptPath]);
            $donation = $donation->fresh();
        }

        try {
            Mail::to($donation->donor_email)->queue(new DonationReceiptMail($donation));
        } catch (\Throwable $e) {
            Log::error('Donation receipt email failed: ' . $e->getMessage());
        }

        return $donation;
    }

    /**
     * Admin rejects a donation. Approved donations (receipt issued) cannot be rejected.
     */
    public function reject(Donation $donation, string $reason = ''): Donation
    {
        if ($donation->approval_status === 'approved') {
            throw new \DomainException('An approved donation cannot be rejected.');
        }

        $donation->update([
            'approval_status'  => 'rejected',
            'rejection_reason' => $reason,
        ]);

        return $donation->fresh();
    }
}
