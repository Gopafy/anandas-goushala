@extends('admin.layouts.app')

@section('title', 'Edit Article')

@section('content')
<!-- Include Quill stylesheet -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.articles.index') }}" class="text-charcoal/50 hover:text-charcoal">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Edit Article</h1>
</div>

<div x-data="{ 
    categories: @js($categories),
    showCatModal: false,
    newCatName: '',
    addCat() {
        if (!this.newCatName.trim()) return;
        fetch('{{ route('admin.categories.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ name: this.newCatName })
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                this.categories.push(res.category);
                const select = document.querySelector('select[name=\'category\']');
                if (select) {
                    const opt = document.createElement('option');
                    opt.value = res.category.name;
                    opt.textContent = res.category.name;
                    select.appendChild(opt);
                    select.value = res.category.name;
                }
                this.newCatName = '';
                this.showCatModal = false;
            } else {
                alert(res.message || 'Error creating category');
            }
        });
    }
}">
    <form id="edit-article-form" action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" onsubmit="syncQuillContent(event)" data-confirm="Are you sure you want to save the changes to this article?">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                            <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                                   class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal/70 mb-1">Short Description *</label>
                            <textarea name="short_description" rows="2" required maxlength="500"
                                      class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron resize-none">{{ old('short_description', $article->short_description) }}</textarea>
                            @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal/70 mb-1.5">Content *</label>
                            <!-- Hidden Field for Form Submission -->
                            <input type="hidden" name="content" id="article-content-hidden" value="{{ old('content', $article->content) }}">
                            <!-- Quill Editor Container -->
                            <div class="rounded-xl overflow-hidden border border-gray-200 bg-cream">
                                <div id="quill-editor" style="height: 350px; font-size: 15px;" class="font-sans">
                                    {!! \App\Support\HtmlSanitizer::clean(old('content', $article->content)) !!}
                                </div>
                            </div>
                            @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">
                {{-- Featured Image Card (moved above submit card) --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-heading font-bold text-charcoal mb-4">Featured Image</h2>
                    @if($article->featured_image)
                        <div class="mb-4 rounded-xl overflow-hidden aspect-[16/9] bg-cream border border-gray-100">
                            <img src="{{ asset('storage/' . $article->featured_image) }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="featured_image" accept="image/*"
                           class="w-full bg-cream border border-dashed border-gray-300 rounded-xl px-4 py-4 text-sm text-charcoal/60 focus:outline-none">
                    <p class="text-xs text-charcoal/40 mt-2">Upload to replace current image</p>
                    @error('featured_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Save Card (contains Save button) --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-heading font-bold text-charcoal mb-4">Publish Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-charcoal/70 mb-1">Status</label>
                            <select name="status" class="w-full bg-cream border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                                <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
                                <option value="published" @selected(old('status', $article->status) === 'published')>Published</option>
                            </select>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-sm font-medium text-charcoal/70">Category *</label>
                                <button type="button" @click="showCatModal = true" class="text-xs text-saffron hover:text-ochre font-bold cursor-pointer">+ Add Category</button>
                            </div>
                            <select name="category" required class="w-full bg-cream border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                                <option value="">Select Category</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.name" x-text="cat.name" :selected="cat.name === '{{ old('category', $article->category) }}'"></option>
                                </template>
                            </select>
                            @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white py-3 rounded-xl font-bold transition-colors shadow-md">
                            Update Article
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Create Category Modal -->
    <div x-show="showCatModal" class="fixed inset-0 z-50 overflow-y-auto bg-charcoal/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" @click="showCatModal = false">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative" @click.stop>
            <button @click="showCatModal = false" class="absolute top-4 right-4 text-charcoal/50 hover:text-charcoal cursor-pointer z-10 bg-cream/80 rounded-full p-2 border border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            
            <h3 class="text-lg font-heading font-bold text-charcoal mb-4 pb-2 border-b border-gray-100">Add New Category</h3>
            
            <div class="mb-4">
                <label class="block text-xs font-medium text-charcoal/60 mb-1">Category Name</label>
                <input type="text" x-model="newCatName" @keydown.enter.prevent="addCat()" placeholder="e.g. Festivals"
                       class="w-full bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-saffron/50">
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" @click="showCatModal = false" class="px-4 py-2 border border-gray-200 text-charcoal/60 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="button" @click="addCat()" class="px-4 py-2 bg-saffron hover:bg-ochre text-white rounded-xl text-sm font-bold transition-colors">Create</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Quill library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    var quill;
    document.addEventListener('DOMContentLoaded', function() {
        quill = new Quill('#quill-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['clean']
                ]
            }
        });
    });

    function syncQuillContent(event) {
        var contentInput = document.getElementById('article-content-hidden');
        if (quill) {
            contentInput.value = quill.root.innerHTML;
            if (quill.getText().trim() === '') {
                contentInput.value = '';
            }
        }
    }
</script>
@endsection
