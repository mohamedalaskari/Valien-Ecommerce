<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasRelationships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OTP extends Model
{
    use HasFactory, HasRelationships, SoftDeletes;

    protected $table = 'otps';

    protected $fillable = [
        'user_id',
        'otp_code',
        'otp_expires_at',
    ];

    protected $dates = ['otp_expires_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

