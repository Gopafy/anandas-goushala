@extends('layouts.app')

@section('title', 'Participate in Poojas - Anandas Goushala')

@section('content')
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-charcoal text-cream relative overflow-hidden">
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-20 blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-20 blur-3xl"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 slide-up">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Sacred Poojas & Sevas</h1>
        <p class="text-base md:text-lg text-cream/70 max-w-2xl mx-auto">Register and participate in holy Poojas conducted at Anandas Goushala to seek blessings for your family.</p>
    </div>
</section>

<section class="py-16 bg-cream relative z-20 -mt-8">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 md:gap-8">
            @forelse($poojas as $pooja)
                <div class="bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all group slide-up flex flex-col h-full">
                    <div class="relative h-28 sm:h-48 md:h-64 overflow-hidden bg-gray-50">
                        @if($pooja->image_path)
                            <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @else
                            <img src="{{ asset('assets/images/pooja_default.png') }}" alt="{{ $pooja->name }}" class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105" />
                        @endif
                    </div>
                    <div class="p-3 sm:p-6 md:p-8 flex flex-col flex-grow">
                        <h2 class="text-sm sm:text-lg md:text-2xl font-heading font-bold text-charcoal mb-1.5 sm:mb-3 group-hover:text-saffron transition-colors line-clamp-1">
                            {{ $pooja->name }}
                        </h2>
                        <p class="text-charcoal/70 text-[11px] sm:text-sm md:text-base mb-3 sm:mb-5 line-clamp-2 sm:line-clamp-3 md:line-clamp-4 flex-grow">
                            {{ $pooja->description }}
                        </p>
                        <div class="mb-3 sm:mb-5 text-center bg-green-50 p-2 sm:p-3 rounded-xl sm:rounded-2xl border border-green-100">
                            <span class="text-sm sm:text-lg md:text-2xl font-heading font-bold text-green-600">₹{{ number_format($pooja->price) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 mt-auto">
                            <a href="{{ route('poojas.show', $pooja->id) }}" class="w-full inline-flex justify-center items-center bg-saffron hover:bg-ochre text-white font-bold py-1.5 px-3 sm:py-3 sm:px-6 rounded-lg sm:rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-[11px] sm:text-sm md:text-base">
                                Book Seva
                                <svg class="w-3 h-3 sm:w-5 h-5 ml-1 sm:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-charcoal/60 text-lg">No Poojas are currently active. Please check back later.</p>
                </div>
            @endforelse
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
