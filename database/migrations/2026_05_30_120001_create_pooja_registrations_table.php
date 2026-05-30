<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pooja_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pooja_id')->constrained('poojas')->onDelete('cascade');
            $table->string('participant_name');
            $table->string('participant_email');
            $table->string('participant_phone');
            $table->string('gotra')->nullable();
            $table->string('nakshatra')->nullable();
            $table->string('rashi')->nullable();
            $table->date('pooja_date')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('gateway')->default('razorpay');
            $table->string('gateway_order_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->string('gateway_signature')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pooja_registrations');
    }
};
