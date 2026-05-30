@extends('admin.layouts.app')

@section('title', 'Upload Media')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.gallery.index') }}" class="text-charcoal/50 hover:text-charcoal">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Upload Media</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{ tab: 'image' }">
    {{-- Tab Switcher --}}
    <div class="md:col-span-3 flex gap-2">
        <button @click="tab = 'image'" :class="tab === 'image' ? 'bg-saffron text-white' : 'bg-white text-charcoal border border-gray-200'" class="px-5 py-2 rounded-xl text-sm font-medium transition-colors">📷 Image</button>
        <button @click="tab = 'video'" :class="tab === 'video' ? 'bg-saffron text-white' : 'bg-white text-charcoal border border-gray-200'" class="px-5 py-2 rounded-xl text-sm font-medium transition-colors">🎬 Video</button>
        <button @click="tab = 'youtube'" :class="tab === 'youtube' ? 'bg-saffron text-white' : 'bg-white text-charcoal border border-gray-200'" class="px-5 py-2 rounded-xl text-sm font-medium transition-colors">▶ YouTube</button>
    </div>

    {{-- Image Upload --}}
    <div class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" x-show="tab === 'image'">
        <h2 class="font-bold text-charcoal mb-4">Upload Image</h2>
        <form action="{{ route('admin.gallery.store-image') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                <input type="text" name="title" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
            </div>
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div x-data="{ isNewAlbum: false }">
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Album</label>
                    <select name="album_select" @change="isNewAlbum = ($event.target.value === 'new')"
                            class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                        <option value="">No Album</option>
                        @foreach($albums as $album)
                            <option value="{{ $album }}">{{ $album }}</option>
                        @endforeach
                        <option value="new">+ Create New Album</option>
                    </select>
                    <input type="text" name="new_album" x-show="isNewAlbum" placeholder="Enter new album name"
                           class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron mt-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-charcoal/70 mb-1">Category</label>
                    <input type="text" name="category" class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Image File * <span class="text-charcoal/40 font-normal">(max 5MB)</span></label>
                <input type="file" name="image" accept="image/*" required class="w-full bg-cream border border-dashed border-gray-300 rounded-xl px-4 py-4 text-sm text-charcoal/60">
            </div>
            <button type="submit" class="bg-saffron hover:bg-ochre text-white px-6 py-3 rounded-xl font-bold transition-colors">Upload Image</button>
        </form>
    </div>

    {{-- Video Upload --}}
    <div class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" x-show="tab === 'video'" x-cloak>
        <h2 class="font-bold text-charcoal mb-4">Upload Video</h2>
        <form action="{{ route('admin.gallery.store-video') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                <input type="text" name="title" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
            </div>
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Video File * <span class="text-charcoal/40 font-normal">(max 50MB — MP4, MOV, AVI)</span></label>
                <input type="file" name="video" accept="video/*" required class="w-full bg-cream border border-dashed border-gray-300 rounded-xl px-4 py-4 text-sm text-charcoal/60">
            </div>
            <div x-data="{ isNewAlbum: false }">
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Album</label>
                <select name="album_select" @change="isNewAlbum = ($event.target.value === 'new')"
                        class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                    <option value="">No Album</option>
                    @foreach($albums as $album)
                        <option value="{{ $album }}">{{ $album }}</option>
                    @endforeach
                    <option value="new">+ Create New Album</option>
                </select>
                <input type="text" name="new_album" x-show="isNewAlbum" placeholder="Enter new album name"
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron mt-2" />
            </div>
            <button type="submit" class="bg-saffron hover:bg-ochre text-white px-6 py-3 rounded-xl font-bold transition-colors">Upload Video</button>
        </form>
    </div>

    {{-- YouTube --}}
    <div class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6" x-show="tab === 'youtube'" x-cloak>
        <h2 class="font-bold text-charcoal mb-4">Add YouTube Video</h2>
        <form action="{{ route('admin.gallery.store-youtube') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Title *</label>
                <input type="text" name="title" required class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
            </div>
            <div>
                <label class="block text-sm font-medium text-charcoal/70 mb-1">YouTube URL *</label>
                <input type="url" name="youtube_url" placeholder="https://youtube.com/watch?v=..." required
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
            </div>
            <div x-data="{ isNewAlbum: false }">
                <label class="block text-sm font-medium text-charcoal/70 mb-1">Album</label>
                <select name="album_select" @change="isNewAlbum = ($event.target.value === 'new')"
                        class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                    <option value="">No Album</option>
                    @foreach($albums as $album)
                        <option value="{{ $album }}">{{ $album }}</option>
                    @endforeach
                    <option value="new">+ Create New Album</option>
                </select>
                <input type="text" name="new_album" x-show="isNewAlbum" placeholder="Enter new album name"
                       class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron mt-2" />
            </div>
            <button type="submit" class="bg-saffron hover:bg-ochre text-white px-6 py-3 rounded-xl font-bold transition-colors">Add YouTube Video</button>
        </form>
    </div>
</div>
@endsection
