@extends('layouts.app')

@section('title', 'Anandas Goushala - Protecting Gau Mata')

@section('content')
<style>
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}
.float-anim {
    animation: float 6s ease-in-out infinite;
    will-change: transform;
}
.float-anim-delayed {
    animation: float 6s ease-in-out infinite;
    animation-delay: 3s;
    will-change: transform;
}
.donations-swiper .swiper-wrapper,
.gallery-swiper .swiper-wrapper {
    transition-timing-function: linear !important;
}
</style>
@php
    $heroImages = [
        'https://images.unsplash.com/photo-1599307848808-fb36c798ee87?q=80&w=1618&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'https://images.unsplash.com/photo-1589923188900-85dae440097e?auto=format&fit=crop&q=80&w=1600',
        'https://images.unsplash.com/photo-1596733430284-f7437764b1a9?auto=format&fit=crop&q=80&w=1600',
        'https://images.unsplash.com/photo-1546445317-29f4545e9d53?auto=format&fit=crop&q=80&w=1600'
    ];
    $randomHeroImage = $heroImages[array_rand($heroImages)];
@endphp
<!-- Hero Section (GSAP Parallax & Reveal) -->
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-charcoal clip-path-slant" id="hero">
    <!-- Parallax Image Background -->
    <div class="absolute inset-0 w-full h-full" id="hero-bg">
        <video id="hero-video" class="object-cover w-full h-full opacity-60"
               autoplay muted loop playsinline preload="metadata"
               poster="{{ asset('assets/video/hero-poster.jpg') }}"
               aria-label="Video of cows being cared for at the goushala">
            <source src="{{ asset('assets/video/hero.mp4') }}" type="video/mp4">
            {{-- Browsers without video support show this image instead --}}
            <img src="{{ $randomHeroImage }}" alt="Indian Cow at Goushala" class="object-cover w-full h-full" />
        </video>
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal via-charcoal/40 to-transparent"></div>
    </div>
    
    <button type="button" id="hero-sound" class="absolute bottom-8 right-4 sm:right-8 z-20 w-11 h-11 rounded-full glass-dark text-cream border border-white/20 flex items-center justify-center hover:text-saffron transition-colors" aria-pressed="false" aria-label="Turn video sound on">
        <svg id="hero-sound-off" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707A1 1 0 0112 5.586v12.828a1 1 0 01-1.707.707L5.586 15zM17 14l4-4m0 4l-4-4"/></svg>
        <svg id="hero-sound-on" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072M18.364 5.636a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707A1 1 0 0112 5.586v12.828a1 1 0 01-1.707.707L5.586 15z"/></svg>
    </button>

    <div class="relative z-10 max-w-[1200px] w-full mx-auto px-4 sm:px-6 lg:px-8 mt-12 sm:mt-16 lg:mt-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-8">
                <div class="inline-block glass-dark text-saffron px-4 py-1.5 rounded-full text-sm font-medium tracking-wide mb-6 reveal-item backdrop-blur-xl border-white/20">
                    <span class="inline-block w-2 h-2 rounded-full bg-saffron mr-2 animate-pulse"></span>
                    Ananda’s Seva Sadana Trust
                </div>
                
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-heading font-bold text-cream tracking-tight leading-[1.1] text-balance">
                    <span class="block reveal-text">Serving Humanity</span>
                    <span class="block reveal-text">Through <span class="text-saffron">Gau Seva</span>,</span>
                    <span class="block reveal-text">Compassion & Sustainability.</span>
                </h1>
                
                <p class="mt-5 sm:mt-6 md:mt-8 text-sm sm:text-base md:text-lg lg:text-xl text-cream/80 max-w-xl leading-relaxed reveal-item font-light text-balance">
                    Join our mission to create a peaceful and self-sustaining ecosystem where cows are treated with dignity, nature is nurtured responsibly, and society is inspired.
                </p>
                
                <div class="mt-6 sm:mt-8 md:mt-10 flex flex-col sm:flex-row gap-4 reveal-item">
                    <a href="{{ url('/donate') }}" class="group relative inline-flex items-center justify-center bg-saffron text-white px-8 py-4 rounded-full font-medium text-lg overflow-hidden transition-all hover:scale-105 hover:shadow-[0_0_40px_rgba(255,143,0,0.4)]">
                        <span class="relative z-10 flex items-center">
                            Donate Now
                            <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </span>
                        <div class="absolute inset-0 bg-ochre transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>
                    </a>
                    
                    <a href="{{ url('/about') }}" class="inline-flex items-center justify-center glass text-white hover:text-saffron px-8 py-4 rounded-full font-medium text-lg transition-all hover:bg-white border-white/20 hover:scale-105">
                        Discover Our Mission
                    </a>
                </div>
            </div>
            
            <!-- Hero Floating Elements -->
            <div class="hidden lg:block lg:col-span-4 relative h-full">
                <!-- Wrapper for card 1 to separate GSAP entrance from CSS float -->
                <div class="absolute top-1/2 -translate-y-1/2 right-0 w-64 reveal-card">
                    <div class="glass-dark p-6 rounded-3xl border border-white/10 shadow-2xl float-anim">
                        <div class="w-12 h-12 bg-leaf/20 rounded-full flex items-center justify-center mb-4 text-leaf">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-1">Daily Feeding</h3>
                        <p class="text-cream/70 text-sm">Providing nutritious fodder every single day to all our cows.</p>
                    </div>
                </div>
                
                <!-- Wrapper for card 2 to separate GSAP entrance from CSS float -->
                <div class="absolute top-1/4 -translate-y-full -left-12 w-48 reveal-card">
                    <div class="glass-dark p-5 rounded-3xl border border-white/10 shadow-2xl float-anim-delayed">
                        <div class="w-10 h-10 bg-saffron/20 rounded-full flex items-center justify-center mb-3 text-saffron">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <div class="text-3xl font-heading font-bold text-white mb-1">24/7</div>
                        <p class="text-cream/70 text-xs">Medical & Vet Care</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About / Bento Box Grid -->
