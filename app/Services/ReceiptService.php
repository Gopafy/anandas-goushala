<?php

namespace App\Services;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    /** Receipts contain donor PII (PAN) so they live on the private disk. */
    public const DISK = 'local';

    public function generate(Donation $donation): string
    {
        $pdf = Pdf::loadView('pdf.donation-receipt', [
            'donation' => $donation,
        ])->setPaper('a4', 'portrait');

        $filename = 'receipts/' . $donation->receipt_number . '.pdf';
        Storage::disk(self::DISK)->put($filename, $pdf->output());

        return $filename;
    }

    public function download(Donation $donation)
    {
        $pdf = Pdf::loadView('pdf.donation-receipt', ['donation' => $donation]);
        return $pdf->download($donation->receipt_number . '.pdf');
    }
}
