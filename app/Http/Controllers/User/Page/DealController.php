<?php

namespace App\Http\Controllers\User\Page;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();

        $query = Product::where('status', 'active')
            ->with(['subcategory.category', 'reviews', 'brand']) // ✅ العلاقات الصحيحة
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // ✅ فلتر الفئة عبر subcategory (مش category_id مباشرة)
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('subcategory', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // ✅ فلتر السعر الأدنى (محسن)
        if ($request->filled('min_price')) {
            $minPrice = $request->min_price;
            $query->where(function ($q) use ($minPrice) {
                // السعر المخفض أو العادي
                $q->where('discount_price', '>=', $minPrice)
                    ->orWhere(function ($q2) use ($minPrice) {
                        $q2->whereNull('discount_price')
                            ->orWhere('discount_price', '<=', 0)
                            ->where('price', '>=', $minPrice);
                    });
            });
        }

        // ✅ فلتر السعر الأقصى (محسن)
        if ($request->filled('max_price')) {
            $maxPrice = $request->max_price;
            $query->where(function ($q) use ($maxPrice) {
                $q->where('discount_price', '<=', $maxPrice)
                    ->orWhere(function ($q2) use ($maxPrice) {
                        $q2->whereNull('discount_price')
                            ->orWhere('discount_price', '<=', 0)
                            ->where('price', '<=', $maxPrice);
                    });
            });
        }

        // ✅ ترتيب حسب نسبة الخصم (محسن)
        $query->orderByRaw("
        CASE
            WHEN discount_price IS NOT NULL AND discount_price > 0 AND price > discount_price
                THEN ((price - discount_price) / price) * 100
            ELSE 0
        END DESC
    ");

        // ✅ Pagination مع transform
        $products = $query->paginate(8)->through(function ($product) {
            $product->average_rating = round($product->reviews_avg_rating ?? 0, 1);
            $product->reviews_count = $product->reviews_count ?? 0;

            // ✅ إضافة final price
            $product->final_price = $product->discount_price ?? $product->price;
            $product->has_discount = !is_null($product->discount_price) && $product->discount_price < $product->price;

            return $product;
        });

        return view('user.pages.Deals.index', compact('products', 'categories'));
    }

    public function new_arrivals(Request $request)
    {
        $categories = Category::where('is_active', true)->get();

        $query = Product::where('status', 'active')
            ->where('created_at', '>=', now()->subMonth()) // ✅ آخر شهر
            ->with(['subcategory.category', 'reviews', 'brand']) // ✅ العلاقات الصحيحة
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // ✅ فلتر الفئة عبر subcategory
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('subcategory', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // ✅ فلتر السعر الأدنى (محسن)
        if ($request->filled('min_price')) {
            $minPrice = $request->min_price;
            $query->where(function ($q) use ($minPrice) {
                $q->where('discount_price', '>=', $minPrice)
                    ->orWhere(function ($q2) use ($minPrice) {
                        $q2->whereNull('discount_price')
                            ->orWhere('discount_price', '<=', 0)
                            ->where('price', '>=', $minPrice);
                    });
            });
        }

        // ✅ فلتر السعر الأقصى (محسن)
        if ($request->filled('max_price')) {
            $maxPrice = $request->max_price;
            $query->where(function ($q) use ($maxPrice) {
                $q->where('discount_price', '<=', $maxPrice)
                    ->orWhere(function ($q2) use ($maxPrice) {
                        $q2->whereNull('discount_price')
                            ->orWhere('discount_price', '<=', 0)
                            ->where('price', '<=', $maxPrice);
                    });
            });
        }

        // ✅ ترتيب الأحدث أولاً
        $query->orderBy('created_at', 'desc');

        // ✅ Pagination مع transform محسن
        $products = $query->paginate(8)->through(function ($product) {
            $product->average_rating = round($product->reviews_avg_rating ?? 0, 1);
            $product->reviews_count = $product->reviews_count ?? 0;

            // ✅ إضافات مفيدة للـ New Arrivals
            $product->final_price = $product->discount_price ?? $product->price;
            $product->has_discount = !is_null($product->discount_price) && $product->discount_price < $product->price;
            $product->days_ago = now()->diffInDays($product->created_at, false);

            return $product;
        });

        return view('user.pages.NewArrivals.index', compact('products', 'categories'));
    }
}
