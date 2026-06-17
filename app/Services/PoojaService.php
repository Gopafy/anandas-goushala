<?php

namespace App\Services;

use App\Models\PoojaRegistration;
use App\Models\Pooja;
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
     * Mark a registration as paid.
     */
    public function markAsPaid(PoojaRegistration $registration, array $gatewayData): PoojaRegistration
    {
        $registration->update([
            'gateway_order_id'   => $gatewayData['order_id'] ?? null,
            'gateway_payment_id' => $gatewayData['payment_id'] ?? null,
            'gateway_signature'  => $gatewayData['signature'] ?? null,
            'payment_status'     => 'paid',
        ]);

        // Send confirmation email
        try {
            Mail::to($registration->participant_email)->queue(new \App\Mail\PoojaBookingConfirmationMail($registration));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Pooja confirmation email failed: ' . $e->getMessage());
        }

        return $registration->fresh();
    }
}