<section class="py-16 md:py-24 bg-cream relative z-20">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 md:mb-12 max-w-2xl slide-up">
            <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-2 flex items-center">
                <span class="w-8 h-px bg-saffron mr-4"></span>
                Our Initiatives
            </h2>
            <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal text-balance">Support a sustainable and spiritual ecosystem.</h3>
        </div>

        <!-- Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[300px]">
            <!-- Main Large Card -->
            <div class="md:col-span-2 md:row-span-2 relative rounded-3xl overflow-hidden group bento-item">
                <img src="https://i.pinimg.com/736x/4b/9a/0c/4b9a0c0e54e8c9d8e730f43ab6248739.jpg" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Plant a Tree" />
                <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/40 to-transparent"></div>
                <div class="absolute bottom-0 left-0 p-8 md:p-12 w-full">
                    <div class="w-12 h-12 bg-leaf text-white rounded-full flex items-center justify-center mb-6 transform -translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="flex items-center justify-between">
                        <h4 class="text-3xl md:text-4xl font-heading font-bold text-white mb-2">Plant a Fruit Tree</h4>
                        <span class="text-saffron font-bold text-xl">₹1,001</span>
                    </div>
                    <p class="text-cream/90 text-lg max-w-lg mb-4">150 Trees Green Mission. Create shade, provide natural fruit (Mango, Guava, Banana), and support environmental sustainability within the Goushala.</p>
                    <a href="{{ url('/donate?amount=1001&purpose=Tree') }}" class="inline-block bg-saffron hover:bg-white text-white hover:text-saffron px-5 py-2 rounded-full font-medium transition-colors text-sm">Gift a Tree</a>
                </div>
            </div>
            
            <!-- Small Top Card -->
            <div class="bg-white rounded-3xl p-8 flex flex-col justify-between border border-gray-100 shadow-sm hover:shadow-xl transition-all group bento-item relative overflow-hidden">
                <img src="https://thumbs.dreamstime.com/b/beautiful-little-calf-dairy-farm-newborn-baby-cow-baby-cow-170999921.jpg" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Plant a Tree" />
                <div class="absolute inset-0 bg-gradient-to-t from-white/90 via-white/40 to-transparent"></div>
                <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-ochre/20 rounded-full transition-transform duration-500 group-hover:scale-150"></div>
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-saffron/5 rounded-full transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 bg-saffron/10 text-saffron rounded-2xl flex items-center justify-center relative z-10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="relative z-10 mt-8">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="text-xl font-heading font-bold text-charcoal leading-tight">Feed Gomata<br>Sponsorship</h4>
                    </div>
                    <p class="text-charcoal/70 mb-4 text-sm">Yearly Gau Seva sponsorship for daily feeding and medical care.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-saffron font-bold">₹25,000 / yr</span>
                        <a href="{{ url('/donate?amount=25000&purpose=Feed') }}" class="text-saffron text-sm font-bold hover:text-ochre">Donate →</a>
                    </div>
                </div>
            </div>
            
            <!-- Small Bottom Card -->
            <div class="bg-charcoal rounded-3xl p-8 flex flex-col justify-between border border-charcoal/80 shadow-sm hover:shadow-xl transition-all group bento-item relative overflow-hidden text-white">
                <img src="https://i.pinimg.com/736x/4b/9a/0c/4b9a0c0e54e8c9d8e730f43ab6248739.jpg" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Plant a Tree" />
                <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/40 to-transparent"></div>
                <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-ochre/20 rounded-full transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 bg-ochre/20 text-saffron rounded-2xl flex items-center justify-center relative z-10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <div class="relative z-10 mt-8">
                    <h4 class="text-xl font-heading font-bold mb-2">Saswatha Pooja</h4>
                    <p class="text-cream/70 text-sm mb-4">Yearly divine seva including Gow Pooja, Aarti, and Sankalpa for your family's wellbeing.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-saffron font-bold">₹25,000 / yr</span>
                        <a href="{{ url('/donate?amount=25000&purpose=Pooja') }}" class="text-saffron text-sm font-bold hover:text-white">Donate →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact / Dark Scroll Trigger Section -->
