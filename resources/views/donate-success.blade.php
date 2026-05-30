@extends('layouts.app')

@section('title', 'Donation Successful — Anandas Goushala')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-cream pt-24 pb-16">
    <div class="max-w-md mx-auto px-4 text-center">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-heading font-bold text-charcoal mb-4">🙏 Jai Gau Mata!</h1>
        <p class="text-xl text-charcoal/70 mb-8">Your donation has been received. Our team will review and approve it within 24 hours. A receipt will be emailed to you once approved.</p>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8 text-left">
            <p class="text-sm text-charcoal/60 font-medium mb-2">What happens next?</p>
            <ol class="text-sm text-charcoal/70 space-y-2 list-decimal list-inside">
                <li>Our admin team reviews your donation</li>
                <li>We issue an 80G-eligible PDF receipt</li>
                <li>Receipt is sent to your registered email</li>
            </ol>
        </div>
        <a href="{{ route('home') }}" class="inline-block bg-saffron hover:bg-ochre text-white px-8 py-3 rounded-xl font-bold transition-colors shadow-md">
            Return to Home
        </a>
    </div>
</section>
@endsection
