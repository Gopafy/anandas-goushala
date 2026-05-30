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
        $request->validate([
            'pooja_id'   => 'required|exists:poojas,id',
            'name'       => 'required|string|max:255',
            'email'      => 'required|email',
            'phone'      => 'required|string|max:20',
            'gotra'      => 'nullable|string|max:255',
            'nakshatra'  => 'nullable|string|max:255',
            'rashi'      => 'nullable|string|max:255',
            'pooja_date' => 'nullable|date|after_or_equal:today',
        ]);

        $pooja = Pooja::findOrFail($request->pooja_id);
        $registration = $this->poojaService->createPending($request->all(), $pooja);

        // Create Razorpay Order
        $api = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
        
        try {
            $orderData = [
                'receipt'         => 'pooja_' . $registration->id,
                'amount'          => $registration->amount * 100, // in paise
                'currency'        => 'INR',
                'payment_capture' => 1
            ];
            
            $razorpayOrder = $api->order->create($orderData);
            
            $registration->update(['gateway_order_id' => $razorpayOrder['id']]);

            return view('pooja-checkout', [
                'registration' => $registration,
                'order_id'     => $razorpayOrder['id'],
                'key_id'       => config('services.razorpay.key_id')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Razorpay Pooja Order Creation Failed: ' . $e->getMessage());
            return redirect()->route('poojas.failed')->with('error', 'Payment gateway error. Please try again.');
        }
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
        } catch (SignatureVerificationError $e) {
            $signatureStatus = false;
            Log::error('Razorpay Pooja Signature Verification Failed: ' . $e->getMessage());
        }

        if ($signatureStatus === true) {
            $registration = PoojaRegistration::where('gateway_order_id', $request->razorpay_order_id)->firstOrFail();
            
            $this->poojaService->markAsPaid($registration, [
                'order_id'   => $request->razorpay_order_id,
                'payment_id' => $request->razorpay_payment_id,
                'signature'  => $request->razorpay_signature
            ]);

            return redirect()->route('poojas.success');
        } else {
            return redirect()->route('poojas.failed')->with('error', 'Payment signature verification failed.');
        }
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
