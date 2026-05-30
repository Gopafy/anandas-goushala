<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\ReceiptService;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function __construct(
        private DonationService $donationService,
        private ReceiptService  $receiptService
    ) {}

    public function index(Request $request)
    {
        $query = Donation::query()->paid();

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('donor_name', 'like', "%$search%")
                  ->orWhere('donor_email', 'like', "%$search%")
                  ->orWhere('gateway_payment_id', 'like', "%$search%");
            });
        }

        $donations = $query->latest()->paginate(15);
        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        return view('admin.donations.show', compact('donation'));
    }

    public function approve(Donation $donation)
    {
        if ($donation->payment_status !== 'paid') {
            return back()->with('error', 'Cannot approve an unpaid donation.');
        }

        $this->donationService->approve($donation);
        return back()->with('success', 'Donation approved. Receipt generated and emailed.');
    }

    public function reject(Request $request, Donation $donation)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);
        $this->donationService->reject($donation, $request->reason ?? '');
        return back()->with('success', 'Donation rejected.');
    }

    public function downloadReceipt(Donation $donation)
    {
        if (!$donation->receipt_path) {
            return back()->with('error', 'No receipt available. Please approve the donation first.');
        }
        return $this->receiptService->download($donation);
    }
}
