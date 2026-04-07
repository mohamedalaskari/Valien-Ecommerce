<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'coupon_id',
        'subtotal',
        'total',
        'payment_method',
        'payment_status',
        'order_status',
        'address_id',
    ];

        protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function returns()
    {
        return $this->hasMany(Returns::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function receiver()
    {
        return $this->hasOne(OrderReceiver::class);
    }

    // الميثودز المستخدمة في الـ Blade

    public function getDeliveryText(): string
    {
        // عدّل الرسائل حسب ما تحب
        return match ($this->order_status) {
            'pending'    => 'Expected delivery date will be provided soon',
            'processing' => 'Your order is being prepared',
            'shipped'    => 'On the way to your address',
            'delivered'  => 'Delivered to your address',
            'cancelled'  => 'Order has been cancelled',
            default      => 'Status not available',
        };
    }

    public function getStatusBadgeClass(): string
    {
        // اربط كل status بكلاس CSS مناسب عندك في التصميم
        return match ($this->order_status) {
            'pending'    => 'status-tag pending',
            'processing' => 'status-tag processing',
            'shipped'    => 'status-tag shipped',
            'delivered'  => 'status-tag delivered',
            'cancelled'  => 'status-tag cancelled',
            default      => 'status-tag unknown',
        };
    }

    public function getStatusText(): string
    {
        // نص بسيط لعرض حالة الطلب
        return ucfirst($this->order_status);
    }

    public function isDeliveredOnTime(): bool
    {
        // مثال: يعتبر On time لو الطلب اتسلّم خلال 3 أيام من تاريخ الإنشاء
        if ($this->order_status !== 'delivered' || ! $this->created_at) {
            return false;
        }

        return $this->created_at->diffInDays($this->updated_at ?? now()) <= 3;
    }
}
