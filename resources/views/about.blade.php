@extends('layouts.app')

@section('title', 'About Us - Anandas Goushala')

@section('content')
@php
    $heroImages = [
        'https://images.unsplash.com/photo-1570051008600-b34bc4d05900?auto=format&fit=crop&q=80&w=1600',
        'https://images.unsplash.com/photo-1589923188900-85dae440097e?auto=format&fit=crop&q=80&w=1600',
        'https://images.unsplash.com/photo-1596733430284-f7437764b1a9?auto=format&fit=crop&q=80&w=1600',
        'https://images.unsplash.com/photo-1546445317-29f4545e9d53?auto=format&fit=crop&q=80&w=1600'
    ];
    $randomHeroImage = $heroImages[array_rand($heroImages)];
@endphp

<!-- Hero Section -->
<section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden bg-charcoal clip-path-slant" id="about-hero">
    <div class="absolute inset-0 w-full h-full">
        <img src="{{ $randomHeroImage }}" alt="About Us Hero" class="object-cover w-full h-full opacity-40 scale-105" />
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal via-charcoal/50 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-[1200px] w-full mx-auto px-4 text-center mt-20">
        <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-heading font-bold text-cream tracking-tight reveal-text">
            Ananda’s Seva Sadana Trust
        </h1>
        <p class="mt-6 text-xl text-cream/80 max-w-2xl mx-auto reveal-item font-light">
            Serving Humanity Through Gau Seva, Compassion & Sustainability.
        </p>
    </div>
</section>

<!-- Our Story (Bento Style) -->
<section class="py-16 md:py-24 bg-cream relative z-20">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="slide-up">
                <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-3 flex items-center">
                    <span class="w-8 h-px bg-saffron mr-4"></span>
                    About Us
                </h2>
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal mb-6 text-balance">Serving Gomata is Serving All Creation.</h3>
                <div class="space-y-6 text-charcoal/80 text-lg leading-relaxed">
                    <p>
                        Ananda’s Seva Sadana Trust is a compassionate initiative dedicated to protecting and caring for sacred cows while promoting spiritual values, environmental sustainability, and community welfare.
                    </p>
                    <p>
                        Located in Hallgur / Argur, Mandya, our Goushala is built on the principles of love, seva, protection, and preservation. We believe that serving Gomata is one of the highest forms of humanity and devotion.
                    </p>
                    <p>
                        Our mission is to create a peaceful and self-sustaining ecosystem where cows are treated with dignity, nature is nurtured responsibly, and society is inspired through compassion and service.
                    </p>
                </div>
            </div>
            <div class="relative rounded-3xl overflow-hidden shadow-2xl slide-up group">
                <img src="https://images.unsplash.com/photo-1596733430284-f7437764b1a9?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Feeding Cows" />
                <div class="absolute inset-0 bg-charcoal/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-6 left-6 right-6 glass p-6 rounded-2xl">
                    <h4 class="font-heading font-bold text-xl text-charcoal mb-2">Our Vow</h4>
                    <p class="text-charcoal/80 text-sm">To provide medical care, nutritious food, and endless love to every animal that enters our gates.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values & Mission -->
<section class="py-16 md:py-24 bg-white relative">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Vision -->
            <div class="bg-cream rounded-3xl p-10 border border-gray-100 shadow-sm hover:shadow-xl transition-all slide-up">
                <div class="w-16 h-16 bg-saffron/10 rounded-full flex items-center justify-center mb-6 text-saffron">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h4 class="text-3xl font-heading font-bold text-charcoal mb-4">Our Vision</h4>
                <p class="text-charcoal/70 text-lg leading-relaxed">To build a spiritually rooted and environmentally sustainable Goushala that nurtures cows, supports nature, and spreads the message of selfless service to future generations.</p>
            </div>
            <!-- Mission -->
            <div class="bg-charcoal text-cream rounded-3xl p-10 border border-charcoal/80 shadow-sm hover:shadow-xl transition-all slide-up delay-100">
                <div class="w-16 h-16 bg-ochre/20 rounded-full flex items-center justify-center mb-6 text-saffron">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h4 class="text-3xl font-heading font-bold text-white mb-4">Our Mission</h4>
                <ul class="space-y-3 text-cream/80">
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Protect and rehabilitate sacred cows</li>
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Provide food, shelter, and medical care</li>
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Develop a sustainable and eco-friendly Goushala</li>
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Promote Gau Seva and spiritual awareness</li>
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Encourage tree plantation and green initiatives</li>
                    <li class="flex items-start"><span class="text-saffron mr-2">✓</span> Inspire society through compassion and service</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Infrastructure & Sustainability -->
<section class="py-16 md:py-24 bg-cream relative">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 slide-up">
            <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-3">Master Plan</h2>
            <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal">Building a Sacred & Sustainable Space</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            <div class="slide-up">
                <h4 class="text-2xl font-heading font-bold text-charcoal mb-6">Infrastructure Includes</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Cow Shed</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Open Grazing Area</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Pooja Centre</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Kitchen & Stores</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Milk Collection</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Staff Rooms</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Cow Bathing Area</div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center font-medium text-charcoal/80"><span class="w-2 h-2 rounded-full bg-saffron mr-3"></span> Biogas Pit</div>
                </div>
            </div>
            
            <div class="slide-up delay-100 bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
                <div class="w-16 h-16 bg-leaf/10 rounded-2xl flex items-center justify-center mb-6 text-leaf">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-2xl font-heading font-bold text-charcoal mb-4">Eco-Friendly Initiatives</h4>
                <p class="text-charcoal/70 mb-6">At Ananda’s Seva Sadana Trust, sustainability is an important part of our mission. We believe spirituality and sustainability must grow together.</p>
                <ul class="space-y-3 text-charcoal/80">
                    <li class="flex items-start"><span class="text-leaf font-bold mr-2">→</span> Fruit tree plantations</li>
                    <li class="flex items-start"><span class="text-leaf font-bold mr-2">→</span> Organic and natural farming support</li>
                    <li class="flex items-start"><span class="text-leaf font-bold mr-2">→</span> Open grazing systems</li>
                    <li class="flex items-start"><span class="text-leaf font-bold mr-2">→</span> Biogas and eco-friendly waste management</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if(window.gsap && window.ScrollTrigger) {
        const tl = gsap.timeline();
        tl.from(".reveal-text", { y: 50, opacity: 0, duration: 1, ease: "power3.out", delay: 0.2 })
          .from(".reveal-item", { y: 30, opacity: 0, duration: 1, ease: "power3.out" }, "-=0.6");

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
