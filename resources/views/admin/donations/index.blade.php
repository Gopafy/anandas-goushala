@extends('admin.layouts.app')

@section('title', 'Donations')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-heading font-bold text-charcoal">Donations</h1>
        <p class="text-charcoal/60 text-sm">Manage all received donations</p>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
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

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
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
                            <a href="{{ route('admin.donations.show', $donation) }}" class="text-saffron hover:text-ochre text-xs font-medium">View</a>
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
@endsection
