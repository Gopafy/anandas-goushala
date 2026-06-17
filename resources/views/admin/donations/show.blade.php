@extends('admin.layouts.app')

@section('title', 'Donation Details')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('admin.donations.index') }}" class="text-charcoal/50 hover:text-charcoal transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Donation Details</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Donor Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-heading font-bold text-charcoal mb-4">Donor Information</h2>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="text-charcoal/50 mb-1">Name</dt><dd class="font-medium text-charcoal">{{ $donation->donor_name }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">Email</dt><dd class="font-medium text-charcoal">{{ $donation->donor_email }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">Phone</dt><dd class="font-medium text-charcoal">{{ $donation->donor_phone }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">PAN</dt><dd class="font-medium text-charcoal">{{ $donation->donor_pan ?? '—' }}</dd></div>
            </dl>
        </div>

        {{-- Payment Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-heading font-bold text-charcoal mb-4">Payment Information</h2>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="text-charcoal/50 mb-1">Amount</dt><dd class="text-2xl font-bold text-charcoal">₹{{ number_format($donation->amount) }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">Gateway</dt><dd class="font-medium text-charcoal">{{ ucfirst($donation->gateway ?? 'N/A') }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">Order ID</dt><dd class="font-mono text-xs text-charcoal">{{ $donation->gateway_order_id ?? '—' }}</dd></div>
                <div><dt class="text-charcoal/50 mb-1">Payment ID</dt><dd class="font-mono text-xs text-charcoal">{{ $donation->gateway_payment_id ?? '—' }}</dd></div>
            </dl>
        </div>

        @if($donation->payment_screenshot)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-heading font-bold text-charcoal mb-4">Payment Proof / Screenshot</h2>
            <div class="bg-cream/40 rounded-2xl p-4 text-center">
                <a href="{{ asset('storage/' . $donation->payment_screenshot) }}" target="_blank" class="inline-block relative group">
                    <img src="{{ asset('storage/' . $donation->payment_screenshot) }}" class="max-h-[400px] mx-auto rounded-lg shadow-sm border border-gray-100 transition-all hover:opacity-90" />
                    <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-white font-semibold text-xs opacity-0 group-hover:opacity-100 transition-opacity rounded-lg">View Full Screen</span>
                </a>
            </div>
        </div>
        @endif
    </div>

    {{-- Actions Sidebar --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-heading font-bold text-charcoal mb-4">Status</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-charcoal/60">Payment</span>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $donation->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($donation->payment_status) }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-charcoal/60">Approval</span>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $donation->approval_status === 'approved' ? 'bg-green-100 text-green-700' : ($donation->approval_status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700') }}">
                        {{ ucfirst($donation->approval_status) }}
                    </span>
                </div>
                @if($donation->receipt_number)
                <div class="flex justify-between items-center">
                    <span class="text-charcoal/60">Receipt #</span>
                    <span class="font-mono text-xs font-bold text-saffron">{{ $donation->receipt_number }}</span>
                </div>
                @endif
            </div>

            @if($donation->payment_status === 'paid' && $donation->approval_status === 'pending')
            <div class="mt-6 space-y-2">
                <form action="{{ route('admin.donations.approve', $donation) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl text-sm font-bold transition-colors">✓ Approve & Generate Receipt</button>
                </form>
                <form action="{{ route('admin.donations.reject', $donation) }}" method="POST" x-data="{}">
                    @csrf
                    <input type="text" name="reason" placeholder="Rejection reason (optional)" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs mb-2 focus:outline-none focus:ring-2 focus:ring-red-200">
                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 py-2 rounded-xl text-sm font-medium transition-colors">✕ Reject</button>
                </form>
            </div>
            @endif

            @if($donation->receipt_path)
            <div class="mt-4">
                <a href="{{ route('admin.donations.receipt', $donation) }}" class="w-full flex items-center justify-center gap-2 bg-cream hover:bg-saffron/10 border border-saffron/20 text-saffron py-2 rounded-xl text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download Receipt PDF
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