<section class="py-32 bg-charcoal text-cream relative overflow-hidden" id="impact-section">
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-[28rem] h-[28rem] rounded-full opacity-25" style="background: radial-gradient(circle, rgba(250,129,40,.55) 0%, transparent 65%)"></div>
    <div class="absolute bottom-0 right-1/4 w-[28rem] h-[28rem] rounded-full opacity-25" style="background: radial-gradient(circle, rgba(230,110,21,.55) 0%, transparent 65%)"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="impact-text">
                <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-2">Our Impact</h2>
                <h3 class="text-4xl md:text-5xl lg:text-6xl font-heading font-bold mb-4 md:mb-6 text-balance">Every single life saved is a blessing earned.</h3>
                <p class="text-cream/70 text-base md:text-lg leading-relaxed mb-6 md:mb-8 max-w-lg">
                    Through the generous support of our community, we have been able to provide life-saving treatments, constant nourishment, and a peaceful environment to thousands of cows.
                </p>
                <a href="{{ url('/donate') }}" class="inline-flex items-center text-saffron font-semibold hover:text-white transition-colors group text-lg">
                    See how you can help
                    <svg class="w-6 h-6 ml-2 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <!-- Animated Counters -->
            <div class="grid grid-cols-2 gap-x-4 sm:gap-x-8 gap-y-8 sm:gap-y-12">
                <div class="counter-box border-l border-white/10 pl-4 sm:pl-6">
                    <div class="text-3xl sm:text-5xl lg:text-7xl font-heading font-bold text-white mb-2" data-target="500">0</div>
                    <div class="text-saffron font-medium text-xs sm:text-sm tracking-wider uppercase">Cows Protected</div>
                </div>
                <div class="counter-box border-l border-white/10 pl-4 sm:pl-6">
                    <div class="text-3xl sm:text-5xl lg:text-7xl font-heading font-bold text-white mb-2" data-target="1200">0</div>
                    <div class="text-saffron font-medium text-xs sm:text-sm tracking-wider uppercase">Happy Donors</div>
                </div>
                <div class="counter-box border-l border-white/10 pl-4 sm:pl-6">
                    <div class="text-3xl sm:text-5xl lg:text-7xl font-heading font-bold text-white mb-2" data-target="300">0</div>
                    <div class="text-saffron font-medium text-xs sm:text-sm tracking-wider uppercase">Rescued Animals</div>
                </div>
                <div class="counter-box border-l border-white/10 pl-4 sm:pl-6">
                    <div class="text-3xl sm:text-5xl lg:text-7xl font-heading font-bold text-white mb-2" data-target="2000">0</div>
                    <div class="text-saffron font-medium text-xs sm:text-sm tracking-wider uppercase">Daily Feedings</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Donations Carousel -->
