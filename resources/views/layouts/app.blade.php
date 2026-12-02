<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Anandas Goushala')</title>
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="Ananda's Seva Sadana Trust Goushala protects and cares for cows. Sponsor Gau Seva, book poojas and sevas, and support the goushala online.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', 'Anandas Goushala')">
        <meta property="og:description" content="Protecting Gau Mata with compassion. Donate, sponsor Gau Seva and book poojas online.">
        <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
        <meta name="twitter:card" content="summary">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#3E2723">
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NGO',
        'name' => "Ananda's Seva Sadana Trust Goushala",
        'url' => url('/'),
        'logo' => asset('assets/images/logo.png'),
        'email' => config('mail.from.address'),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}?v=2">

    <!-- Google Fonts: Poppins (headings) & Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@700;800&display=swap" rel="stylesheet">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-charcoal bg-cream antialiased min-h-screen flex flex-col relative">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:bg-white focus:text-charcoal focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg">Skip to main content</a>
    <!-- Global Noise Overlay -->
    <div class="fixed inset-0 bg-noise z-50 mix-blend-overlay pointer-events-none" aria-hidden="true"></div>
    <!-- Slim Top Progress Bar -->
    <div id="top-progress-bar"></div>
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <img src="{{ asset('assets/images/logo.png') }}?v=2" alt="ANANDA’S SEVA SADANA TRUST GOUSHALA" class="h-20 w-auto object-contain">
                        <span class="font-heading uppercase block text-left leading-none">
                            <span class="block text-[10px] sm:text-xs font-bold tracking-widest text-charcoal-800">Ananda’s Seva Sadana Trust</span>
                            <span class="block text-base sm:text-lg md:text-xl lg:text-2xl font-extrabold tracking-tight text-green-600">Goushala</span>
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ url('/') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">Home</a>
                    <a href="{{ url('/about') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">About</a>
                    <a href="{{ route('poojas.index') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">Poojas</a>
                    <a href="{{ url('/articles') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">Articles</a>
                    <a href="{{ url('/gallery') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">Gallery</a>
                    <a href="{{ url('/contact') }}" class="text-charcoal hover:text-ochre transition-colors font-medium">Contact</a>
                </nav>

                <!-- Donate Button -->
                <div class="hidden md:flex items-center">
                    <a href="{{ url('/donate') }}" class="bg-saffron hover:bg-ochre text-white px-6 py-2.5 rounded-full font-medium transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Donate Now
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden" x-data="{ open: false }">
                    <button @click="open = !open" type="button" class="text-charcoal hover:text-ochre p-2 focus:outline-none" aria-controls="mobile-menu" :aria-expanded="open.toString()">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <!-- Mobile Menu (Alpine.js) -->
                    <div id="mobile-menu" x-show="open" x-cloak @click.away="open = false" x-transition class="absolute top-full left-0 w-full bg-white shadow-lg py-2 border-t border-gray-100">
                        <a href="{{ url('/') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">Home</a>
                        <a href="{{ url('/about') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">About</a>
                        <a href="{{ route('poojas.index') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">Poojas</a>
                        <a href="{{ url('/articles') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">Articles</a>
                        <a href="{{ url('/gallery') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">Gallery</a>
                        <a href="{{ url('/contact') }}" class="block px-4 py-2 text-base font-medium text-charcoal hover:text-ochre hover:bg-cream/50">Contact</a>
                        <a href="{{ url('/donate') }}" class="block px-4 py-3 mt-2 text-base font-medium text-center text-white bg-saffron hover:bg-ochre mx-4 rounded-lg shadow">Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="flex-grow" tabindex="-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-charcoal text-cream mt-auto py-16 lg:py-20">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 40px;">
                <!-- Brand Info -->
                <div style="flex: 1 1 280px; max-width: 320px;">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('assets/images/logo.png') }}?v=2" alt="ANANDA’S SEVA SADANA TRUST GOUSHALA" class="h-16 w-auto bg-white/10 rounded-xl p-1 shrink-0">
                        <span class="font-heading font-extrabold text-white text-sm md:text-base leading-tight tracking-tight uppercase">
                            ANANDA’S SEVA SADANA<br>TRUST GOUSHALA
                        </span>
                    </div>
                    <p class="text-cream/80 text-sm leading-relaxed mb-6">
                        "Serve Cow – Serve Humanity"<br>
                        "Service to Life… Service to Divine"
                    </p>
                    <a href="{{ url('/donate') }}" class="inline-block bg-saffron hover:bg-white text-white hover:text-saffron px-6 py-2.5 rounded-full font-medium transition-colors text-sm shadow">
                        Donate Now
                    </a>
                </div>

                <!-- Quick Links -->
                <div style="flex: 1 1 140px; max-width: 180px;">
                    <h4 class="font-heading font-semibold text-base text-white mb-4">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Home</a></li>
                        <li><a href="{{ url('/about') }}" class="text-cream/80 hover:text-white transition-colors text-sm">About Us</a></li>
                        <li><a href="{{ route('poojas.index') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Poojas & Sevas</a></li>
                        <li><a href="{{ url('/articles') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Articles & Seva</a></li>
                        <li><a href="{{ url('/gallery') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Gallery</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div style="flex: 1 1 140px; max-width: 180px;">
                    <h4 class="font-heading font-semibold text-base text-white mb-4">Legal</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/privacy-policy') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms-and-conditions') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Terms & Conditions</a></li>
                        <li><a href="{{ url('/refund-policy') }}" class="text-cream/80 hover:text-white transition-colors text-sm">Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div style="flex: 1 1 280px; max-width: 380px;">
                    <h4 class="font-heading font-semibold text-base text-white mb-4">Contact Us</h4>
                    <ul class="space-y-4 text-sm text-cream/80">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-saffron mr-2 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Nanjapura Post - Halagur,<br>Gram Panchayat - Byadarahalli,<br>Malavalli Taluk, Mandya Dist - 571421</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-saffron mr-2 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+91 7090695002<br>+91 7676289023</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-saffron mr-2 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:anandasgoushala@gmail.com" class="hover:text-white transition-colors">anandasgoushala@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-white/10 mt-12 pt-8 text-center md:flex md:justify-between md:items-center">
                <p class="text-xs text-cream/50">
                    &copy; {{ date('Y') }} Anandas Goushala. All rights reserved.
                </p>
                <div class="mt-4 md:mt-0 flex items-center justify-center gap-1.5 text-xs text-cream/50">
                    <span>Designed & Developed by</span>
                    <a href="https://gopafy.com" target="_blank" rel="noopener" class="flex items-center gap-1 hover:text-white transition-colors">
                        <img src="{{ asset('assets/images/gopafy-Icon.png') }}" alt="Gopafy" class="h-4 w-auto object-contain rounded-full shadow-sm">
                        <span class="font-bold text-cream">gopafy.com</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Sticky Mobile Donate Button -->
    <div class="md:hidden fixed bottom-4 right-4 z-50">
        <a href="{{ url('/donate') }}" class="bg-saffron text-white p-4 rounded-full shadow-lg flex items-center justify-center transform hover:scale-105 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </a>
    </div>

    <!-- Slim Loader Script -->
    <script>
        (function() {
            var bar = document.getElementById('top-progress-bar');
            if (bar) {
                bar.style.width = '30%';
                window.addEventListener('load', function() {
                    bar.style.width = '100%';
                    setTimeout(function() {
                        bar.style.opacity = '0';
                    }, 300);
                });
                window.addEventListener('beforeunload', function() {
                    bar.style.opacity = '1';
                    bar.style.width = '70%';
                });
            }
        })();
    </script>
</body>
</html>
