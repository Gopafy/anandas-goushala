<?php

namespace App\Services;

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

/** Thin wrapper so controllers share one Razorpay integration (and tests can fake it). */
class RazorpayService
{
    private function api(): Api
    {
        return new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
    }

    public function keyId(): ?string
    {
        return config('services.razorpay.key_id');
    }

    /** Create an order for an amount in rupees; returns the Razorpay order id. */
    public function createOrder(float|string $amountRupees, string $receipt): string
    {
        $order = $this->api()->order->create([
            'receipt' => $receipt,
            'amount' => (int) round(((float) $amountRupees) * 100), // paise
            'currency' => 'INR',
            'payment_capture' => 1,
        ]);

        return $order['id'];
    }

    /** True when the checkout callback signature is genuine. */
    public function verifyPaymentSignature(array $attributes): bool
    {
        try {
            $this->api()->utility->verifyPaymentSignature($attributes);

            return true;
        } catch (SignatureVerificationError) {
            return false;
        }
    }
}
