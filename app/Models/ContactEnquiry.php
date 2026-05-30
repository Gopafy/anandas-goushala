<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactEnquiry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'is_responded', 'responded_at', 'admin_notes',
    ];

    protected $casts = [
        'is_responded' => 'boolean',
        'responded_at' => 'datetime',
    ];

    public function scopeUnresponded($query)
    {
        return $query->where('is_responded', false)->latest();
    }
}
