<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class DonateController extends Controller
{
    public function __construct(private DonationService $donationService) {}

    public function index()
    {
        return view('donate');
    }

    public function store(Request $request)
    {
        // The PAN input is only visually uppercased; normalise before validating.
        $request->merge(['pan' => ($request->filled('pan') ? strtoupper(trim($request->pan)) : null)]);

        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'required|string|max:20',
            'amount'    => 'required|numeric|min:100|max:10000000',
            'pan'       => ['nullable', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'show_name' => 'nullable|boolean',
        ]);
        $data['show_name'] = $request->boolean('show_name');

        if (config('services.payment_flow') === 'manual') {
            session()->put('pending_donation', $data);
            $donation = new Donation([
                'donor_name'  => $data['name'],
                'donor_email' => $data['email'],
                'donor_phone' => $data['phone'],
                'donor_pan'   => $data['pan'] ?? null,
                'amount'      => $data['amount'],
                'gateway'     => 'manual',
            ]);
            return view('donate-manual', compact('donation'));
        }

        $donation = $this->donationService->createPending($data);

        try {
            $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));

            $razorpayOrder = $api->order->create([
                'receipt'         => (string) $donation->id,
                'amount'          => (int) round($donation->amount * 100), // paise
                'currency'        => 'INR',
                'payment_capture' => 1,
            ]);

            $donation->update(['gateway_order_id' => $razorpayOrder['id']]);

            return view('donate-checkout', [
                'donation' => $donation,
                'order_id' => $razorpayOrder['id'],
                'key_id'   => config('services.razorpay.key_id'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay Order Creation Failed: ' . $e->getMessage());
            return redirect()->route('donate.failed')->with('error', 'Payment gateway error. Please try again.');
        }
    }

    public function submitManualPayment(Request $request)
    {
        $request->validate([
            'payment_screenshot' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $data = session()->get('pending_donation');
        if (!$data) {
            return redirect()->route('donate')->with('error', 'Session expired. Please fill in your donation details again.');
        }

        // Private disk: payment proofs are never web-accessible.
        $data['payment_screenshot'] = $request->file('payment_screenshot')->store('screenshots/donations', 'local');
        $data['gateway'] = 'manual';

        $this->donationService->createPending($data);
        session()->forget('pending_donation');

        return redirect()->route('donate.success');
    }

    public function callback(Request $request)
    {
        $attributes = $request->validate([
            'razorpay_order_id'   => 'required|string|max:100',
            'razorpay_payment_id' => 'required|string|max:100',
            'razorpay_signature'  => 'required|string|max:255',
        ]);

        try {
            $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
            $api->utility->verifyPaymentSignature($attributes);
        } catch (SignatureVerificationError $e) {
            Log::error('Razorpay Signature Verification Failed: ' . $e->getMessage());
            return redirect()->route('donate.failed')->with('error', 'Payment signature verification failed.');
        }

        $donation = Donation::where('gateway_order_id', $attributes['razorpay_order_id'])->first();
        if (!$donation) {
            Log::error('Razorpay callback for unknown order ' . $attributes['razorpay_order_id']);
            return redirect()->route('donate.failed')->with('error', 'We could not match this payment. Please contact us.');
        }

        $this->donationService->markAsPaid($donation, [
            'order_id'   => $attributes['razorpay_order_id'],
            'payment_id' => $attributes['razorpay_payment_id'],
            'signature'  => $attributes['razorpay_signature'],
        ]);

        return redirect()->route('donate.success');
    }

    public function success()
    {
        return view('donate-success');
    }
}
