<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'subcategory_id',
        'brand_id',
        'images',
        'video',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'stock' => 'integer',
        'images' => 'array',
        'video' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];





    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function feeds()
    {
        return $this->hasMany(Feed::class);
    }

    public function countdownDeal()
    {
        return $this->hasOne(CountdownDeal::class);
    }

    public function getImagesByColor(string $color): array
    {
        return $this->images[$color] ?? [];
    }

    public function getVideoUrlAttribute(): ?string
    {
        return $this->video ? Storage::url($this->video) : null;
    }


    public function getHasVideoAttribute(): bool
    {
        return !empty($this->video);
    }

    public function avgRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getHasDiscountAttribute(): bool
    {
        return !is_null($this->discount_price) && $this->discount_price > 0;
    }

    public function getFinalPriceAttribute()
    {
        return $this->has_discount
            ? $this->discount_price
            : $this->price;
    }
}
