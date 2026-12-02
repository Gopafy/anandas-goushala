@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-heading font-bold text-charcoal">Dashboard</h1>
    <p class="text-charcoal/60 text-sm">Welcome back, {{ auth()->user()->name }}</p>
</div>

{{-- Stats Grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- Donations Summary --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-saffron/10 rounded-xl flex items-center justify-center text-saffron">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if($stats['pending_donations'] > 0)
                    <span class="text-xs text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full font-medium">{{ $stats['pending_donations'] }} Pending Approval</span>
                @else
                    <span class="text-xs text-green-600 bg-green-50 px-2.5 py-1 rounded-full font-medium">All Approved</span>
                @endif
            </div>
            <div class="text-2xl font-heading font-bold text-charcoal mb-0.5">₹{{ number_format($stats['total_donation_amount']) }}</div>
            <div class="text-sm font-medium text-charcoal/80">Total Donations Raised</div>
        </div>
        <div class="text-xs text-charcoal/45 mt-4 pt-3 border-t border-gray-50 flex justify-between">
            <span>Donations Count:</span>
            <span class="font-bold">{{ $stats['total_donations'] }} entries</span>
        </div>
    </div>

    {{-- Pooja Bookings Summary --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-leaf/10 rounded-xl flex items-center justify-center text-leaf">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <span class="text-xs text-leaf bg-leaf/15 px-2.5 py-1 rounded-full font-medium">{{ $stats['active_poojas'] }} Active Poojas</span>
            </div>
            <div class="text-2xl font-heading font-bold text-charcoal mb-0.5">₹{{ number_format($stats['total_pooja_collections']) }}</div>
            <div class="text-sm font-medium text-charcoal/80">Pooja Collections</div>
        </div>
        <div class="text-xs text-charcoal/45 mt-4 pt-3 border-t border-gray-50 flex justify-between">
            <span>Bookings Count:</span>
            <span class="font-bold">{{ $stats['total_pooja_bookings'] }} orders</span>
        </div>
    </div>

    {{-- Articles & Content Hub --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-ochre/10 rounded-xl flex items-center justify-center text-ochre">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-xs text-ochre bg-ochre/10 px-2.5 py-1 rounded-full font-medium">{{ $stats['published_articles'] }} Published</span>
            </div>
            <div class="text-2xl font-heading font-bold text-charcoal mb-0.5">{{ $stats['total_articles'] }}</div>
            <div class="text-sm font-medium text-charcoal/80">Total Blog Articles</div>
        </div>
        <div class="text-xs text-charcoal/45 mt-4 pt-3 border-t border-gray-50 flex justify-between">
            <span>Status:</span>
            <span class="font-bold">{{ $stats['total_articles'] - $stats['published_articles'] }} drafts</span>
        </div>
    </div>

    {{-- Enquiries & Media Summary --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-charcoal/10 rounded-xl flex items-center justify-center text-charcoal">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                @if($stats['unread_enquiries'] > 0)
                    <span class="text-xs text-red-600 bg-red-50 px-2.5 py-1 rounded-full font-medium animate-pulse">{{ $stats['unread_enquiries'] }} New Enquiries</span>
                @else
                    <span class="text-xs text-gray-500 bg-gray-50 px-2.5 py-1 rounded-full font-medium">All Handled</span>
                @endif
            </div>
            <div class="text-2xl font-heading font-bold text-charcoal mb-0.5">{{ $stats['unread_enquiries'] }}</div>
            <div class="text-sm font-medium text-charcoal/80">Pending Enquiries</div>
        </div>
        <div class="text-xs text-charcoal/45 mt-4 pt-3 border-t border-gray-50 flex justify-between">
            <span>Media Library:</span>
            <span class="font-bold">{{ $stats['gallery_items'] }} items</span>
        </div>
    </div>
</div>

{{-- Analytics Section --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:col-span-2 flex flex-col justify-between min-w-0 overflow-hidden">
        <div>
            <h2 class="font-heading font-bold text-charcoal text-lg mb-1">Financial Performance Overview</h2>
            <p class="text-xs text-charcoal/50 mb-4">Monthly collections comparison between Donations and Pooja bookings</p>
        </div>
        <div id="financial-chart" class="w-full"></div>
    </div>
    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 col-span-1 flex flex-col justify-between min-w-0 overflow-hidden">
        <div>
            <h2 class="font-heading font-bold text-charcoal text-lg mb-1">Gallery Assets Breakdown</h2>
            <p class="text-xs text-charcoal/50 mb-4">Distribution of uploaded media formats in Goushala library</p>
        </div>
        <div id="media-chart" class="my-auto py-4 flex items-center justify-center w-full"></div>
    </div>
</div>

{{-- Recent Tables --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Donations --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h2 class="font-heading font-bold text-charcoal">Recent Donations</h2>
                <a href="{{ route('admin.donations.index') }}" class="text-sm text-saffron hover:text-ochre font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentDonations as $donation)
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <div class="font-medium text-charcoal text-sm">{{ $donation->donor_name }}</div>
                        <div class="text-xs text-charcoal/50">{{ $donation->created_at->format('d M Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-charcoal">₹{{ number_format($donation->amount) }}</div>
                        <span class="text-xs px-2.5 py-0.5 rounded-full {{ $donation->approval_status === 'approved' ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }}">
                            {{ ucfirst($donation->approval_status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-charcoal/40 text-sm">No donations yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Articles --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h2 class="font-heading font-bold text-charcoal">Recent Articles</h2>
                <a href="{{ route('admin.articles.index') }}" class="text-sm text-saffron hover:text-ochre font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentArticles as $article)
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-charcoal text-sm truncate">{{ $article->title }}</div>
                        <div class="text-xs text-charcoal/50">{{ $article->category }}</div>
                    </div>
                    <span class="ml-4 text-xs px-2.5 py-0.5 rounded-full {{ $article->status === 'published' ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                        {{ ucfirst($article->status) }}
                    </span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-charcoal/40 text-sm">No articles yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ApexCharts Script CDN --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Financial Chart Config
        var financialOptions = {
            chart: {
                type: 'area',
                height: 320,
                toolbar: { show: false },
                zoom: { enabled: false },
                fontFamily: 'Inter, sans-serif'
            },
            series: [{
                name: 'Donations',
                data: {!! json_encode($chartData['donations']) !!}
            }, {
                name: 'Pooja Bookings',
                data: {!! json_encode($chartData['poojas']) !!}
            }],
            xaxis: {
                categories: {!! json_encode($chartData['months']) !!},
                labels: {
                    style: { colors: '#94A3B8', fontWeight: 500 }
                }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "₹" + value.toLocaleString();
                    },
                    style: { colors: '#94A3B8', fontWeight: 500 }
                }
            },
            colors: ['#F59E0B', '#10B981'], // Saffron & Leaf Green
            stroke: {
                curve: 'smooth',
                width: 3
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#F1F5F9',
                strokeDashArray: 4
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "₹" + val.toLocaleString();
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'left',
                fontSize: '13px',
                fontWeight: 500,
                labels: { colors: '#475569' }
            }
        };
        var financialChart = new ApexCharts(document.querySelector("#financial-chart"), financialOptions);
        financialChart.render();

        // Media Chart Config
        var mediaOptions = {
            chart: {
                type: 'donut',
                height: 300,
                fontFamily: 'Inter, sans-serif'
            },
            series: {!! json_encode($mediaChart['series']) !!},
            labels: {!! json_encode($mediaChart['labels']) !!},
            colors: ['#F59E0B', '#3B82F6', '#EF4444'], // Saffron (Image), Blue (Video), Red (YouTube)
            legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 500,
                labels: { colors: '#475569' }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total Items',
                                color: '#94A3B8',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce(function(a, b) {
                                        return a + b
                                    }, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false }
        };
        var mediaChart = new ApexCharts(document.querySelector("#media-chart"), mediaOptions);
        mediaChart.render();
    });
</script>
@endsection
