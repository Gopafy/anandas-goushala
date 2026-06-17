@extends('layouts.app')

@section('title', 'Articles & Seva Updates - Anandas Goushala')

@section('content')
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-cream">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center slide-up">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-charcoal mb-4 text-balance">Articles & Seva Updates</h1>
        <p class="text-base md:text-lg text-charcoal/70 max-w-2xl mx-auto">Read about our rescue missions, spiritual significance of Gau Seva, and community impact.</p>
    </div>
</section>

<section class="py-16 bg-cream/30">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Search and Category Filters --}}
        <form method="GET" action="{{ route('articles.index') }}" class="mb-12 flex flex-wrap items-center justify-between gap-6 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm slide-up">
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <a href="{{ route('articles.index', request()->only('search')) }}" 
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider transition-all {{ !request('category') ? 'bg-saffron text-white shadow-md' : 'bg-cream text-charcoal/60 hover:bg-saffron/10' }}">
                    All
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('articles.index', array_merge(request()->only('search'), ['category' => $cat->name])) }}" 
                       class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider transition-all {{ request('category') === $cat->name ? 'bg-saffron text-white shadow-md' : 'bg-cream text-charcoal/60 hover:bg-saffron/10' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </div>
            
            <div class="relative w-full md:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." 
                       class="w-full bg-cream border border-gray-100 rounded-full px-6 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron pr-12 shadow-inner text-charcoal placeholder-charcoal/40">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-charcoal/40 hover:text-saffron transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>
        </form>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 md:gap-8">
@foreach($articles as $article)
    <article class="bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all group slide-up flex flex-col h-full">
        <div class="relative h-28 sm:h-48 md:h-64 overflow-hidden bg-gray-50">
            @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            @else
                <img src="https://images.unsplash.com/photo-1570051008600-b34bc4d05900?auto=format&fit=crop&q=80&w=800" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            @endif
            @if($article->category)
                <div class="absolute top-2.5 left-2.5 sm:top-4 sm:left-4 bg-white/95 backdrop-blur px-2.5 py-1 rounded-full text-[9px] sm:text-xs font-bold text-saffron uppercase tracking-wider shadow-sm">
                    {{ $article->category }}
                </div>
            @endif
        </div>
        <div class="p-3 sm:p-6 md:p-8 flex flex-col flex-grow">
            <div class="text-[10px] sm:text-xs md:text-sm text-charcoal/50 mb-1.5 sm:mb-3">
                {{ $article->published_at ? $article->published_at->format('M d, Y') : '' }}
            </div>
            <h2 class="text-sm sm:text-lg md:text-2xl font-heading font-bold text-charcoal mb-2 sm:mb-4 group-hover:text-saffron transition-colors line-clamp-1 sm:line-clamp-2">
                {{ $article->title }}
            </h2>
            <p class="text-charcoal/70 text-[11px] sm:text-sm md:text-base mb-4 sm:mb-6 line-clamp-2 sm:line-clamp-3 flex-grow">
                {{ $article->short_description ?? Str::limit(strip_tags($article->content), 120) }}
            </p>
            <div class="pt-3 border-t border-gray-100 mt-auto">
                <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center text-saffron font-bold hover:text-ochre text-[11px] sm:text-sm md:text-base">
                    Read Article
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </article>
@endforeach

{{-- Pagination --}}
<div class="mt-8">
    {{ $articles->links() }}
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
