<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('payment_screenshot')->nullable()->after('gateway_signature');
        });

        Schema::table('pooja_registrations', function (Blueprint $table) {
            $table->string('payment_screenshot')->nullable()->after('gateway_signature');
            $table->text('rejection_reason')->nullable()->after('payment_screenshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('payment_screenshot');
        });

        Schema::table('pooja_registrations', function (Blueprint $table) {
            $table->dropColumn(['payment_screenshot', 'rejection_reason']);
        });
    }
};
