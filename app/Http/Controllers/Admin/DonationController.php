<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\ReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    public function __construct(
        private DonationService $donationService,
        private ReceiptService  $receiptService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->validate([
            'payment_status'  => 'nullable|in:pending,paid,failed,refunded',
            'approval_status' => 'nullable|in:pending,approved,rejected',
            'search'          => 'nullable|string|max:100',
        ]);

        // Gateway donations only count once paid; manual (screenshot) ones are
        // reviewable straight away. Abandoned gateway checkouts stay hidden.
        $query = Donation::query()->reviewable();

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }
        if (!empty($filters['approval_status'])) {
            $query->where('approval_status', $filters['approval_status']);
        }
        if (!empty($filters['search'])) {
            $search = addcslashes($filters['search'], '%_\\');
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%{$search}%")
                  ->orWhere('donor_email', 'like', "%{$search}%")
                  ->orWhere('gateway_payment_id', 'like', "%{$search}%");
            });
        }

        $donations = $query->latest()->paginate(15)->withQueryString();
        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        return view('admin.donations.show', compact('donation'));
    }

    public function approve(Donation $donation)
    {
        $reviewable = $donation->payment_status === 'paid'
            || ($donation->gateway === 'manual' && $donation->payment_screenshot);

        if (!$reviewable) {
            return back()->with('error', 'Cannot approve a donation with no confirmed payment or proof.');
        }

        $this->donationService->approve($donation);
        return back()->with('success', 'Donation approved. Receipt generated and emailed.');
    }

    public function reject(Request $request, Donation $donation)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        try {
            $this->donationService->reject($donation, $request->reason ?? '');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Donation rejected.');
    }

    public function downloadReceipt(Donation $donation)
    {
        if (!$donation->receipt_path) {
            return back()->with('error', 'No receipt available. Please approve the donation first.');
        }
        return $this->receiptService->download($donation);
    }

    /** Stream the payment proof (private disk; legacy uploads may sit on the public disk). */
    public function screenshot(Donation $donation)
    {
        return AdminFile::stream($donation->payment_screenshot);
    }
}
