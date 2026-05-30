@extends('layouts.app')

@section('title', 'Participate in Poojas - Anandas Goushala')

@section('content')
<section class="pt-32 pb-16 bg-charcoal text-cream relative overflow-hidden">
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-20 blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-20 blur-3xl"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 slide-up">
        <h1 class="text-5xl md:text-6xl font-heading font-bold text-white mb-6">Sacred Poojas & Sevas</h1>
        <p class="text-xl text-cream/70 max-w-2xl mx-auto">Register and participate in holy Poojas conducted at Anandas Goushala to seek blessings for your family.</p>
    </div>
</section>

<section class="py-16 bg-cream relative z-20 -mt-8">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($poojas as $pooja)
                <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all group slide-up flex flex-col h-full">
                    <div class="relative h-64 overflow-hidden">
                        @if($pooja->image_path)
                            <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @else
                            <img src="{{ asset('assets/images/pooja_default.png') }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @endif
                        <div class="absolute top-4 right-4 bg-saffron text-white px-4 py-1.5 rounded-full text-sm font-bold shadow-md">
                            ₹{{ number_format($pooja->price) }}
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h2 class="text-2xl font-heading font-bold text-charcoal mb-4 group-hover:text-saffron transition-colors">
                            {{ $pooja->name }}
                        </h2>
                        <p class="text-charcoal/70 mb-6 line-clamp-4 flex-grow">
                            {{ $pooja->description }}
                        </p>
                        <div class="pt-6 border-t border-gray-100 mt-auto">
                            <a href="{{ route('poojas.show', $pooja->id) }}" class="w-full inline-flex justify-center items-center bg-saffron hover:bg-ochre text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                Book Pooja
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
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
