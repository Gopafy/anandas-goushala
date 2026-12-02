<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class Preflight extends Command
{
    protected $signature = 'app:preflight';

    protected $description = 'Check production-readiness: debug mode, secrets, mail, payments, default passwords';

    public function handle(): int
    {
        $production = app()->environment('production');
        $problems = [];
        $warnings = [];

        if ($production && config('app.debug')) {
            $problems[] = 'APP_DEBUG is true in production (exposes stack traces and secrets).';
        }
        if (! config('app.key')) {
            $problems[] = 'APP_KEY is not set.';
        }
        if ($production && ! str_starts_with((string) config('app.url'), 'https://')) {
            $problems[] = 'APP_URL is not https in production.';
        }
        if ($production && ! config('session.secure')) {
            $problems[] = 'SESSION_SECURE_COOKIE is not true in production.';
        }
        if ($production && config('mail.default') === 'log') {
            $warnings[] = 'MAIL_MAILER=log: no email (OTP, receipts) will be delivered.';
        }
        if (config('services.payment_flow') === 'gateway') {
            foreach (['key_id', 'key_secret', 'webhook_secret'] as $k) {
                if (! config("services.razorpay.{$k}")) {
                    $problems[] = "Razorpay {$k} is empty but PAYMENT_FLOW=gateway.";
                }
            }
        }

        // Known default admin passwords from earlier versions of the seeder.
        try {
            foreach (User::all() as $user) {
                foreach (['Anandas@2025', 'SuperAnandas@2025'] as $known) {
                    if (Hash::check($known, $user->password)) {
                        $problems[] = "User {$user->email} still has a publicly known default password. Change it now.";
                    }
                }
            }
        } catch (\Throwable $e) {
            $problems[] = 'Database is not reachable, so admin passwords could not be checked.';
        }

        foreach ($warnings as $w) {
            $this->warn("WARN  {$w}");
        }
        foreach ($problems as $p) {
            $this->error("FAIL  {$p}");
        }
        if (! $problems && ! $warnings) {
            $this->info('All preflight checks passed.');
        }

        return $problems ? self::FAILURE : self::SUCCESS;
    }
}
