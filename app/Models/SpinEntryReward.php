<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpinEntryReward extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'spin_entry_id',
        'type',
        'coupon_id',
        'discount_value',
        'discount_type',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function spinEntry()
    {
        return $this->belongsTo(SpinEntry::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
