@extends('admin.layouts.app')

@section('title', 'Articles')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-heading font-bold text-charcoal">Articles</h1>
        <p class="text-charcoal/60 text-sm">Manage Seva updates and blog content</p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="bg-saffron hover:bg-ochre text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
        + New Article
    </a>
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-xs font-medium text-charcoal/60 mb-1">Status</label>
        <select name="status" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
            <option value="">All</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
    </div>
    <button type="submit" class="bg-saffron text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-ochre transition-colors">Filter</button>
    <a href="{{ route('admin.articles.index') }}" class="text-sm text-charcoal/50 hover:text-charcoal py-2">Clear</a>
</form>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Title</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Category</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Published</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($articles as $article)
                <tr class="hover:bg-cream/50 transition-colors {{ $article->trashed() ? 'opacity-50' : '' }}">
                    <td class="px-6 py-4">
                        <div class="font-medium text-charcoal">{{ Str::limit($article->title, 60) }}</div>
                        <div class="text-xs text-charcoal/40 font-mono">/articles/{{ $article->slug }}</div>
                    </td>
                    <td class="px-6 py-4 text-charcoal/70">{{ $article->category }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $article->status === 'published' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ ucfirst($article->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-charcoal/50 text-xs">{{ $article->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if(!$article->trashed())
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-saffron hover:text-ochre text-xs font-medium">Edit</a>
                                <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="text-charcoal/40 hover:text-charcoal text-xs font-medium">Preview</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Delete this article?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-medium">Delete</button>
                                </form>
                            @else
                                <span class="text-xs text-red-400">Deleted</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-charcoal/40">No articles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $articles->withQueryString()->links() }}
    </div>
</div>
@endsection
