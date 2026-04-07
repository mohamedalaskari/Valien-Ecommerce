<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Categories
        |--------------------------------------------------------------------------
        */

        $categories = [
            [
                'name'    => 'Sneakers',
                'slug'    => 'sneakers',
                'image'   => 'img/userHome/sneakers.jpg',
                'color1'  => 'rgba(220, 38, 38, 0.9)',
                'color2'  => 'rgba(239, 68, 68, 0)',
                'opacity' => 1,
            ],
            [
                'name'    => 'Gaming',
                'slug'    => 'gaming',
                'image'   => 'img/userHome/gaming.jpg',
                'color1'  => 'rgba(124, 58, 237, 0.9)',
                'color2'  => 'rgba(167, 139, 250, 0)',
                'opacity' => 1,
            ],
            [
                'name'    => 'Travel',
                'slug'    => 'travel',
                'image'   => 'img/userHome/travel.jpg',
                'color1'  => 'rgba(245, 158, 11, 0.9)',
                'color2'  => 'rgba(252, 211, 77, 0)',
                'opacity' => 1,
            ],
            [
                'name'    => 'Watches',
                'slug'    => 'watches',
                'image'   => 'img/userHome/watches.jpg',
                'color1'  => 'rgba(209, 213, 219, 0.9)',
                'color2'  => 'rgba(156, 163, 175, 0)',
                'opacity' => 1,
            ],
            [
                'name'    => 'Laptops',
                'slug'    => 'laptops',
                'image'   => 'img/userHome/laptops.jpg',
                'color1'  => 'rgba(107, 114, 128, 0.9)',
                'color2'  => 'rgba(156, 163, 175, 0)',
                'opacity' => 1,
            ],
            [
                'name'    => 'Headphones',
                'slug'    => 'headphones',
                'image'   => 'img/userHome/headphones.jpg',
                'color1'  => 'rgba(251, 191, 36, 0.9)',
                'color2'  => 'rgba(253, 224, 71, 0)',
                'opacity' => 1,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name'       => $category['name'],
                'slug'       => $category['slug'],
                'image'      => $category['image'],
                'color1'     => $category['color1'],
                'color2'     => $category['color2'],
                'opacity'    => $category['opacity'],
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Subcategories
        |--------------------------------------------------------------------------
        */

        $laptopsCategoryId    = DB::table('categories')->where('slug', 'laptops')->value('id');
        $headphonesCategoryId = DB::table('categories')->where('slug', 'headphones')->value('id');

        $subcategories = [
            [
                'category_id' => $laptopsCategoryId,
                'name'        => 'Gaming Laptops',
                'slug'        => Str::slug('Gaming Laptops'),
            ],
            [
                'category_id' => $laptopsCategoryId,
                'name'        => 'Business Laptops',
                'slug'        => Str::slug('Business Laptops'),
            ],
            [
                'category_id' => $headphonesCategoryId,
                'name'        => 'Wireless Headphones',
                'slug'        => Str::slug('Wireless Headphones'),
            ],
        ];

        foreach ($subcategories as $subcat) {
            DB::table('subcategories')->insert([
                'category_id' => $subcat['category_id'],
                'name'        => $subcat['name'],
                'slug'        => $subcat['slug'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Products
        |--------------------------------------------------------------------------
        */

        $gamingLaptopSubcatId   = DB::table('subcategories')->where('slug', 'gaming-laptops')->value('id');
        $businessLaptopSubcatId = DB::table('subcategories')->where('slug', 'business-laptops')->value('id');

        $products = [
            [
                'name'           => 'Ultimate Gaming Laptop',
                'slug'           => Str::slug('Ultimate Gaming Laptop'),
                'description'    => 'High performance gaming laptop with powerful GPU and processor.',
                'price'          => 2200.00,
                'discount_price' => 2000.00,
                'stock'          => 15,
                'subcategory_id' => $gamingLaptopSubcatId,
                'brand_id'       => null,
                'images'         => json_encode([
                    'black' => [
                        'img/products/laptop_black_1.jpg',
                        'img/products/laptop_black_2.jpg',
                    ],
                    'red' => [
                        'img/products/laptop_red_1.jpg',
                    ],
                ]),
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Lightweight Business Laptop',
                'slug'           => Str::slug('Lightweight Business Laptop'),
                'description'    => 'Slim laptop with long battery life for business professionals.',
                'price'          => 1500.00,
                'discount_price' => null,
                'stock'          => 30,
                'subcategory_id' => $businessLaptopSubcatId,
                'brand_id'       => null,
                'images'         => json_encode([
                    'silver' => [
                        'img/products/laptop_silver_1.jpg',
                    ],
                    'gray' => [
                        'img/products/laptop_gray_1.jpg',
                        'img/products/laptop_gray_2.jpg',
                    ],
                ]),
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert($product);
        }
    }
}
