@extends('layouts.app')

@section('title', $pooja->name . ' - Anandas Goushala')

@section('content')
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-charcoal text-cream relative overflow-hidden">
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-20 blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-20 blur-3xl"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 slide-up">
        <h1 class="text-3xl md:text-4xl font-heading font-bold text-white mb-4">{{ $pooja->name }}</h1>
        <p class="text-base md:text-lg text-cream/70 max-w-2xl mx-auto">Perform this sacred ritual at Anandas Goushala to invite prosperity and peace.</p>
    </div>
</section>

<section class="py-16 bg-cream relative z-20 -mt-8">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden slide-up">
            <div class="grid grid-cols-1 md:grid-cols-5">
                
                <!-- Left: Information & Image -->
                <div class="md:col-span-2 bg-saffron p-10 text-white relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    
                    <div>
                        <div class="rounded-2xl overflow-hidden mb-6 shadow-md border border-white/15 aspect-[4/3]">
                            @if($pooja->image_path)
                                <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover" />
                            @else
                                <img src="{{ asset('assets/images/pooja_default.png') }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover" />
                            @endif
                        </div>
                        @if($pooja->description)
                            <h3 class="text-2xl font-heading font-bold mb-4 relative z-10">Pooja Description</h3>
                            <p class="text-white/90 text-sm leading-relaxed mb-6">
                                {{ $pooja->description }}
                            </p>
                        @endif
                    </div>

                    <div class="relative z-10 p-4 bg-charcoal/20 rounded-xl backdrop-blur border border-white/10 mt-auto">
                        <div class="text-xs uppercase tracking-wider text-white/60 mb-1">Seva Offering Amount</div>
                        <div class="text-3xl font-extrabold">₹{{ number_format($pooja->price) }}</div>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="md:col-span-3 p-10">
                    <form action="{{ route('poojas.store') }}" method="POST" class="space-y-8">
                        @csrf
                        <input type="hidden" name="pooja_id" value="{{ $pooja->id }}">
                        
                        @if ($errors->any())
                            <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm border border-red-100">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <!-- Personal Details -->
                        <div>
                            <h4 class="text-lg font-bold text-charcoal mb-4">Devotee Details</h4>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="f-name" class="block text-sm font-medium text-charcoal/70 mb-1">Full Name *</label>
                                        <input id="f-name" type="text" name="name" autocomplete="name" value="{{ old('name') }}" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                    </div>
                                    <div>
                                        <label for="f-email" class="block text-sm font-medium text-charcoal/70 mb-1">Email Address *</label>
                                        <input id="f-email" type="email" name="email" autocomplete="email" value="{{ old('email') }}" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                    </div>
                                </div>
                                <div>
                                    <label for="f-phone" class="block text-sm font-medium text-charcoal/70 mb-1">Phone Number *</label>
                                    <input id="f-phone" type="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                </div>
                            </div>
                        </div>

                        <!-- Sankalpa Details -->
                        <div>
                            <h4 class="text-lg font-bold text-charcoal mb-4">Sankalpa / Ritual Details (Optional)</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="f-gotra" class="block text-sm font-medium text-charcoal/70 mb-1">Gotra</label>
                                    <input id="f-gotra" type="text" name="gotra" value="{{ old('gotra') }}" placeholder="e.g. Kashyapa" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                </div>
                                <div>
                                    <label for="f-nakshatra" class="block text-sm font-medium text-charcoal/70 mb-1">Nakshatra</label>
                                    <input id="f-nakshatra" type="text" name="nakshatra" value="{{ old('nakshatra') }}" placeholder="e.g. Rohini" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                </div>
                                <div>
                                    <label for="f-rashi" class="block text-sm font-medium text-charcoal/70 mb-1">Rashi</label>
                                    <input id="f-rashi" type="text" name="rashi" value="{{ old('rashi') }}" placeholder="e.g. Vrishabha" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                                </div>
                            </div>
                            <div>
                                <label for="f-pooja_date" class="block text-sm font-medium text-charcoal/70 mb-1">Preferred Pooja Date</label>
                                <input id="f-pooja_date" type="date" name="pooja_date" value="{{ old('pooja_date') }}" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex justify-center items-center">
                                Proceed to Register & Pay ₹{{ number_format($pooja->price) }}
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
