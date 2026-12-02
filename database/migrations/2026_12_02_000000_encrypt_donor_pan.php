<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Encrypt existing plaintext PAN numbers (idempotent). */
    public function up(): void
    {
        DB::table('donations')->whereNotNull('donor_pan')->where('donor_pan', '!=', '')
            ->orderBy('id')->each(function ($row) {
                try {
                    Crypt::decryptString($row->donor_pan);

                    return; // already encrypted
                } catch (DecryptException) {
                    DB::table('donations')->where('id', $row->id)
                        ->update(['donor_pan' => Crypt::encryptString($row->donor_pan)]);
                }
            });
    }

    public function down(): void
    {
        DB::table('donations')->whereNotNull('donor_pan')->orderBy('id')->each(function ($row) {
            try {
                DB::table('donations')->where('id', $row->id)
                    ->update(['donor_pan' => Crypt::decryptString($row->donor_pan)]);
            } catch (DecryptException) {
            }
        });
    }
};
