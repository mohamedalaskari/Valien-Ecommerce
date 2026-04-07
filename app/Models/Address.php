<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'country',
        'city',
        'region',
        'street',
        'building',
        'floor',
        'apartment',
        'lat',
        'lng',
        'is_default'
    ];

    protected $casts = [
        'lat' => 'decimal:7',
        'lng' => 'decimal:7',
        'is_default' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
        public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->building,
            $this->street,
            $this->region,
            $this->city,
            $this->country
        ])->filter()->implode(', ');
    }
}
