@extends('layouts.app')

@php
    $pageTitle = ($article->meta_title ?: $article->title) . ' | Anandas Goushala';
    $ogImage   = $article->og_image ?: $article->featured_image;
    $pubDate   = $article->published_at ? $article->published_at->toIso8601String() : null;
    $modDate   = $article->updated_at->toIso8601String();
@endphp

@section('title', $pageTitle)

@section('meta')
<meta name="description" content="{{ $article->meta_description }}">
<meta property="og:title" content="{{ $article->meta_title ?: $article->title }}">
<meta property="og:description" content="{{ $article->meta_description }}">
@if($ogImage)
<meta property="og:image" content="{{ asset('storage/' . $ogImage) }}">
@endif
<meta property="og:type" content="article">
@endsection

@section('content')
{{-- Hero --}}
<section class="pt-12 pb-8 md:pt-16 md:pb-10 bg-cream">
    <div class="max-w-[800px] mx-auto px-4 sm:px-6">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center text-sm text-saffron hover:text-ochre mb-8 transition-colors font-medium">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to All Articles
        </a>

        <div class="flex flex-wrap items-center gap-3 mb-5">
            <span class="bg-saffron/10 text-saffron text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest">{{ $article->category }}</span>
            @if($article->published_at)
            <span class="text-charcoal/40 text-sm">{{ $article->published_at->format('d F Y') }}</span>
            @endif
        </div>

        <h1 class="text-4xl md:text-5xl font-heading font-bold text-charcoal mb-6 leading-tight text-balance">
            {{ $article->title }}
        </h1>

        <p class="text-xl text-charcoal/70 leading-relaxed border-l-4 border-saffron pl-5 py-1 italic">
            {{ $article->short_description }}
        </p>

        @if(!empty($article->tags))
        <div class="flex flex-wrap gap-2 mt-6">
            @foreach($article->tags as $tag)
            <span class="bg-white text-charcoal/60 text-xs font-medium px-3 py-1.5 rounded-full border border-gray-200">#{{ $tag }}</span>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- Featured Image --}}
@if($article->featured_image)
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 -mt-2 mb-12">
    <div class="rounded-3xl overflow-hidden shadow-2xl aspect-video">
        <img src="{{ $article->image_url }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/article-placeholder.svg') }}';" alt="{{ $article->title }}" class="w-full h-full object-cover">
    </div>
</div>
@else
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 -mt-2 mb-12">
    <div class="rounded-3xl overflow-hidden h-64 bg-gradient-to-br from-saffron/20 via-ochre/10 to-cream flex items-center justify-center border border-gray-100">
        <svg class="w-24 h-24 text-saffron/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
    </div>
</div>
@endif

{{-- Article Content --}}
<section class="pb-24">
    <div class="max-w-[800px] mx-auto px-4 sm:px-6">

        <div class="article-content prose prose-lg max-w-none">
            {!! \App\Support\HtmlSanitizer::clean($article->content) !!}
        </div>

        {{-- CTA Box --}}
        <div class="mt-16 bg-gradient-to-br from-saffron to-ochre rounded-3xl p-8 md:p-12 text-center text-white relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-charcoal/10 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h3 class="text-2xl md:text-3xl font-heading font-bold mb-3">Support Our Mission</h3>
                <p class="text-white/80 mb-6 max-w-md mx-auto">Every act of Gau Seva creates ripples of compassion. Your contribution makes a real difference.</p>
                <a href="{{ url('/donate') }}" class="inline-flex items-center bg-white text-saffron font-bold px-8 py-4 rounded-full transition-all hover:bg-cream shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Donate Now
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        {{-- Related Articles --}}
        @if($related->count())
        <div class="mt-16 pt-12 border-t border-gray-100">
            <h2 class="text-2xl font-heading font-bold text-charcoal mb-8">Related Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($related as $rel)
                <a href="{{ route('articles.show', $rel->slug) }}" class="group bg-cream rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
                    @if($rel->featured_image)
                    <div class="h-40 overflow-hidden">
                        <img src="{{ $rel->image_url }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/article-placeholder.svg') }}';" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $rel->title }}">
                    </div>
                    @else
                    <div class="h-40 bg-gradient-to-br from-saffron/10 to-ochre/10 flex items-center justify-center">
                        <svg class="w-10 h-10 text-saffron/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    @endif
                    <div class="p-5">
                        <span class="text-xs text-saffron font-bold uppercase tracking-wide">{{ $rel->category }}</span>
                        <h3 class="font-heading font-bold text-charcoal mt-2 group-hover:text-saffron transition-colors leading-snug text-base">{{ Str::limit($rel->title, 55) }}</h3>
                        <p class="text-xs text-charcoal/40 mt-2">{{ $rel->published_at?->format('d M Y') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

<style>
.article-content { line-height: 1.8; color: rgba(30,24,18,0.8); font-size: 1.1rem; }
.article-content h2 { font-family: var(--font-heading, 'Playfair Display', serif); font-size: 1.75rem; font-weight: 700; color: #1e1812; margin: 2.5rem 0 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb; }
.article-content h3 { font-family: var(--font-heading, 'Playfair Display', serif); font-size: 1.4rem; font-weight: 700; color: #1e1812; margin: 2rem 0 0.75rem; }
.article-content p { margin-bottom: 1.25rem; }
.article-content a { color: #FA8128; text-decoration: none; }
.article-content a:hover { color: #d4691a; text-decoration: underline; }
.article-content strong { color: #1e1812; font-weight: 700; }
.article-content ul, .article-content ol { padding-left: 1.5rem; margin-bottom: 1.25rem; }
.article-content ul { list-style-type: disc; }
.article-content ol { list-style-type: decimal; }
.article-content li { margin-bottom: 0.5rem; }
.article-content blockquote { border-left: 4px solid #FA8128; background: rgba(250,129,40,0.05); border-radius: 0 1rem 1rem 0; padding: 1rem 1.5rem; margin: 1.5rem 0; font-style: italic; }
.article-content img { border-radius: 1rem; box-shadow: 0 4px 24px rgba(0,0,0,0.1); }
.article-content table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; }
.article-content th { background: rgba(250,129,40,0.1); color: #1e1812; font-weight: 700; padding: 0.75rem 1rem; text-align: left; border-bottom: 2px solid rgba(250,129,40,0.2); }
.article-content td { padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; }
.article-content tr:last-child td { border-bottom: none; }
</style>
@endsection
