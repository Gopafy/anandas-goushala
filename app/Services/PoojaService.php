<?php

namespace App\Services;

use App\Models\Pooja;
use App\Models\PoojaRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PoojaService
{
    /**
     * Create a new pending pooja registration.
     */
    public function createPending(array $data, Pooja $pooja): PoojaRegistration
    {
        return PoojaRegistration::create([
            'pooja_id'          => $pooja->id,
            'participant_name'  => $data['name'] ?? $data['participant_name'],
            'participant_email' => $data['email'] ?? $data['participant_email'],
            'participant_phone' => $data['phone'] ?? $data['participant_phone'],
            'gotra'             => $data['gotra'] ?? null,
            'nakshatra'         => $data['nakshatra'] ?? null,
            'rashi'             => $data['rashi'] ?? null,
            'pooja_date'        => $data['pooja_date'] ?? null,
            'amount'            => $pooja->price,
            'gateway'           => $data['gateway'] ?? 'razorpay',
            'payment_screenshot' => $data['payment_screenshot'] ?? null,
            'payment_status'    => 'pending',
        ]);
    }

    /**
     * Mark a registration as paid. Idempotent: repeated callbacks/webhooks for
     * an already-paid registration do nothing (and send no duplicate email).
     */
    public function markAsPaid(PoojaRegistration $registration, array $gatewayData): PoojaRegistration
    {
        if ($registration->payment_status === 'paid') {
            return $registration;
        }

        $registration->update([
            'gateway_order_id'   => $gatewayData['order_id'] ?? $registration->gateway_order_id,
            'gateway_payment_id' => $gatewayData['payment_id'] ?? null,
            'gateway_signature'  => $gatewayData['signature'] ?? null,
            'payment_status'     => 'paid',
        ]);

        try {
            Mail::to($registration->participant_email)->queue(new \App\Mail\PoojaBookingConfirmationMail($registration));
        } catch (\Throwable $e) {
            Log::error('Pooja confirmation email failed: ' . $e->getMessage());
        }

        return $registration->fresh();
    }
}