<section class="py-16 md:py-24 bg-cream/30 overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mb-8 md:mb-12">
        <div>
            <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-2">Our Supporters</h2>
            <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal">Recent Seva Contributions</h3>
        </div>
    </div>

    <div class="swiper donations-swiper px-4 sm:px-6 lg:px-8 max-w-[1400px] mx-auto pb-12 cursor-grab">
        <div class="swiper-wrapper">
            @forelse($recentDonations as $donation)
            <div class="swiper-slide">
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-all h-full flex flex-col justify-between min-h-[160px] sm:min-h-[220px]">
                    <div>
                        <div class="flex items-center justify-between mb-3 sm:mb-6">
                            <div class="w-8 h-8 sm:w-12 sm:h-12 bg-saffron/10 rounded-xl sm:rounded-2xl flex items-center justify-center text-saffron">
                                <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                            </div>
                            <span class="text-[10px] sm:text-xs text-charcoal/50">{{ $donation->created_at->format('d M Y') }}</span>
                        </div>
                        <h4 class="text-sm sm:text-xl font-heading font-bold text-charcoal mb-1 sm:mb-2 text-wrap">
                            {{ $donation->is_anonymous ? 'Anonymous Devotee' : $donation->donor_name }}
                        </h4>
                        <p class="text-[10px] sm:text-sm text-charcoal/60">Gau Seva Sponsorship</p>
                    </div>
                    <div class="text-base sm:text-2xl font-bold text-saffron mt-3 sm:mt-6">
                        ₹{{ number_format($donation->amount) }}
                    </div>
                </div>
            </div>
            @empty
            <div class="swiper-slide">
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-8 border border-gray-100 shadow-sm text-center min-h-[160px] sm:min-h-[220px] flex flex-col items-center justify-center">
                    <p class="text-charcoal/40 font-heading font-bold text-sm">No contributions recorded yet</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Interactive Swiper Poojas & Sevas -->
