<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pooja extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'image_path', 'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(PoojaRegistration::class);
    }
}
