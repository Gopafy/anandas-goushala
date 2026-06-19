@extends('layouts.app')

@section('title', 'Processing Pooja Registration')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-cream pt-24 pb-16">
    <div class="max-w-md mx-auto px-4 text-center">
        <div class="w-16 h-16 border-4 border-saffron border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
        <h1 class="text-2xl font-heading font-bold text-charcoal mb-4">Connecting to Secure Payment Gateway...</h1>
        <p class="text-charcoal/70 mb-8">Please do not refresh or close this page.</p>

        <form action="{{ route('poojas.callback') }}" method="POST" id="razorpay-form" class="hidden">
            @csrf
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <input type="hidden" name="razorpay_signature"  id="razorpay_signature">
            <input type="hidden" name="razorpay_order_id"   id="razorpay_order_id" value="{{ $order_id }}">
        </form>
    </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $key_id }}",
        "amount": "{{ $registration->amount * 100 }}", 
        "currency": "INR",
        "name": "{{ config('services.payment_details.account_name') }}",
        "description": "Registration for {{ $registration->pooja->name }}",
        "image": "{{ asset('assets/images/logo.png') }}?v=2",
        "order_id": "{{ $order_id }}",
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('razorpay-form').submit();
        },
        "prefill": {
            "name": "{{ $registration->participant_name }}",
            "email": "{{ $registration->participant_email }}",
            "contact": "{{ $registration->participant_phone }}"
        },
        "theme": {
            "color": "#FA8128"
        },
        "modal": {
            "ondismiss": function(){
                window.location.href = "{{ route('poojas.failed') }}";
            }
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.on('payment.failed', function (response){
        alert("Payment Failed: " + response.error.description);
        window.location.href = "{{ route('poojas.failed') }}";
    });
    
    // Automatically open the checkout modal when the page loads
    window.onload = function(){
        rzp1.open();
    };
</script>
@endsection
