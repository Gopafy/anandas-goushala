@extends('layouts.app')

@section('title', 'Donation Failed — Anandas Goushala')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-cream pt-24 pb-16">
    <div class="max-w-md mx-auto px-4 text-center">
        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <h1 class="text-4xl font-heading font-bold text-charcoal mb-4">Payment Failed</h1>
        <p class="text-xl text-charcoal/70 mb-8">
            {{ session('error') ?? 'We could not process your payment at this time. Your account has not been charged.' }}
        </p>
        <a href="{{ route('donate') }}" class="inline-block bg-saffron hover:bg-ochre text-white px-8 py-3 rounded-xl font-bold transition-colors shadow-md">
            Try Again
        </a>
    </div>
</section>
@endsection
