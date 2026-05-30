@extends('admin.layouts.app')

@section('title', 'Gallery')

@section('content')
<div x-data="{ activeMedia: null, mediaType: null }">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-charcoal">Gallery</h1>
            <p class="text-charcoal/60 text-sm">Manage images, videos and YouTube embeds</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="bg-saffron hover:bg-ochre text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
            + Upload Media
        </a>
    </div>

    {{-- Filters Dropdowns --}}
    <div class="flex flex-wrap gap-4 mb-6">
        <div>
            <label class="block text-xs font-bold text-charcoal/40 uppercase tracking-wider mb-1.5">Media Type</label>
            <div class="relative min-w-[200px]">
                <select onchange="window.location.href = this.value" class="w-full appearance-none bg-white border border-gray-200 rounded-xl pl-4 pr-10 py-2.5 text-sm font-semibold text-charcoal/80 hover:border-saffron/30 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-saffron/20 focus:border-saffron transition-all cursor-pointer shadow-sm">
                    <option value="{{ route('admin.gallery.index', request()->except('type')) }}" {{ !request('type') ? 'selected' : '' }}>All Media Types</option>
                    <option value="{{ route('admin.gallery.index', array_merge(request()->query(), ['type' => 'image'])) }}" {{ request('type') === 'image' ? 'selected' : '' }}>Images</option>
                    <option value="{{ route('admin.gallery.index', array_merge(request()->query(), ['type' => 'video'])) }}" {{ request('type') === 'video' ? 'selected' : '' }}>Videos (Local)</option>
                    <option value="{{ route('admin.gallery.index', array_merge(request()->query(), ['type' => 'youtube'])) }}" {{ request('type') === 'youtube' ? 'selected' : '' }}>YouTube Embeds</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-charcoal/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2".5 d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-charcoal/40 uppercase tracking-wider mb-1.5">Album</label>
            <div class="relative min-w-[200px]">
                <select onchange="window.location.href = this.value" class="w-full appearance-none bg-white border border-gray-200 rounded-xl pl-4 pr-10 py-2.5 text-sm font-semibold text-charcoal/80 hover:border-saffron/30 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-saffron/20 focus:border-saffron transition-all cursor-pointer shadow-sm">
                    <option value="{{ route('admin.gallery.index', request()->except('album')) }}" {{ !request('album') ? 'selected' : '' }}>All Albums</option>
                    @foreach($albums as $album)
                        <option value="{{ route('admin.gallery.index', array_merge(request()->query(), ['album' => $album])) }}" {{ request('album') === $album ? 'selected' : '' }}>{{ $album }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-charcoal/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2".5 d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-0 divide-x divide-y divide-gray-100">
            @forelse($items as $item)
            <div class="relative group p-4">
                <div class="aspect-square rounded-xl overflow-hidden bg-cream mb-2 relative select-none cursor-pointer"
                     @click="
                        @if($item->type === 'video')
                            activeMedia = '{{ asset('storage/' . $item->file_path) }}'; mediaType = 'video';
                        @elseif($item->type === 'youtube')
                            activeMedia = 'https://www.youtube.com/embed/{{ $item->youtube_id }}?autoplay=1'; mediaType = 'youtube';
                        @elseif($item->type === 'image')
                            activeMedia = '{{ asset('storage/' . $item->file_path) }}'; mediaType = 'image';
                        @endif
                     ">
                    @if($item->type === 'youtube')
                        <img src="{{ $item->thumbnail_url }}" class="w-full h-full object-cover" alt="{{ $item->title }}">
                        <div class="absolute inset-0 flex items-center justify-center opacity-70 group-hover:opacity-100 transition-opacity bg-black/10">
                            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center shadow-md">
                                <svg class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    @elseif($item->type === 'video')
                        @if($item->file_path)
                            <video src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover"></video>
                        @endif
                        <div class="absolute inset-0 flex items-center justify-center opacity-70 group-hover:opacity-100 transition-opacity bg-black/10">
                            <div class="w-10 h-10 bg-saffron rounded-full flex items-center justify-center shadow-md">
                                <svg class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    @elseif($item->file_path)
                        <img src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover" alt="{{ $item->title }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-charcoal/30">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>
                <p class="text-xs text-charcoal font-medium truncate">{{ $item->title }}</p>
                <p class="text-xs text-charcoal/40">{{ ucfirst($item->type) }}</p>
                <div class="absolute top-2 right-2 hidden group-hover:flex gap-1">
                    <a href="{{ route('admin.gallery.edit', $item) }}" class="w-6 h-6 bg-white border border-gray-200 rounded-full flex items-center justify-center text-charcoal hover:text-saffron shadow-sm cursor-pointer" title="Edit Details">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="{{ route('admin.gallery.toggle', $item) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-6 h-6 rounded-full {{ $item->is_visible ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-300 hover:bg-gray-400' }} flex items-center justify-center shadow-sm cursor-pointer" title="{{ $item->is_visible ? 'Hide' : 'Show' }}">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </form>
                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-6 h-6 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center shadow-sm cursor-pointer">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-5 py-16 text-center text-charcoal/40">
                No media uploaded yet. <a href="{{ route('admin.gallery.create') }}" class="text-saffron">Upload your first item</a>.
            </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $items->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Media Player Modal Overlay -->
    <div x-show="activeMedia" x-transition class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-charcoal/80 backdrop-blur-sm" style="display: none;" @click="activeMedia = null; mediaType = null">
        <div class="bg-black rounded-3xl overflow-hidden shadow-2xl relative"
             :class="mediaType === 'image' ? 'max-w-md w-full' : 'max-w-xl w-full aspect-video'"
             @click.stop>
            <!-- Close Button -->
            <button @click="activeMedia = null; mediaType = null" class="absolute top-4 right-4 text-white/70 hover:text-white cursor-pointer z-10 bg-black/40 rounded-full p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Media Content Frame -->
            <div class="w-full h-full flex items-center justify-center">
                <template x-if="mediaType === 'video'">
                    <video :src="activeMedia" controls autoplay class="w-full h-full object-contain"></video>
                </template>
                <template x-if="mediaType === 'youtube'">
                    <iframe :src="activeMedia" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </template>
                <template x-if="mediaType === 'image'">
                    <img :src="activeMedia" class="w-full h-auto max-h-[80vh] object-contain rounded-3xl" />
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
