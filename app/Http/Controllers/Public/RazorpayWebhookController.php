<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\PoojaRegistration;
use App\Services\DonationService;
use App\Services\PoojaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Server-to-server Razorpay webhook. Records payments even when the donor
 * closes the browser before the redirect callback fires.
 * Configure RAZORPAY_WEBHOOK_SECRET and point the dashboard webhook at /razorpay/webhook
 * for events payment.captured and order.paid.
 */
class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request, DonationService $donations, PoojaService $poojas)
    {
        $secret = config('services.razorpay.webhook_secret');
        if (! $secret) {
            return response()->json(['error' => 'Webhook not configured'], 503);
        }

        $payload = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $expected = hash_hmac('sha256', $payload, $secret);

        if (! hash_equals($expected, $signature)) {
            Log::warning('Razorpay webhook: invalid signature');

            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $event = $request->json('event');
        if (! in_array($event, ['payment.captured', 'order.paid', 'payment.failed'], true)) {
            return response()->json(['status' => 'ignored']);
        }

        $payment = $request->json('payload.payment.entity', []);
        $orderId = $payment['order_id'] ?? $request->json('payload.order.entity.id');
        $paymentId = $payment['id'] ?? null;

        if (! $orderId) {
            return response()->json(['status' => 'ignored']);
        }

        $gateway = ['order_id' => $orderId, 'payment_id' => $paymentId, 'signature' => 'webhook'];

        if ($event === 'payment.failed') {
            // Only a still-pending payment can fail; never downgrade a paid one.
            Donation::where('gateway_order_id', $orderId)->where('payment_status', 'pending')->update(['payment_status' => 'failed']);
            PoojaRegistration::where('gateway_order_id', $orderId)->where('payment_status', 'pending')->update(['payment_status' => 'failed']);

            return response()->json(['status' => 'ok']);
        }

        if ($donation = Donation::where('gateway_order_id', $orderId)->first()) {
            $donations->markAsPaid($donation, $gateway);
        } elseif ($registration = PoojaRegistration::where('gateway_order_id', $orderId)->first()) {
            $poojas->markAsPaid($registration, $gateway);
        } else {
            Log::warning("Razorpay webhook: unknown order {$orderId}");
        }

        return response()->json(['status' => 'ok']);
    }
}
