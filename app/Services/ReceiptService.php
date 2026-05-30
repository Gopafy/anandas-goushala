<?php

namespace App\Services;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    /**
     * Generate a PDF receipt for an approved donation.
     * Returns the storage path of the saved PDF.
     */
    public function generate(Donation $donation): string
    {
        $pdf = Pdf::loadView('pdf.donation-receipt', [
            'donation' => $donation,
        ])->setPaper('a4', 'portrait');

        $filename = 'receipts/' . $donation->receipt_number . '.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    /**
     * Get the public URL for a receipt.
     */
    public function getUrl(Donation $donation): ?string
    {
        if (!$donation->receipt_path) {
            return null;
        }
        return Storage::disk('public')->url($donation->receipt_path);
    }

    /**
     * Stream a receipt for download.
     */
    public function download(Donation $donation)
    {
        $pdf = Pdf::loadView('pdf.donation-receipt', ['donation' => $donation]);
        return $pdf->download($donation->receipt_number . '.pdf');
    }
}
