@extends('admin.layouts.app')

@section('title', 'Edit Media Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.gallery.index') }}" class="text-charcoal/50 hover:text-charcoal transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-heading font-bold text-charcoal">Edit Media Details</h1>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.gallery.update', $item) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Media Thumbnail / Preview Banner --}}
            <div class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-gray-100 border border-gray-200">
                    @if($item->type === 'youtube')
                        <img src="{{ $item->thumbnail_url }}" class="w-full h-full object-cover">
                    @elseif($item->type === 'video' && $item->file_path)
                        <video src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover" muted></video>
                    @elseif($item->file_path)
                        <img src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div>
                    <span class="text-xs font-bold uppercase px-2.5 py-1 bg-charcoal/10 rounded-full text-charcoal">{{ ucfirst($item->type) }}</span>
                    <p class="text-xs text-charcoal/50 mt-1.5">Uploaded: {{ $item->created_at->format('d M Y') }}</p>
                </div>
            </div>

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" required
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- YouTube URL input (If applicable) --}}
            @if($item->type === 'youtube')
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">YouTube URL *</label>
                <input type="url" name="youtube_url" value="{{ old('youtube_url', $item->youtube_url) }}" required
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                @error('youtube_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endif

            {{-- Album Dropdown Select / Input Combination --}}
            <div x-data="{ isNewAlbum: {{ old('album_select', $item->album) === 'new' ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Album</label>
                <select name="album_select" @change="isNewAlbum = ($event.target.value === 'new')"
                        class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                    <option value="">No Album</option>
                    @foreach($albums as $album)
                        <option value="{{ $album }}" {{ old('album_select', $item->album) === $album ? 'selected' : '' }}>{{ $album }}</option>
                    @endforeach
                    <option value="new" {{ old('album_select', $item->album) === 'new' ? 'selected' : '' }}>+ Create New Album</option>
                </select>
                <input type="text" name="new_album" x-show="isNewAlbum" placeholder="Enter new album name"
                       value="{{ old('new_album') }}"
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron mt-2" />
                @error('album_select') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('new_album') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">{{ old('description', $item->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-saffron hover:bg-ochre text-white py-3 rounded-xl font-bold transition-colors shadow-md cursor-pointer">
                    Save Changes
                </button>
                <a href="{{ route('admin.gallery.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-charcoal font-bold rounded-xl transition-colors text-center cursor-pointer">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
