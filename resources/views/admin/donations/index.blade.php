@extends('admin.layouts.app')

@section('title', 'Donations')

@section('content')
<div x-data="{ 
    showModal: false, 
    modalHtml: '',
    loadDonation(url) {
        this.showModal = true;
        this.modalHtml = '<div class=\'p-12 text-center\'><div class=\'w-10 h-10 border-4 border-saffron border-t-transparent rounded-full animate-spin mx-auto mb-3\'></div><p class=\'text-charcoal/50 text-xs font-semibold\'>Loading Details...</p></div>';
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const grid = doc.querySelector('main > div.grid');
                if (grid) {
                    this.modalHtml = grid.outerHTML;
                } else {
                    this.modalHtml = doc.querySelector('main').innerHTML;
                }
            })
            .catch(err => {
                this.modalHtml = '<div class=\'p-6 text-red-500 text-center\'>Failed to load donation details.</div>';
            });
    }
}">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-charcoal">Donations</h1>
            <p class="text-charcoal/60 text-sm">Manage all received donations</p>
        </div>
    </div>

    {{-- Filters --}}
    <form id="donations-filter-form" method="GET" action="{{ route('admin.donations.index') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Approval Status</label>
            <select name="approval_status" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
                <option value="">All</option>
                <option value="pending" @selected(request('approval_status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('approval_status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('approval_status') === 'rejected')>Rejected</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, transaction ID..."
                   class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none w-64">
        </div>
        <button type="submit" class="bg-saffron text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-ochre transition-colors">Filter</button>
        <a href="{{ route('admin.donations.index') }}" class="text-sm text-charcoal/50 hover:text-charcoal py-2">Clear</a>
    </form>

    {{-- Table Container --}}
    <div id="donations-table-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Donor</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Amount</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Payment</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Approval</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Date</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($donations as $donation)
                    <tr class="hover:bg-cream/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-charcoal">{{ $donation->donor_name }}</div>
                            <div class="text-xs text-charcoal/50">{{ $donation->donor_email }}</div>
                        </td>
                        <td class="px-6 py-4 font-bold text-charcoal">₹{{ number_format($donation->amount) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $donation->payment_status === 'paid' ? 'bg-green-50 text-green-700' : ($donation->payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700') }}">
                                {{ ucfirst($donation->payment_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $donation->approval_status === 'approved' ? 'bg-green-50 text-green-700' : ($donation->approval_status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-orange-50 text-orange-700') }}">
                                {{ ucfirst($donation->approval_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-charcoal/60 text-xs">{{ $donation->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="#" @click.prevent="loadDonation('{{ route('admin.donations.show', $donation) }}')" class="text-saffron hover:text-ochre text-xs font-medium">View</a>
                                @if($donation->payment_status === 'paid' && $donation->approval_status === 'pending')
                                    <form action="{{ route('admin.donations.approve', $donation) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-medium">Approve</button>
                                    </form>
                                @endif
                                @if($donation->receipt_path)
                                    <a href="{{ route('admin.donations.receipt', $donation) }}" class="text-charcoal/50 hover:text-charcoal text-xs font-medium">Receipt</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-charcoal/40">No donations found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $donations->withQueryString()->links() }}
        </div>
    </div>

    <!-- Details Modal Overlay -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-charcoal/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" @click="showModal = false">
        <div class="bg-cream rounded-3xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl relative" @click.stop data-lenis-prevent>
            <button @click="showModal = false" class="absolute top-4 right-4 text-charcoal/50 hover:text-charcoal cursor-pointer z-10 bg-white/80 rounded-full p-2 border border-gray-100 hover:shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            
            <h3 class="text-xl font-heading font-bold text-charcoal mb-4 border-b border-gray-100 pb-2">Donation Details</h3>
            
            <div x-html="modalHtml"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.initializeAjaxFilter({
            formSelector: '#donations-filter-form',
            containerSelector: '#donations-table-container'
        });
    });
</script>
@endsection
