@extends('admin.layouts.app')

@section('title', 'Pooja Bookings')

@section('content')
<div x-data="{ modalOpen: false, selectedBooking: null }">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-charcoal">Pooja Bookings / Registrations</h1>
            <p class="text-charcoal/60 text-sm">Manage devotee registrations for all Poojas</p>
        </div>
    </div>

    {{-- Filters --}}
    <form id="pooja-bookings-filter-form" method="GET" action="{{ route('admin.poojas.registrations') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Pooja</label>
            <select name="pooja_id" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
                <option value="">All Poojas</option>
                @foreach($poojas as $p)
                    <option value="{{ $p->id }}" @selected(request('pooja_id') == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Payment Status</label>
            <select name="payment_status" class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>Paid</option>
                <option value="failed" @selected(request('payment_status') === 'failed')>Failed</option>
                <option value="refunded" @selected(request('payment_status') === 'refunded')>Refunded</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-charcoal/60 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, phone, Gotra..."
                   class="bg-cream border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-saffron/50 focus:border-saffron focus:outline-none w-64">
        </div>
        <button type="submit" class="bg-saffron text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-ochre transition-colors">Filter</button>
        <a href="{{ route('admin.poojas.registrations') }}" class="text-sm text-charcoal/50 hover:text-charcoal py-2">Clear</a>
    </form>

    {{-- Table Container --}}
    <div id="pooja-bookings-table-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Devotee / Participant</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Pooja</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Gotra / Star / Rashi</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Preferred Date</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Amount</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Payment Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Registered Date</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($registrations as $reg)
                    <tr class="hover:bg-cream/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-charcoal">{{ $reg->participant_name }}</div>
                            <div class="text-xs text-charcoal/50">{{ $reg->participant_email }}</div>
                            <div class="text-xs text-charcoal/50">{{ $reg->participant_phone }}</div>
                        </td>
                        <td class="px-6 py-4 font-medium text-charcoal/80">
                            {{ $reg->pooja->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-charcoal/70">
                            @if($reg->gotra || $reg->nakshatra || $reg->rashi)
                                <div class="text-xs font-medium">Gotra: <span class="font-normal text-charcoal/50">{{ $reg->gotra ?? '—' }}</span></div>
                                <div class="text-xs font-medium">Star: <span class="font-normal text-charcoal/50">{{ $reg->nakshatra ?? '—' }}</span></div>
                                <div class="text-xs font-medium">Rashi: <span class="font-normal text-charcoal/50">{{ $reg->rashi ?? '—' }}</span></div>
                            @else
                                <span class="text-charcoal/40 text-xs">None provided</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-charcoal/60 text-xs">
                            {{ $reg->pooja_date ? $reg->pooja_date->format('d M Y') : '—' }}
                        </td>
                        <td class="px-6 py-4 font-bold text-charcoal">₹{{ number_format($reg->amount) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $reg->payment_status === 'paid' ? 'bg-green-50 text-green-700' : ($reg->payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700') }}">
                                {{ ucfirst($reg->payment_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-charcoal/60 text-xs">{{ $reg->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <button @click="selectedBooking = {{ json_encode($reg->load('pooja')) }}; modalOpen = true" class="text-saffron hover:text-ochre text-xs font-medium focus:outline-none cursor-pointer">
                                View
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-charcoal/40">No bookings found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $registrations->withQueryString()->links() }}
        </div>
    </div>

    <!-- Booking details modal popup window -->
    <div x-show="modalOpen" x-transition class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-charcoal/50 backdrop-blur-sm" style="display: none;" @click="modalOpen = false">
        <div @click.stop class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-100 transform transition-all p-8 relative">
            <!-- Close Button -->
            <button @click="modalOpen = false" class="absolute top-4 right-4 text-charcoal/50 hover:text-charcoal cursor-pointer bg-cream/80 rounded-full p-2 border border-gray-100 hover:shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-2xl font-heading font-bold text-charcoal mb-6 border-b border-gray-100 pb-2">Booking Details</h3>

            <div class="space-y-6" x-show="selectedBooking">
                <!-- Devotee Info -->
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-charcoal/40 font-bold mb-2">Devotee Information</h4>
                    <div class="bg-cream/40 rounded-2xl p-4 space-y-2 text-sm">
                        <div><span class="font-semibold text-charcoal/70">Name:</span> <span x-text="selectedBooking ? selectedBooking.participant_name : ''"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Email:</span> <span x-text="selectedBooking ? selectedBooking.participant_email : ''"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Phone:</span> <span x-text="selectedBooking ? selectedBooking.participant_phone : ''"></span></div>
                    </div>
                </div>

                <!-- Ritual Info -->
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-charcoal/40 font-bold mb-2">Sankalpa / Ritual Details</h4>
                    <div class="bg-cream/40 rounded-2xl p-4 space-y-2 text-sm">
                        <div><span class="font-semibold text-charcoal/70">Pooja:</span> <span x-text="selectedBooking && selectedBooking.pooja ? selectedBooking.pooja.name : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Preferred Date:</span> <span x-text="selectedBooking && selectedBooking.pooja_date ? new Date(selectedBooking.pooja_date).toLocaleDateString('en-GB', {day: 'numeric', month: 'short', year: 'numeric'}) : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Gotra:</span> <span x-text="selectedBooking ? selectedBooking.gotra || '—' : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Star (Nakshatra):</span> <span x-text="selectedBooking ? selectedBooking.nakshatra || '—' : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Rashi (Moon Sign):</span> <span x-text="selectedBooking ? selectedBooking.rashi || '—' : '—'"></span></div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div>
                    <h4 class="text-xs uppercase tracking-wider text-charcoal/40 font-bold mb-2">Payment Details</h4>
                    <div class="bg-cream/40 rounded-2xl p-4 space-y-2 text-sm">
                        <div><span class="font-semibold text-charcoal/70">Amount Offered:</span> <span class="font-bold text-charcoal">₹<span x-text="selectedBooking ? Number(selectedBooking.amount).toLocaleString('en-IN') : '0'"></span></span></div>
                        <div><span class="font-semibold text-charcoal/70">Payment Status:</span> 
                            <span x-text="selectedBooking ? selectedBooking.payment_status.toUpperCase() : ''" class="px-2 py-0.5 rounded-full text-xs font-bold" 
                                  :class="selectedBooking && selectedBooking.payment_status === 'paid' ? 'bg-green-50 text-green-700' : (selectedBooking && selectedBooking.payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700')"></span>
                        </div>
                        <div><span class="font-semibold text-charcoal/70">Gateway:</span> <span x-text="selectedBooking ? selectedBooking.gateway : ''"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Order ID:</span> <span class="font-mono text-xs text-charcoal/60" x-text="selectedBooking ? selectedBooking.gateway_order_id || '—' : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Payment ID:</span> <span class="font-mono text-xs text-charcoal/60" x-text="selectedBooking ? selectedBooking.gateway_payment_id || '—' : '—'"></span></div>
                        <div><span class="font-semibold text-charcoal/70">Signature:</span> <span class="font-mono text-xs text-charcoal/60 truncate block max-w-xs" x-text="selectedBooking ? selectedBooking.gateway_signature || '—' : '—'"></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.initializeAjaxFilter({
            formSelector: '#pooja-bookings-filter-form',
            containerSelector: '#pooja-bookings-table-container'
        });
    });
</script>
@endsection
