<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // عدّل IDs حسب الكاتيجوري الموجودة عندك
        $brands = [
            [
                'category_id' => 1,
                'name'        => 'Vans',
                'slug'        => Str::slug('Vans'),
                'logo'        => 'img/brands/vans-logo.png',
            ],
            [
                'category_id' => 1,
                'name'        => 'Apple',
                'slug'        => Str::slug('Apple'),
                'logo'        => 'img/brands/apple-logo.png',
            ],
            [
                'category_id' => 4,
                'name'        => 'Cartier',
                'slug'        => Str::slug('Cartier'),
                'logo'        => 'img/brands/cartier-logo.png',
            ],
            [
                'category_id' => 2,
                'name'        => 'Dell',
                'slug'        => Str::slug('Dell'),
                'logo'        => 'img/brands/dell-logo.png',
            ],
            [
                'category_id' => 2,
                'name'        => 'Samsung',
                'slug'        => Str::slug('Samsung'),
                'logo'        => 'img/brands/samsung-logo.png',
            ],
            [
                'category_id' => 1,
                'name'        => 'Adidas',
                'slug'        => Str::slug('Adidas'),
                'logo'        => 'img/brands/adidas-logo.png',
            ],
        ];

        foreach ($brands as $data) {
            Brand::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $data['category_id'],
                    'name'        => $data['name'],
                    'logo'        => $data['logo'],
                    'is_active'   => true,
                ]
            );
        }
    }
}
