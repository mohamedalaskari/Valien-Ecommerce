<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderReceiver extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'user_id',
        'type',
        'name',
        'phone',
        'leave_at_door',
        'delivery_notes',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
