@extends('admin.layouts.app')

@section('title', 'Poojas')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-heading font-bold text-charcoal">Poojas</h1>
        <p class="text-charcoal/60 text-sm">Manage sacred poojas and seva offerings</p>
    </div>
    @if(session('admin_user.role') === 'super_admin')
    <a href="{{ route('admin.poojas.create') }}" class="bg-saffron hover:bg-ochre text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
        + New Pooja
    </a>
    @endif
</div>

{{-- Filters --}}
<form id="poojas-filter-form" method="GET" action="{{ route('admin.poojas.index') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-xs font-medium text-charcoal/60 mb-1">Status</label>
        <select name="status" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
            <option value="">All</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-charcoal/60 mb-1">Search</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search poojas..."
               class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none w-64">
    </div>
    <button type="submit" class="bg-saffron text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-ochre transition-colors">Filter</button>
    <a href="{{ route('admin.poojas.index') }}" class="text-sm text-charcoal/50 hover:text-charcoal py-2">Clear</a>
</form>

{{-- Table Container --}}
<div id="poojas-table-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-cream border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Image</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Name</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Price</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Status</th>
                    @if(session('admin_user.role') === 'super_admin')
                    <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($poojas as $pooja)
                <tr class="hover:bg-cream/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="w-12 h-12 rounded-lg overflow-hidden bg-cream border border-gray-100">
                            @if($pooja->image_path)
                                <img src="{{ asset('storage/' . $pooja->image_path) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('assets/images/pooja_default.png') }}" alt="" class="w-full h-full object-cover">
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-charcoal">{{ $pooja->name }}</div>
                        <div class="text-xs text-charcoal/40 line-clamp-1 max-w-sm">{{ $pooja->description }}</div>
                    </td>
                    <td class="px-6 py-4 text-charcoal/70 font-semibold">₹{{ number_format($pooja->price) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $pooja->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ ucfirst($pooja->status) }}
                        </span>
                    </td>
                    @if(session('admin_user.role') === 'super_admin')
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.poojas.edit', $pooja) }}" class="text-saffron hover:text-ochre text-xs font-medium">Edit</a>
                            <form action="{{ route('admin.poojas.destroy', $pooja) }}" method="POST" data-confirm="Are you sure you want to delete this Pooja?">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-medium">Delete</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ session('admin_user.role') === 'super_admin' ? 5 : 4 }}" class="px-6 py-12 text-center text-charcoal/40">No Poojas found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $poojas->withQueryString()->links() }}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.initializeAjaxFilter({
            formSelector: '#poojas-filter-form',
            containerSelector: '#poojas-table-container'
        });
    });
</script>
@endsection
