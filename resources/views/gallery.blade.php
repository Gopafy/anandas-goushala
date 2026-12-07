@extends('layouts.app')

@section('title', 'Gallery — Moments of Seva | Anandas Goushala')

@section('content')
{{-- Hero --}}
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-charcoal text-cream relative overflow-hidden">
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-saffron rounded-full opacity-10 blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-ochre rounded-full opacity-10 blur-3xl"></div>
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 slide-up">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Moments of Seva</h1>
        <p class="text-base md:text-lg text-cream/70 max-w-2xl mx-auto">A visual journey into the lives of our rescued cows and the daily dedication of our volunteers.</p>
    </div>
</section>

{{-- Gallery --}}
<section class="py-16 md:py-24 bg-cream min-h-screen relative overflow-hidden">
    <div class="absolute top-20 left-0 w-96 h-96 bg-saffron/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-0 w-96 h-96 bg-ochre/5 rounded-full blur-3xl"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap justify-center gap-2 sm:gap-3 mb-10 sm:mb-16 slide-up" id="filter-tabs">
            <button data-filter="all" class="filter-btn active-filter bg-charcoal text-white px-4 py-2 sm:px-8 sm:py-3 rounded-full font-bold text-xs sm:text-sm tracking-wide transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                All Highlights
            </button>
            @foreach($albums->unique() as $album)
            <button data-filter="{{ Str::slug($album) }}" class="filter-btn bg-white text-charcoal hover:bg-saffron hover:text-white px-4 py-2 sm:px-8 sm:py-3 rounded-full font-bold text-xs sm:text-sm tracking-wide transition-all border border-gray-100 hover:border-saffron shadow-sm hover:shadow-lg transform hover:-translate-y-0.5">
                {{ $album }}
            </button>
            @endforeach
        </div>

        @if($items->count() > 0)
        {{-- Uniform grid: items read left to right, row by row (20 per page) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6" id="gallery-grid">

            @foreach($items as $item)
            <div class="gallery-card relative aspect-[4/3] rounded-3xl overflow-hidden group slide-up shadow-sm hover:shadow-2xl transition-all duration-500 cursor-pointer"
                 data-album="{{ Str::slug($item->album) }}"
                 data-type="{{ $item->type }}">

                @if($item->type === 'youtube')
                    {{-- YouTube Video Card --}}
                    <img src="{{ $item->thumbnail_url }}"
                         class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                         alt="{{ $item->title }}"
                         loading="lazy">
                    <div class="absolute inset-0 bg-charcoal/30 group-hover:bg-charcoal/50 transition-colors duration-500 flex items-center justify-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white border border-white/40 transform group-hover:scale-110 transition-transform duration-500 shadow-xl">
                            <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>

                @elseif($item->file_path)
                    {{-- Local Image --}}
                    <img src="{{ $item->thumb_url }}" decoding="async"
                         class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                         alt="{{ $item->title }}"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                @else
                    {{-- Placeholder for image entries without file_path (seeded demo) --}}
                    <div class="w-full h-full bg-gradient-to-br from-saffron/20 via-ochre/10 to-cream flex items-center justify-center">
                        <svg class="w-16 h-16 text-saffron/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                @endif

                {{-- Caption Overlay --}}
                <div class="absolute bottom-0 left-0 right-0 p-5 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                    <div class="glass-dark p-4 rounded-2xl border border-white/10">
                        <div class="flex items-center justify-between">
                            <div>
                                @if($item->title)
                                <h4 class="text-white font-heading font-bold text-base mb-0.5">{{ $item->title }}</h4>
                                @endif
                                @if($item->description)
                                <p class="text-cream/80 text-xs leading-relaxed line-clamp-2">{{ $item->description }}</p>
                                @endif
                            </div>
                            @if($item->album)
                            <span class="shrink-0 ml-3 text-xs bg-white/10 text-cream px-2 py-1 rounded-full">{{ $item->album }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- YouTube link wrapper --}}
                @if($item->type === 'youtube' && $item->youtube_url)
                <a href="{{ $item->youtube_url }}" target="_blank" rel="noopener" class="absolute inset-0 z-10"></a>
                @endif
            </div>
            @endforeach

        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
        <div class="mt-16 flex justify-center">
            {{ $items->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-24">
            <svg class="w-20 h-20 text-charcoal/20 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-2xl font-heading font-bold text-charcoal/40 mb-2">No media yet</h3>
            <p class="text-charcoal/30">The gallery will be filled soon. Check back later.</p>
        </div>
        @endif

    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // GSAP scroll animations
    if (window.gsap && window.ScrollTrigger) {
        gsap.utils.toArray('.slide-up').forEach(el => {
            gsap.from(el, {
                y: 50, opacity: 0, duration: 1, ease: "power3.out",
                scrollTrigger: { trigger: el, start: "top 90%" }
            });
        });
    }

    // Filter tabs
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.gallery-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;

            // Toggle active state
            filterBtns.forEach(b => {
                b.classList.remove('active-filter', 'bg-charcoal', 'text-white');
                b.classList.add('bg-white', 'text-charcoal');
            });
            btn.classList.add('active-filter', 'bg-charcoal', 'text-white');
            btn.classList.remove('bg-white', 'text-charcoal');

            // Filter cards
            cards.forEach(card => {
                if (filter === 'all' || card.dataset.album === filter) {
                    card.style.display = '';
                    card.style.opacity = '1';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
