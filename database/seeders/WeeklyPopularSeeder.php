<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WeeklyPopularSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1) نجيب/ننشئ يوزر للتجارب
            $user = User::first() ?? User::factory()->create([
                'name'  => 'Test Customer',
                'email' => 'customer@example.com',
            ]);

            // 2) ننشئ شوية منتجات (لو ما عندكش بيانات)
            if (Product::count() < 4) {
                $productsData = [
                    ['name' => 'AirPods Pro 2',        'price' => 375, 'discount_price' => 350],
                    ['name' => 'Nintendo Switch',       'price' => 500, 'discount_price' => 450],
                    ['name' => 'Apple Watch Series 7',  'price' => 300, 'discount_price' => 270],
                    ['name' => 'T-shirt',               'price' => 50,  'discount_price' => null],
                ];

                foreach ($productsData as $data) {
                    Product::create([
                        'name'           => $data['name'],
                        'slug'           => Str::slug($data['name']) . '-' . Str::random(5),
                        'description'    => 'Demo product for weekly popular seeder.',
                        'price'          => $data['price'],
                        'discount_price' => $data['discount_price'],
                        'stock'          => 100,
                        'subcategory_id' => null,
                        'brand_id'       => null,
                        'images'         => json_encode(['img/default-product.jpg']),
                        'status'         => 'active',
                    ]);
                }
            }

            $products = Product::take(4)->get();

            // 3) نعمل Orders خلال آخر 7 أيام ونكرر المنتجات أكثر لزيادة الشعبية
            foreach ($products as $index => $product) {
                // لكل منتج نعمل عدد طلبات مختلف (الأول أكثرهم شعبية)
                $ordersCount = 5 - $index; // 4,3,2,1

                for ($i = 0; $i < $ordersCount; $i++) {
                    $orderDate = Carbon::now()->subDays(rand(0, 6))->setTime(rand(9, 22), rand(0, 59));

                    $order = Order::create([
                        'user_id'        => $user->id,
                        'coupon_id'      => null,
                        'subtotal'       => $product->price,
                        'total'          => $product->price,
                        'payment_method' => 'card',
                        'payment_status' => 'paid',
                        'order_status'   => 'delivered',
                        'created_at'     => $orderDate,
                        'updated_at'     => $orderDate,
                    ]);

                    OrderItem::create([
                        'order_id'  => $order->id,
                        'product_id'=> $product->id,
                        'quantity'  => rand(1, 3),
                        'price'     => $product->price,
                        'created_at'=> $orderDate,
                        'updated_at'=> $orderDate,
                    ]);

                    // Review اختياري لكل طلب
                    Review::create([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'rating'     => rand(3, 5),
                        'comment'    => null,
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);
                }
            }
        });
    }
}
