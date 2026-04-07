<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $weeklyPopularProducts = Product::select('products.*')
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->where('orders.order_status', 'delivered')
            ->whereBetween('orders.created_at', [
                now()->subDays(7)->startOfDay(),
                now()->endOfDay(),
            ])
            ->groupBy('products.id')
            ->orderByRaw('COUNT(order_items.id) DESC')
            ->limit(4)
            ->get();

        $wishlistIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray()
            : [];

        $weeklyPopularProducts->each(function ($product) use ($wishlistIds) {
            $product->is_wished = in_array($product->id, $wishlistIds);
        });

        // ✅ الفئات
        $categories = Category::where('is_active', true)->get();

        // ✅ الفلاتر
        $categoryId = $request->input('category_id');
        $minPrice   = $request->input('min_price');
        $maxPrice   = $request->input('max_price');
        $review     = $request->input('review');
        $color      = $request->input('color');
        $offer      = $request->boolean('offer');

        // ✅ الألوان من JSON images (آمن 100%)
        $colors = collect();

        try {
            $productsWithImages = Product::where('status', 'active')
                ->whereNotNull('images')
                ->whereJsonLength('images', '>', 0)
                ->get();

            foreach ($productsWithImages as $product) {
                if (is_array($product->images)) {
                    $colors = $colors->merge(array_keys($product->images));
                }
            }

            $colors = $colors->unique()->filter()->values()->toArray();
        } catch (Exception $e) {
            $colors = ['ff0000', '00ff00', '0000ff', 'ffff00'];
        }

        // Fallback
        if (empty($colors)) {
            $colors = ['ff0000', '00ff00', '0000ff', 'ffff00'];
        }

        $selectedCategory = $categoryId ? $categories->firstWhere('id', $categoryId) : null;

        // ✅ استعلام المنتجات (آمن)
        $productsQuery = Product::query()
            ->with(['subcategory.category', 'brand'])
            ->where('status', 'active');

        // ✅ 1. فلتر الفئة
        if ($categoryId) {
            $productsQuery->whereHas('subcategory', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        // ✅ 2. فلتر السعر (مُبسط وآمن)
        if ($minPrice !== null || $maxPrice !== null) {
            $min = floatval($minPrice ?? 0);
            $max = floatval($maxPrice ?? 999999);

            $productsQuery->where(function ($q) use ($min, $max) {
                $q->where('price', '>=', $min)
                    ->where('price', '<=', $max);

                if ($min <= 999999) {
                    $q->orWhere(function ($q2) use ($min, $max) {
                        $q2->whereNotNull('discount_price')
                            ->where('discount_price', '>=', $min)
                            ->where('discount_price', '<=', $max);
                    });
                }
            });
        }

        // ✅ 3. فلتر العروض
        if ($offer) {
            $productsQuery->whereNotNull('discount_price')
                ->whereRaw('discount_price < price');
        }

        // ✅ 4. فلتر التقييم (اختياري - لو عايزين)
        // if ($review) { ... } // شيلناها مؤقتاً عشان مافيش reviews كفاية

        // ✅ 5. فلتر اللون (آمن للـ JSON)
        if ($color && in_array($color, $colors)) {
            $productsQuery->where(function ($q) use ($color) {
                foreach (range(0, 10) as $index) {
                    $q->orWhereJsonContains("images->{$index}", [$color => new \stdClass()]);
                    $q->orWhereJsonContains("images->{$color}", [$index => new \stdClass()]);
                }
            });
        }

        // ✅ تنفيذ مع withAvg لاحقاً
        $products = $productsQuery
            ->latest()
            ->paginate(12)
            ->appends($request->query())
            ->through(function ($product) use ($wishlistIds) {
                // Avg rating لكل منتج
                $product->avg_rating = $product->reviews()->avg('rating') ?? 0;
                $product->review_count = $product->reviews()->count();
                $product->is_wished = in_array($product->id, $wishlistIds);
                return $product;
            });

        return view('user.pages.category.index', compact(
            'categories',
            'products',
            'categoryId',
            'selectedCategory',
            'minPrice',
            'maxPrice',
            'review',
            'color',
            'colors',
            'offer',
            'weeklyPopularProducts'
        ));
    }



    public function show_all(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('id')
            ->paginate(12);

        return view('user.pages.category.showall', compact('categories'));
    }




    public function show(Category $category)
    {
        $subcategories = $category->subcategories()->orderBy('name')->get();

        $selectedSubcategory = request('subcategory')
            ? $subcategories->where('slug', request('subcategory'))->first()
            : null;

        $productsQuery = Product::whereHas('subcategory', function ($query) use ($category) {
            $query->where('category_id', $category->id);
        });

        if ($selectedSubcategory) {
            $productsQuery->whereHas('subcategory', function ($query) use ($selectedSubcategory) {
                $query->where('id', $selectedSubcategory->id);
            });
        }

        $products = $productsQuery->latest()->paginate(12);

        return view('User.pages.Category.show', compact('category', 'products', 'subcategories', 'selectedSubcategory'));
    }
}
