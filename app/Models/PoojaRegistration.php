<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoojaRegistration extends Model
{
    protected $fillable = [
        'pooja_id', 'participant_name', 'participant_email', 'participant_phone',
        'gotra', 'nakshatra', 'rashi', 'pooja_date', 'amount',
        'gateway', 'gateway_order_id', 'gateway_payment_id', 'gateway_signature',
        'payment_status', 'payment_screenshot', 'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'pooja_date' => 'date',
    ];

    public function pooja(): BelongsTo
    {
        return $this->belongsTo(Pooja::class);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }
}
