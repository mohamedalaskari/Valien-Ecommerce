<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiQuery extends Model
{
        use SoftDeletes,HasFactory;

    protected $fillable = [
        'user_id',
        'query',
        'response',
        'recommended_products',
        // أضف أي حقول أخرى تريد تعبئتها جماعياً
    ];

    protected $casts = [
        'recommended_products' => 'array', // لتحويل JSON تلقائياً
    ];

        public function user()
    {
        return $this->belongsTo(User::class);
    }
}
