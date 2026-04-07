<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coupon;
use Illuminate\Support\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        // امسح القديمة لو عايز تبدأ من جديد
        // Coupon::truncate();

        $coupons = [
            [
                'code'         => 'WELCOME10',
                'type'         => 'percent',   // خصم نسبة
                'value'        => 10,          // 10%
                'min_purchase' => 50,          // أقل سلة 50$
                'max_discount' => 30,          // أقصى خصم 30$
                'usage_limit'  => 100,         // يتستخدم 100 مرة
                'expire_at'    => Carbon::now()->addMonths(2),
            ],
            [
                'code'         => 'BIGSALE50',
                'type'         => 'fixed',     // خصم ثابت
                'value'        => 50,          // خصم 50$
                'min_purchase' => 200,         // أقل سلة 200$
                'max_discount' => null,        // مفيش سقف
                'usage_limit'  => 50,
                'expire_at'    => Carbon::now()->addMonth(),
            ],
            [
                'code'         => 'FREESHIP',
                'type'         => 'fixed',     // ممكن تستخدمه لخصم الشحن
                'value'        => 29.99,       // نفس قيمة الشحن
                'min_purchase' => 80,
                'max_discount' => 29.99,
                'usage_limit'  => null,        // غير محدود
                'expire_at'    => Carbon::now()->addMonths(6),
            ],
            [
                'code'         => 'TODAY20',
                'type'         => 'percent',
                'value'        => 20,
                'min_purchase' => null,
                'max_discount' => 40,
                'usage_limit'  => 1,          // كود لعرض خاص
                'expire_at'    => Carbon::now()->addDay(),
            ],
        ];

        foreach ($coupons as $data) {
            Coupon::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }
    }
}
