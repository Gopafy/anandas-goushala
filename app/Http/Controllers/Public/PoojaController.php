<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pooja;
use App\Models\PoojaRegistration;
use App\Services\PoojaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PoojaController extends Controller
{
    public function __construct(private PoojaService $poojaService) {}

    public function index()
    {
        $poojas = Pooja::active()->get();
        return view('poojas', compact('poojas'));
    }

    public function show(Pooja $pooja)
    {
        if ($pooja->status !== 'active') {
            abort(404);
        }
        return view('pooja-detail', compact('pooja'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pooja_id'   => 'required|exists:poojas,id',
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'gotra'      => 'nullable|string|max:255',
            'nakshatra'  => 'nullable|string|max:255',
            'rashi'      => 'nullable|string|max:255',
            'pooja_date' => 'nullable|date|after_or_equal:today',
        ]);

        // Only active poojas can be booked.
        $pooja = Pooja::active()->findOrFail($data['pooja_id']);

        if (config('services.payment_flow') === 'manual') {
            session()->put('pending_pooja_booking', $data);
            $registration = new PoojaRegistration([
                'pooja_id'          => $pooja->id,
                'participant_name'  => $data['name'],
                'participant_email' => $data['email'],
                'participant_phone' => $data['phone'],
                'gotra'             => $data['gotra'] ?? null,
                'nakshatra'         => $data['nakshatra'] ?? null,
                'rashi'             => $data['rashi'] ?? null,
                'pooja_date'        => $data['pooja_date'] ?? null,
                'amount'            => $pooja->price,
                'gateway'           => 'manual',
            ]);
            $registration->setRelation('pooja', $pooja);
            return view('pooja-manual', compact('registration'));
        }

        $registration = $this->poojaService->createPending($data, $pooja);

        try {
            $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));

            $razorpayOrder = $api->order->create([
                'receipt'         => 'pooja_' . $registration->id,
                'amount'          => (int) round($registration->amount * 100), // paise
                'currency'        => 'INR',
                'payment_capture' => 1,
            ]);

            $registration->update(['gateway_order_id' => $razorpayOrder['id']]);

            return view('pooja-checkout', [
                'registration' => $registration,
                'order_id'     => $razorpayOrder['id'],
                'key_id'       => config('services.razorpay.key_id'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay Pooja Order Creation Failed: ' . $e->getMessage());
            return redirect()->route('poojas.failed')->with('error', 'Payment gateway error. Please try again.');
        }
    }

    public function submitManualPayment(Request $request)
    {
        $request->validate([
            'payment_screenshot' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $data = session()->get('pending_pooja_booking');
        if (!$data) {
            return redirect()->route('poojas.index')->with('error', 'Session expired. Please fill in your booking details again.');
        }

        $pooja = Pooja::active()->find($data['pooja_id']);
        if (!$pooja) {
            session()->forget('pending_pooja_booking');
            return redirect()->route('poojas.index')->with('error', 'This pooja is no longer available.');
        }

        // Private disk: payment proofs are never web-accessible.
        $data['payment_screenshot'] = $request->file('payment_screenshot')->store('screenshots/poojas', 'local');
        $data['gateway'] = 'manual';

        $this->poojaService->createPending($data, $pooja);
        session()->forget('pending_pooja_booking');

        return redirect()->route('poojas.success');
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
            Log::error('Razorpay Pooja Signature Verification Failed: ' . $e->getMessage());
            return redirect()->route('poojas.failed')->with('error', 'Payment signature verification failed.');
        }

        $registration = PoojaRegistration::where('gateway_order_id', $attributes['razorpay_order_id'])->first();
        if (!$registration) {
            Log::error('Razorpay pooja callback for unknown order ' . $attributes['razorpay_order_id']);
            return redirect()->route('poojas.failed')->with('error', 'We could not match this payment. Please contact us.');
        }

        $this->poojaService->markAsPaid($registration, [
            'order_id'   => $attributes['razorpay_order_id'],
            'payment_id' => $attributes['razorpay_payment_id'],
            'signature'  => $attributes['razorpay_signature'],
        ]);

        return redirect()->route('poojas.success');
    }

    public function success()
    {
        return view('pooja-success');
    }

    public function failed()
    {
        return view('pooja-failed');
    }
}
