<?php

namespace App\Console\Commands;

use App\Models\Donation;
use App\Models\PoojaRegistration;
use Illuminate\Console\Command;

class ExpirePendingPayments extends Command
{
    protected $signature = 'payments:expire-pending {--hours=24 : Age after which an unpaid gateway checkout is abandoned}';

    protected $description = 'Mark abandoned (never paid) Razorpay checkouts as failed';

    public function handle(): int
    {
        $cutoff = now()->subHours((int) $this->option('hours'));

        $donations = Donation::where('gateway', 'razorpay')->where('payment_status', 'pending')
            ->where('created_at', '<', $cutoff)->update(['payment_status' => 'failed']);

        $poojas = PoojaRegistration::where('gateway', 'razorpay')->where('payment_status', 'pending')
            ->where('created_at', '<', $cutoff)->update(['payment_status' => 'failed']);

        $this->info("Expired {$donations} donation(s) and {$poojas} pooja booking(s).");

        return self::SUCCESS;
    }
}
