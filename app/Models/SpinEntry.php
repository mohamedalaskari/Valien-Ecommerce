<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpinEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'label',
        'color',
        'weight',
        'is_active',
        'user_id',
        'is_used',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function rewards()
    {
        return $this->hasMany(SpinEntryReward::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
