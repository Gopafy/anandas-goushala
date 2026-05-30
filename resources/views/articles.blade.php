@extends('layouts.app')

@section('title', 'Articles & Seva Updates - Anandas Goushala')

@section('content')
<section class="pt-32 pb-16 bg-cream">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center slide-up">
        <h1 class="text-5xl md:text-6xl font-heading font-bold text-charcoal mb-6 text-balance">Articles & Seva Updates</h1>
        <p class="text-xl text-charcoal/70 max-w-2xl mx-auto">Read about our rescue missions, spiritual significance of Gau Seva, and community impact.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
@foreach($articles as $article)
    <article class="bg-cream rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all group slide-up">
        <div class="relative h-64 overflow-hidden">
            @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            @else
                <img src="https://loremflickr.com/800/600/cow,article" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            @endif
            @if($article->category)
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-saffron uppercase tracking-wide">
                    {{ $article->category }}
                </div>
            @endif
        </div>
        <div class="p-8">
            <div class="text-sm text-charcoal/50 mb-3">
                {{ $article->published_at ? $article->published_at->format('M d, Y') : '' }}
            </div>
            <h2 class="text-2xl font-heading font-bold text-charcoal mb-4 group-hover:text-saffron transition-colors">
                {{ $article->title }}
            </h2>
            <p class="text-charcoal/70 mb-6 line-clamp-3">
                {{ $article->short_description ?? Str::limit(strip_tags($article->content), 120) }}
            </p>
            <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center text-saffron font-semibold hover:text-ochre">
                Read Article
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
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
