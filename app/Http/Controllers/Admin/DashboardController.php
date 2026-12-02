<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactEnquiry;
use App\Models\Donation;
use App\Models\GalleryItem;
use App\Models\Pooja;
use App\Models\PoojaRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        // ─── Core KPI Stats ──────────────────────────────────────────────────────────
        $stats = [
            'total_donations'         => Donation::reviewable()->count(),
            'total_donation_amount'   => Donation::paid()->approved()->sum('amount'),
            'pending_donations'       => Donation::reviewable()->pending()->count(),
            
            'total_pooja_bookings'    => PoojaRegistration::paid()->count(),
            'total_pooja_collections' => PoojaRegistration::paid()->sum('amount'),
            'active_poojas'           => Pooja::active()->count(),

            'total_articles'          => Article::count(),
            'published_articles'      => Article::where('status', 'published')->count(),
            'gallery_items'           => GalleryItem::count(),
            'unread_enquiries'        => ContactEnquiry::unresponded()->count(),
        ];

        // ─── Monthly Financial Analytics (Last 6 Months) ─────────────────────────────────
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = now()->subMonths($i)->format('M Y');
        }

        $donationTrend = Donation::paid()->approved()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->select('amount', 'created_at')
            ->get()
            ->groupBy(function ($d) {
                return $d->created_at->format('M Y');
            })
            ->map(fn($row) => (float) $row->sum('amount'));

        $poojaTrend = PoojaRegistration::paid()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->select('amount', 'created_at')
            ->get()
            ->groupBy(function ($p) {
                return $p->created_at->format('M Y');
            })
            ->map(fn($row) => (float) $row->sum('amount'));

        $donationData = [];
        $poojaData = [];
        foreach ($months as $month) {
            $donationData[] = $donationTrend->get($month, 0.0);
            $poojaData[] = $poojaTrend->get($month, 0.0);
        }

        $chartData = [
            'months'    => $months,
            'donations' => $donationData,
            'poojas'    => $poojaData,
        ];

        // ─── Media Assets Breakdown ──────────────────────────────────────────────────
        $mediaCountsRaw = GalleryItem::select('type')->get()->groupBy('type')->map->count();
        $mediaChart = [
            'labels' => ['Images', 'Videos (Local)', 'YouTube Embeds'],
            'series' => [
                $mediaCountsRaw->get('image', 0),
                $mediaCountsRaw->get('video', 0),
                $mediaCountsRaw->get('youtube', 0),
            ],
        ];

        $recentDonations = Donation::reviewable()->latest()->take(5)->get();
        $recentArticles  = Article::latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentDonations',
            'recentArticles',
            'chartData',
            'mediaChart'
        ));
    }
}
