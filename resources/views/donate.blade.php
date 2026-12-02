@extends('layouts.app')

@section('title', 'Make a Donation - Anandas Goushala')

@section('content')
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-charcoal text-cream relative overflow-hidden">
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-20 blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-20 blur-3xl"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 slide-up">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Support Gau Seva</h1>
        <p class="text-base md:text-lg text-cream/70 max-w-2xl mx-auto">Your generous contribution directly funds food, shelter, and medical care for rescued and abandoned cows.</p>
    </div>
</section>

<section class="py-16 bg-cream relative z-20 -mt-8">
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden slide-up" x-data="{ amount: {{ request('amount', 1001) }}, customAmount: {{ !in_array(request('amount', 1001), [1001, 25000]) ? request('amount', 1001) : "''" }} }">
            <div class="grid grid-cols-1 md:grid-cols-5">
                
                <!-- Left: Information -->
                <div class="md:col-span-2 bg-saffron p-10 text-white relative overflow-hidden">
                    <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <h3 class="text-2xl font-heading font-bold mb-6 relative z-10">Donation Options</h3>
                    <ul class="space-y-6 relative z-10">
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-3 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong class="block">₹1,001</strong> Plant a Fruit Tree</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-3 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            <span><strong class="block">₹25,000</strong> Yearly Gau Seva Sponsorship</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 mr-3 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            <span><strong class="block">₹25,000</strong> Saswatha Pooja (Yearly)</span>
                        </li>
                    </ul>

                    <div class="mt-12 relative z-10 p-4 bg-charcoal/20 rounded-xl backdrop-blur border border-white/10">
                        <p class="text-sm font-medium">Donations above ₹10,000 are eligible for 80G tax exemption benefits.</p>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="md:col-span-3 p-10">
                    <form action="{{ url('/donate') }}" method="POST" class="space-y-8">
                        @csrf
                        <input type="hidden" name="amount" :value="amount">
                        
                        @if ($errors->any())
                            <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm border border-red-100">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <!-- Amount Selection -->
                        <div>
                            <h4 class="text-lg font-bold text-charcoal mb-4">Select Donation Amount</h4>
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <button type="button" @click="amount = 1001; customAmount = 1001" :class="{'bg-saffron text-white border-saffron': amount === 1001, 'bg-white text-charcoal border-gray-200 hover:border-saffron': amount !== 1001}" class="py-3 rounded-xl border font-bold transition-all">
                                    ₹1,001
                                </button>
                                <button type="button" @click="amount = 25000; customAmount = 25000" :class="{'bg-saffron text-white border-saffron': amount === 25000, 'bg-white text-charcoal border-gray-200 hover:border-saffron': amount !== 25000}" class="py-3 rounded-xl border font-bold transition-all">
                                    ₹25,000
                                </button>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-charcoal/50 font-bold">₹</span>
                                </div>
                                <input type="number" x-model="customAmount" @input="amount = customAmount ? parseInt(customAmount) : 0" class="w-full bg-cream border border-gray-200 rounded-xl pl-8 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors" placeholder="Custom Amount">
                            </div>
                        </div>

                        <!-- Personal Details -->
                        <div>
                            <h4 class="text-lg font-bold text-charcoal mb-4">Your Details</h4>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="f-name" class="block text-sm font-medium text-charcoal/70 mb-1">Full Name *</label>
                                        <input id="f-name" type="text" name="name" autocomplete="name" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                    </div>
                                    <div>
                                        <label for="f-email" class="block text-sm font-medium text-charcoal/70 mb-1">Email Address *</label>
                                        <input id="f-email" type="email" name="email" autocomplete="email" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                    </div>
                                </div>
                                <div>
                                    <label for="f-phone" class="block text-sm font-medium text-charcoal/70 mb-1">Phone Number *</label>
                                    <input id="f-phone" type="tel" name="phone" autocomplete="tel" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                </div>
                                <div>
                                    <label for="f-pan" class="block text-sm font-medium text-charcoal/70 mb-1">PAN Number (For 80G Receipt)</label>
                                    <input id="f-pan" type="text" name="pan" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors uppercase">
                                </div>
                            </div>
                        </div>

                        <label class="flex items-start gap-3 text-sm text-charcoal/70 cursor-pointer">
                            <input type="checkbox" name="show_name" value="1" class="mt-1 rounded border-gray-300 text-saffron focus:ring-saffron/50">
                            <span>Show my name on the website's "Recent Contributions". Leave unticked to give anonymously.</span>
                        </label>

                        <div class="pt-4 border-t border-gray-100">
                            <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex justify-center items-center">
                                Proceed to Pay ₹<span x-text="amount || 0" class="ml-1"></span>
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                            <div class="mt-4 flex items-center justify-center gap-2 text-charcoal/50 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                @if(config('services.payment_flow') === 'manual')
                                    Direct Bank & UPI Transfer
                                @else
                                    Secure Payment Gateway
                                @endif
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if(window.gsap && window.ScrollTrigger) {
        gsap.utils.toArray('.slide-up').forEach(element => {
            gsap.from(element, {
                y: 50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: element,
                    start: "top 85%",
                }
            });
        });
    }
});
</script>
@endsection