<section class="py-16 md:py-24 bg-white overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mb-8 md:mb-12">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-2">Sacred Rituals</h2>
                <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal">Poojas & Sevas</h3>
            </div>
            <a href="{{ route('poojas.index') }}" class="inline-flex items-center text-saffron hover:text-ochre font-bold text-sm sm:text-base group transition-colors">
                View All Sevas
                <svg class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- Swiper Container — DB Driven -->
    <div class="swiper poojas-swiper px-4 sm:px-6 lg:px-8 max-w-[1400px] mx-auto pb-12 cursor-grab">
        <div class="swiper-wrapper">
            @forelse($poojas as $index => $pooja)
            <div class="swiper-slide {{ $index % 2 === 1 ? 'mt-6 sm:mt-12' : '' }}">
                <div class="bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg transition-all group flex flex-col h-full cursor-grab active:cursor-grabbing">
                    <div class="relative h-28 sm:h-48 overflow-hidden bg-cream/10">
                        @if($pooja->image_path)
                            <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="{{ $pooja->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @else
                            <img src="{{ asset('assets/images/pooja_default.png') }}" alt="{{ $pooja->name }}" class="w-full h-full object-contain p-4 transition-transform duration-700 group-hover:scale-105" />
                        @endif
                    </div>
                    <div class="p-3 sm:p-5 flex flex-col flex-grow">
                        <h4 class="text-sm sm:text-lg font-heading font-bold text-charcoal mb-1.5 group-hover:text-saffron transition-colors line-clamp-1">
                            {{ $pooja->name }}
                        </h4>
                        <p class="text-charcoal/60 text-[10px] sm:text-xs mb-3 line-clamp-2 flex-grow">
                            {{ $pooja->description }}
                        </p>
                        <div class="mb-3 text-center bg-green-50/50 py-1.5 px-3 rounded-xl border border-green-100/30">
                            <span class="text-xs sm:text-base font-heading font-bold text-green-600">₹{{ number_format($pooja->price) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-50 mt-auto">
                            <a href="{{ route('poojas.show', $pooja->id) }}" class="w-full inline-flex justify-center items-center bg-saffron hover:bg-ochre text-white font-bold py-1.5 px-3 rounded-lg sm:rounded-xl transition-all shadow-md hover:shadow-lg text-[10px] sm:text-xs">
                                Book Seva
                                <svg class="w-3 h-3 ml-1 sm:ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="swiper-slide">
                <div class="bg-white rounded-2xl sm:rounded-3xl p-8 border border-gray-100 shadow-sm text-center min-h-[300px] flex flex-col items-center justify-center">
                    <p class="text-charcoal/40 font-heading font-bold text-sm">No Poojas are currently active</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Interactive Swiper Gallery -->
<section class="py-16 md:py-24 bg-cream/30 overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mb-8 md:mb-12">
        <div>
            <h2 class="text-saffron font-bold tracking-widest uppercase text-sm mb-2">Gallery</h2>
            <h3 class="text-4xl md:text-5xl font-heading font-bold text-charcoal">Moments of Seva</h3>
        </div>
    </div>

    <!-- Swiper Container — DB Driven -->
    <div class="swiper gallery-swiper px-4 sm:px-6 lg:px-8 max-w-[1400px] mx-auto pb-12 cursor-grab">
        <div class="swiper-wrapper">
            @forelse($galleryItems as $index => $item)
            <div class="swiper-slide {{ $index % 2 === 1 ? 'mt-6 sm:mt-12' : '' }}">
                <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden aspect-[4/5] group shadow-sm hover:shadow-2xl transition-all duration-500 cursor-grab active:cursor-grabbing">
                    @if($item->file_path)
                        <img src="{{ $item->thumb_url }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" alt="{{ $item->title }}" loading="lazy" decoding="async" />
                    @else
                        {{-- Placeholder when no image uploaded yet (seeded demo records) --}}
                        <div class="w-full h-full bg-gradient-to-br from-saffron/20 via-ochre/10 to-cream flex items-center justify-center min-h-[180px] sm:min-h-[300px]">
                            <svg class="w-16 h-16 text-saffron/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 sm:p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="glass-dark p-2 sm:p-4 rounded-xl sm:rounded-2xl border border-white/10">
                            <h4 class="text-white font-heading font-bold text-sm sm:text-lg mb-0.5 sm:mb-1">{{ $item->title }}</h4>
                            @if($item->album)
                            <span class="text-cream/70 text-[10px] sm:text-xs">{{ $item->album }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            {{-- Fallback if no gallery items exist yet --}}
            @foreach(['Morning Prayers','Daily Feeding','Gau Aarti','Medical Care'] as $idx => $label)
            <div class="swiper-slide {{ $idx % 2 === 1 ? 'mt-6 sm:mt-12' : '' }}">
                <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden min-h-[180px] sm:min-h-[300px] bg-gradient-to-br from-saffron/20 via-ochre/10 to-cream flex items-center justify-center group shadow-sm">
                    <div class="text-center p-4 sm:p-8">
                        <svg class="w-10 h-10 sm:w-16 sm:h-16 text-saffron/30 mx-auto mb-2 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-charcoal/40 font-heading font-bold text-xs sm:text-sm">{{ $label }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

<!-- Scripts for Animations -->
<script>
document.addEventListener("DOMContentLoaded", (event) => {
    // Make sure gsap and ScrollTrigger are available from app.js
    if(window.gsap && window.ScrollTrigger) {

        // Hero Text Reveal
        const tl = gsap.timeline();
        tl.from(".reveal-text", {
            y: 100,
            opacity: 0,
            duration: 1.2,
            stagger: 0.15,
            ease: "power4.out",
            delay: 0.2
        })
        .from(".reveal-item", {
            y: 30,
            opacity: 0,
            duration: 1,
            stagger: 0.1,
            ease: "power3.out"
        }, "-=0.8")
        .from(".reveal-card", {
            x: 50,
            opacity: 0,
            duration: 1.2,
            stagger: 0.2,
            ease: "power3.out"
        }, "-=1");


        // Slide Up Elements (Bento Box)
        gsap.utils.toArray('.slide-up, .bento-item').forEach(element => {
            gsap.from(element, {
                y: 50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: element,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                }
            });
        });

        // Impact Counter Animation
        gsap.utils.toArray('.counter-box').forEach(box => {
            const numEl = box.querySelector('[data-target]');
            const target = parseInt(numEl.getAttribute('data-target'));
            
            gsap.to(numEl, {
                innerHTML: target,
                duration: 2.5,
                snap: { innerHTML: 1 },
                ease: "power2.out",
                scrollTrigger: {
                    trigger: "#impact-section",
                    start: "top 70%",
                },
                onUpdate: function() {
                    numEl.innerHTML = Math.round(this.targets()[0].innerHTML);
                }
            });
            
            gsap.from(box, {
                y: 30,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: "#impact-section",
                    start: "top 70%",
                }
            });
        });

        // Impact Section Reveal
        gsap.from(".impact-text > *", {
            x: -30,
            opacity: 0,
            duration: 1,
            stagger: 0.1,
            ease: "power3.out",
            scrollTrigger: {
                trigger: "#impact-section",
                start: "top 75%",
            }
        });
    }

    // Initialize Swiper Carousels
    if(window.Swiper) {
        new Swiper('.poojas-swiper', {
            slidesPerView: 1.2,
            spaceBetween: 16,
            loop: false,
            breakpoints: {
                640: { slidesPerView: 2.2, spaceBetween: 20 },
                1024: { slidesPerView: 3.8, spaceBetween: 24 },
            },
            grabCursor: true,
        });

        const marquees = [];
        const track = (swiper) => marquees.push(swiper);

        track(new Swiper('.gallery-swiper', {
            slidesPerView: 2.2,
            spaceBetween: 10,
            loop: true,
            freeMode: true,
            speed: 8000,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                640: { slidesPerView: 2.8, spaceBetween: 16 },
                1024: { slidesPerView: 3.8, spaceBetween: 24 },
            },
            grabCursor: true,
        }));

        track(new Swiper('.donations-swiper', {
            slidesPerView: 1.6,
            spaceBetween: 10,
            loop: true,
            freeMode: true,
            speed: 8000,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                640: { slidesPerView: 2.2, spaceBetween: 16 },
                768: { slidesPerView: 2.8, spaceBetween: 20 },
                1024: { slidesPerView: 3.2, spaceBetween: 24 },
            },
            grabCursor: true,
        }));

        // Continuous marquees burn CPU/GPU even when scrolled out of view: run them only while visible.
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    const swiper = entry.target.swiper;
                    if (!swiper || !swiper.autoplay) return;
                    entry.isIntersecting ? swiper.autoplay.start() : swiper.autoplay.stop();
                });
            }, { rootMargin: '100px' });
            marquees.forEach((swiper) => io.observe(swiper.el));
        }
    }
});

// Hero video: pause for reduced-motion users; sound is off until the visitor opts in.
(function () {
    const video = document.getElementById('hero-video');
    const btn = document.getElementById('hero-sound');
    if (!video || !btn) return;

    const saveData = navigator.connection && navigator.connection.saveData;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || saveData) {
        video.removeAttribute('autoplay');
        video.pause();
        btn.classList.add('hidden');
    } else if ('IntersectionObserver' in window) {
        // Do not decode video frames while the hero is scrolled out of view.
        new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { video.play().catch(() => {}); } else { video.pause(); }
            });
        }, { threshold: 0.05 }).observe(video);
    }

    btn.addEventListener('click', () => {
        video.muted = !video.muted;
        if (!video.muted) video.play().catch(() => {});
        btn.setAttribute('aria-pressed', String(!video.muted));
        btn.setAttribute('aria-label', video.muted ? 'Turn video sound on' : 'Turn video sound off');
        document.getElementById('hero-sound-on').classList.toggle('hidden', video.muted);
        document.getElementById('hero-sound-off').classList.toggle('hidden', !video.muted);
    });
})();
</script>
@endsection
