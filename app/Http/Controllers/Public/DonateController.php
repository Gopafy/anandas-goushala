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
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'phone'  => 'required|string|max:20',
            'amount' => 'required|numeric|min:100',
            'pan'    => 'nullable|string|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
        ]);

        if (config('services.payment_flow') === 'manual') {
            session()->put('pending_donation', $request->only(['name', 'email', 'phone', 'amount', 'pan']));
            $donation = new Donation([
                'donor_name' => $request->name,
                'donor_email' => $request->email,
                'donor_phone' => $request->phone,
                'donor_pan' => $request->pan,
                'amount' => $request->amount,
                'gateway' => 'manual',
            ]);
            return view('donate-manual', compact('donation'));
        }

        $donation = $this->donationService->createPending($request->all());

        // Create Razorpay Order
        $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
        
        try {
            $orderData = [
                'receipt'         => (string) $donation->id,
                'amount'          => $donation->amount * 100, // Amount in paise
                'currency'        => 'INR',
                'payment_capture' => 1 // auto capture
            ];
            
            $razorpayOrder = $api->order->create($orderData);
            
            $donation->update(['gateway_order_id' => $razorpayOrder['id']]);

            return view('donate-checkout', [
                'donation' => $donation,
                'order_id' => $razorpayOrder['id'],
                'key_id'   => config('services.razorpay.key_id')
            ]);
            
        } catch (\Exception $e) {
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

        if ($request->hasFile('payment_screenshot')) {
            $path = $request->file('payment_screenshot')->store('screenshots/donations', 'public');
            $data['payment_screenshot'] = $path;
            $data['payment_status'] = 'pending';
            $data['gateway'] = 'manual';

            // Save details to database now
            $this->donationService->createPending($data);

            // Clear session
            session()->forget('pending_donation');
        }

        return redirect()->route('donate.success');
    }

    public function callback(Request $request)
    {
        $signatureStatus = false;
        $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
        
        try {
            $attributes = [
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature
            ];
            
            $api->utility->verifyPaymentSignature($attributes);
            $signatureStatus = true;
        } catch(SignatureVerificationError $e) {
            $signatureStatus = false;
            Log::error('Razorpay Signature Verification Failed: ' . $e->getMessage());
        }

        if ($signatureStatus === true) {
            // Find donation by order ID
            $donation = Donation::where('gateway_order_id', $request->razorpay_order_id)->firstOrFail();
            
            $this->donationService->markAsPaid($donation, [
                'order_id'   => $request->razorpay_order_id,
                'payment_id' => $request->razorpay_payment_id,
                'signature'  => $request->razorpay_signature
            ]);

            return redirect()->route('donate.success');
        } else {
            return redirect()->route('donate.failed')->with('error', 'Payment signature verification failed.');
        }
    }

    public function success()
    {
        return view('donate-success');
    }
}
