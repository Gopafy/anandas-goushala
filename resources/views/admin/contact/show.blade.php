@extends('admin.layouts.app')

@section('title', 'Enquiry Details')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.contact.index') }}" class="text-charcoal/50 hover:text-charcoal">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-heading font-bold text-charcoal">Enquiry Details</h1>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <dl class="space-y-4 text-sm">
            <div class="grid grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <dt class="text-charcoal/50">Name</dt>
                <dd class="col-span-2 font-medium text-charcoal">{{ $contactEnquiry->name }}</dd>
            </div>
            <div class="grid grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <dt class="text-charcoal/50">Email</dt>
                <dd class="col-span-2 text-charcoal">{{ $contactEnquiry->email }}</dd>
            </div>
            <div class="grid grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <dt class="text-charcoal/50">Phone</dt>
                <dd class="col-span-2 text-charcoal">{{ $contactEnquiry->phone ?? '—' }}</dd>
            </div>
            <div class="grid grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <dt class="text-charcoal/50">Subject</dt>
                <dd class="col-span-2 font-medium text-charcoal">{{ $contactEnquiry->subject }}</dd>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <dt class="text-charcoal/50">Message</dt>
                <dd class="col-span-2 text-charcoal leading-relaxed">{{ $contactEnquiry->message }}</dd>
            </div>
        </dl>
    </div>
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-charcoal mb-4">Actions</h2>
            @if(!$contactEnquiry->is_responded)
            <form action="{{ route('admin.contact.respond', $contactEnquiry) }}" method="POST" class="space-y-3">
                @csrf
                <textarea name="admin_notes" rows="3" placeholder="Add admin notes (optional)..."
                          class="w-full bg-cream border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron resize-none"></textarea>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-xl text-sm font-bold transition-colors">✓ Mark as Responded</button>
            </form>
            @else
                <p class="text-sm text-green-600 font-medium">✓ Responded on {{ $contactEnquiry->responded_at->format('d M Y') }}</p>
                @if($contactEnquiry->admin_notes)
                    <div class="mt-3 bg-cream rounded-xl p-3 text-sm text-charcoal/70">{{ $contactEnquiry->admin_notes }}</div>
                @endif
            @endif
        </div>
        <form action="{{ route('admin.contact.destroy', $contactEnquiry) }}" method="POST" data-confirm="Are you sure you want to delete this enquiry?">
            @csrf @method('DELETE')
            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 py-2.5 rounded-xl text-sm font-medium transition-colors">Delete Enquiry</button>
        </form>
    </div>
</div>
@endsection
