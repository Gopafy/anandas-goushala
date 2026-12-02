<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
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
        'donor_pan' => SafeEncrypted::class,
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

    /** Paid via gateway, or manual payment with proof uploaded: an admin can approve it. */
    public function isReviewable(): bool
    {
        return $this->payment_status === 'paid'
            || ($this->gateway === 'manual' && ! empty($this->payment_screenshot));
    }

    public function hasReceipt(): bool
    {
        return ! empty($this->receipt_path);
    }

    /** Paid gateway donations plus manual (screenshot) ones awaiting review. */
    public function scopeReviewable($query)
    {
        return $query->where(function ($q) {
            $q->where('payment_status', 'paid')->orWhere('gateway', 'manual');
        });
    }

    /** Donations whose donor agreed to be shown on the public website. */
    public function scopePubliclyListed($query)
    {
        return $query->where('payment_status', 'paid')
            ->where('donor_visibility', 'public')
            ->where('is_anonymous', false);
    }

    /**
     * Next sequential receipt number for the current year.
     * Call inside a DB transaction (row lock); the unique index on
     * receipt_number is the final guard against duplicates.
     */
    public static function generateReceiptNumber(): string
    {
        $prefix = 'AG-'.now()->format('Y').'-';

        $last = static::where('receipt_number', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('receipt_number')
            ->value('receipt_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
