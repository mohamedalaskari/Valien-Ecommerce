<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class TopProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // مستخدم تجريبي للأوردرات والتقييمات
            $user = User::first() ?? User::factory()->create([
                'email' => 'test@example.com',
            ]);

            // إنشاء 4 منتجات تجريبية
            $products = [
                [
                    'name' => 'AirPods Pro 2',
                    'slug' => 'airpods-pro-2',
                    'price' => 375,
                    'discount_price' => 349,
                    'stock' => 50,
                    'subcategory_id' => null,
                    'brand_id' => null,
                    'images' => 'img/userHome/sneakers.jpg',
                    'status' => 'active',
                ],
                [
                    'name' => 'Nintendo Switch',
                    'slug' => 'nintendo-switch',
                    'price' => 500,
                    'discount_price' => 450,
                    'stock' => 40,
                    'subcategory_id' => null,
                    'brand_id' => null,
                    'images' => 'img/userHome/gaming.jpg',
                    'status' => 'active',
                ],
                [
                    'name' => 'Apple Watch Series 7',
                    'slug' => 'apple-watch-series-7',
                    'price' => 300,
                    'discount_price' => null,
                    'stock' => 30,
                    'subcategory_id' => null,
                    'brand_id' => null,
                    'images' => 'img/userHome/travel.jpg',
                    'status' => 'active',
                ],
                [
                    'name' => 'T-shirt',
                    'slug' => 't-shirt',
                    'price' => 50,
                    'discount_price' => 45,
                    'stock' => 100,
                    'subcategory_id' => null,
                    'brand_id' => null,
                    'images' => 'img/userHome/watches.jpg',
                    'status' => 'active',
                ],
            ];

            $createdProducts = [];

            foreach ($products as $data) {
                $createdProducts[] = Product::firstOrCreate(
                    ['slug' => $data['slug']],
                    $data
                );
            }

            $order = Order::create([
                'user_id' => $user->id,
                'coupon_id' => null,
                'subtotal' => 0,
                'total' => 0,
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'order_status' => 'delivered',
            ]);

            $subtotal = 0;

            foreach ($createdProducts as $index => $product) {

                $qty = [3, 5, 2, 1][$index];

                DB::table('order_items')->insert([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $product->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $subtotal += $product->price * $qty;

                Review::create([
                    'user_id'    => $user->id,
                    'product_id' => $product->id,
                    'rating'     => [5, 4, 5, 3][$index],
                    'comment'    => null,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal,
            ]);
        });
    }
}
