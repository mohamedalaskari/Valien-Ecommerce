<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
        use SoftDeletes,HasFactory;
        protected $guarded = [];
    protected $dates = ['expire_at'];
        protected $casts = [
        'expire_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


        public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
