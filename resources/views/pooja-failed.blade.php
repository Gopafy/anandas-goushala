@extends('layouts.app')

@section('title', 'Registration Failed — Anandas Goushala')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-cream pt-24 pb-16">
    <div class="max-w-md mx-auto px-4 text-center">
        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-heading font-bold text-charcoal mb-4">Payment / Registration Failed</h1>
        <p class="text-lg text-charcoal/70 mb-8">{{ session('error') ?? 'Your payment transaction could not be completed. Please try again.' }}</p>
        <a href="{{ route('poojas.index') }}" class="inline-block bg-saffron hover:bg-ochre text-white px-8 py-3 rounded-xl font-bold transition-colors shadow-md">
            View Available Poojas
        </a>
    </div>
</section>
@endsection
