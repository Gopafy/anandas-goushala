@extends('admin.layouts.app')

@section('title', 'Articles')

@section('content')
<div x-data="{ 
    showCategoryModal: false, 
    categories: [],
    newCategoryName: '',
    loadingCategories: false,
    
    loadCategories() {
        this.loadingCategories = true;
        fetch('{{ route('admin.categories.index') }}')
            .then(r => r.json())
            .then(data => {
                this.categories = data;
                this.loadingCategories = false;
            });
    },
    
    addCategory() {
        if (!this.newCategoryName.trim()) return;
        fetch('{{ route('admin.categories.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ name: this.newCategoryName })
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                this.newCategoryName = '';
                this.loadCategories();
                // Add to filter dropdown if it exists on page
                const select = document.querySelector('select[name=\'category\']');
                if (select) {
                    const opt = document.createElement('option');
                    opt.value = res.category.name;
                    opt.textContent = res.category.name;
                    select.appendChild(opt);
                }
            } else {
                alert(res.message || 'Error creating category');
            }
        });
    },
    
    deleteCategory(id) {
        window.showCustomConfirm({
            title: 'Confirm Deletion',
            message: 'Are you sure you want to delete this category?',
            confirmText: 'Delete',
            isDelete: true,
            onConfirm: () => {
                fetch(`{{ url('admin/categories') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        this.loadCategories();
                        // Optionally reload to update filter dropdown
                        const select = document.querySelector('select[name=\'category\']');
                        if (select) {
                            window.location.reload();
                        }
                    } else {
                        alert(res.message || 'Error deleting category');
                    }
                });
            }
        });
    },
}" x-init="loadCategories()">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-charcoal">Articles</h1>
            <p class="text-charcoal/60 text-sm">Manage Seva updates and blog content</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="showCategoryModal = true" class="bg-white border border-gray-200 text-charcoal hover:border-saffron hover:text-saffron px-4 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm cursor-pointer">
                📁 Manage Categories
            </button>
            <a href="{{ route('admin.articles.create') }}" class="bg-saffron hover:bg-ochre text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
                + New Article
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <form id="articles-filter-form" method="GET" action="{{ route('admin.articles.index') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Status</label>
            <select name="status" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
                <option value="">All Statuses</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Category</label>
            <select name="category" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none min-w-[150px]">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->name }}" @selected(request('category') === $cat->name)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..."
                   class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none w-64">
        </div>
        <button type="submit" class="bg-saffron text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-ochre transition-colors">Filter</button>
        <a href="{{ route('admin.articles.index') }}" class="text-sm text-charcoal/50 hover:text-charcoal py-2">Clear</a>
    </form>

    {{-- Table Container --}}
    <div id="articles-table-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide w-20">Image</th>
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
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-cream border border-gray-100">
                                @if($article->featured_image)
                                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <img src="https://images.unsplash.com/photo-1570051008600-b34bc4d05900?auto=format&fit=crop&q=80&w=150" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-charcoal">{{ Str::limit($article->title, 60) }}</div>
                            <div class="text-xs text-charcoal/40 font-mono">/articles/{{ $article->slug }}</div>
                        </td>
                        <td class="px-6 py-4 text-charcoal/70">
                            <span class="px-2 py-1 bg-cream rounded-full text-xs font-medium text-charcoal/80 border border-gray-100">
                                {{ $article->category }}
                            </span>
                        </td>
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
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" data-confirm="Are you sure you want to delete this article?">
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
                    <tr><td colspan="6" class="px-6 py-12 text-center text-charcoal/40">No articles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $articles->withQueryString()->links() }}
        </div>
    </div>

    <!-- Category Management Modal -->
    <div x-show="showCategoryModal" class="fixed inset-0 z-50 overflow-y-auto bg-charcoal/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" @click="showCategoryModal = false">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative" @click.stop>
            <button @click="showCategoryModal = false" class="absolute top-4 right-4 text-charcoal/50 hover:text-charcoal cursor-pointer z-10 bg-cream/80 rounded-full p-2 border border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            
            <h3 class="text-lg font-heading font-bold text-charcoal mb-4 pb-2 border-b border-gray-100">Manage Article Categories</h3>
            
            <!-- Create Category Form -->
            <div class="mb-4">
                <label class="block text-xs font-medium text-charcoal/60 mb-1">New Category Name</label>
                <div class="flex gap-2">
                    <input type="text" x-model="newCategoryName" @keydown.enter.prevent="addCategory()" placeholder="e.g. Health & Safety"
                           class="flex-grow bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-saffron/50">
                    <button @click="addCategory()" class="bg-saffron hover:bg-ochre text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors">
                        Add
                    </button>
                </div>
            </div>

            <!-- Categories List -->
            <div class="max-h-[300px] overflow-y-auto space-y-2 pr-1">
                <p class="text-xs font-semibold text-charcoal/40 uppercase tracking-wider mb-2">Current Categories</p>
                <template x-if="loadingCategories">
                    <div class="text-center py-4 text-charcoal/40 text-xs">Loading categories...</div>
                </template>
                <template x-for="cat in categories" :key="cat.id">
                    <div class="flex items-center justify-between bg-cream rounded-xl p-3 border border-gray-100 shadow-sm">
                        <span class="font-medium text-charcoal text-sm" x-text="cat.name"></span>
                        <button @click="deleteCategory(cat.id)" class="text-red-400 hover:text-red-600 text-xs font-bold transition-colors">
                            ✕ Delete
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.initializeAjaxFilter({
            formSelector: '#articles-filter-form',
            containerSelector: '#articles-table-container'
        });
    });
</script>
@endsection
