@extends('admin.layouts.app')

@section('title', 'Contact Enquiries')

@section('content')
<div x-data="{ 
    showModal: false, 
    modalHtml: '',
    loadEnquiry(url) {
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
                this.modalHtml = '<div class=\'p-6 text-red-500 text-center\'>Failed to load enquiry details.</div>';
            });
    }
}">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-charcoal">Contact Enquiries</h1>
            <p class="text-charcoal/60 text-sm">Messages from visitors and donors</p>
        </div>
    </div>

    <div id="enquiries-table-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">From</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Subject</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Date</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-charcoal/60 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($enquiries as $enquiry)
                    <tr class="hover:bg-cream/50 transition-colors {{ !$enquiry->is_responded ? 'font-semibold' : '' }}">
                        <td class="px-6 py-4">
                            <div class="text-charcoal">{{ $enquiry->name }}</div>
                            <div class="text-xs text-charcoal/50">{{ $enquiry->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-charcoal/80">{{ Str::limit($enquiry->subject, 50) }}</td>
                        <td class="px-6 py-4 text-charcoal/50 text-xs">{{ $enquiry->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-6 py-4">
                            @if($enquiry->is_responded)
                                <span class="text-xs px-2 py-1 bg-green-50 text-green-700 rounded-full">Responded</span>
                            @else
                                <span class="text-xs px-2 py-1 bg-orange-50 text-orange-700 rounded-full">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="#" @click.prevent="loadEnquiry('{{ route('admin.contact.show', $enquiry) }}')" class="text-saffron hover:text-ochre text-xs font-medium">View</a>
                                @if(!$enquiry->is_responded)
                                <form action="{{ route('admin.contact.respond', $enquiry) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-medium">Mark Responded</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-charcoal/40">No enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $enquiries->links() }}
        </div>
    </div>

    <!-- Enquiry Details Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-charcoal/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" @click="showModal = false">
        <div class="bg-cream rounded-3xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl relative" @click.stop>
            <button @click="showModal = false" class="absolute top-4 right-4 text-charcoal/50 hover:text-charcoal cursor-pointer z-10 bg-white/80 rounded-full p-2 border border-gray-100 hover:shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            
            <h3 class="text-xl font-heading font-bold text-charcoal mb-4 border-b border-gray-100 pb-2">Enquiry Details</h3>
            
            <div x-html="modalHtml"></div>
        </div>
    </div>
</div>
@endsection
