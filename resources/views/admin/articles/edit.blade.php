@extends('admin.layouts.app')

@section('title', 'Edit Article')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.articles.index') }}" class="text-charcoal/50 hover:text-charcoal">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Edit Article</h1>
</div>

<form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                           class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                </div>
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Short Description *</label>
                    <textarea name="short_description" rows="2" required maxlength="500"
                              class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron resize-none">{{ old('short_description', $article->short_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Content *</label>
                    <textarea name="content" rows="16" required
                              class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron font-mono text-sm">{{ old('content', $article->content) }}</textarea>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-heading font-bold text-charcoal mb-4">SEO</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}" maxlength="70"
                               class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Meta Description</label>
                        <textarea name="meta_description" rows="2" maxlength="160"
                                  class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron resize-none">{{ old('meta_description', $article->meta_description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h2 class="font-heading font-bold text-charcoal mb-2">Publish</h2>
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Status</label>
                    <select name="status" class="w-full bg-cream border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                        <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $article->status) === 'published')>Published</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Category *</label>
                    <input type="text" name="category" value="{{ old('category', $article->category) }}" required
                           class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                </div>
                <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white py-3 rounded-xl font-bold transition-colors">Update Article</button>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-heading font-bold text-charcoal mb-4">Featured Image</h2>
                @if($article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}" class="w-full h-32 object-cover rounded-xl mb-3">
                @endif
                <input type="file" name="featured_image" accept="image/*"
                       class="w-full bg-cream border border-dashed border-gray-300 rounded-xl px-4 py-4 text-sm text-charcoal/60">
                <p class="text-xs text-charcoal/40 mt-2">Upload to replace current image</p>
            </div>
        </div>
    </div>
</form>
@endsection
