<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'receipt_number', 'donor_name', 'donor_email', 'donor_phone', 'donor_pan',
        'amount', 'currency', 'gateway', 'gateway_order_id',
        'gateway_payment_id', 'gateway_signature', 'payment_screenshot',
        'payment_status', 'approval_status', 'rejection_reason',
        'receipt_path', 'is_anonymous', 'donor_visibility', 'approved_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function hasReceipt(): bool
    {
        return !empty($this->receipt_path);
    }

    // Generate a sequential receipt number
    public static function generateReceiptNumber(): string
    {
        $count = static::whereNotNull('receipt_number')->count() + 1;
        return 'AG-' . now()->format('Y') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}
