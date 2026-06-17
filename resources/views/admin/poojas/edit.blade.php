@extends('admin.layouts.app')

@section('title', 'Edit Pooja')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.poojas.index') }}" class="text-charcoal/50 hover:text-charcoal">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Edit Pooja</h1>
</div>

<form action="{{ route('admin.poojas.update', $pooja) }}" method="POST" enctype="multipart/form-data" data-confirm="Are you sure you want to save the changes to this Pooja?">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Pooja Name *</label>
                        <input type="text" name="name" value="{{ old('name', $pooja->name) }}" required
                               class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Description <span class="text-charcoal/40 font-normal">(optional, max 300 characters)</span></label>
                        <textarea name="description" rows="10" maxlength="300"
                                  class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">{{ old('description', $pooja->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            {{-- Image card (moved above submit card) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-heading font-bold text-charcoal mb-4">Pooja Image</h2>
                @if($pooja->image_path)
                    <div class="mb-4 rounded-xl overflow-hidden aspect-[4/3] bg-cream border border-gray-100">
                        <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full bg-cream border border-dashed border-gray-300 rounded-xl px-4 py-4 text-sm text-charcoal/60 focus:outline-none">
                <p class="text-xs text-charcoal/40 mt-2">Max 5MB — JPG, PNG, WebP (Leave blank to keep current image)</p>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Save card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-heading font-bold text-charcoal mb-4">Publish Details</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Price (INR) *</label>
                        <input type="number" name="price" value="{{ old('price', (int)$pooja->price) }}" required min="0" step="1"
                               class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                        @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-charcoal/70 mb-1">Status</label>
                        <select name="status" class="w-full bg-cream border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron">
                            <option value="active" @selected(old('status', $pooja->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $pooja->status) === 'inactive')>Inactive</option>
                        </select>
                        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white py-3 rounded-xl font-bold transition-colors shadow-md">
                        Update Pooja
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
