<?php

namespace App\Http\Controllers\ProductDetails;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductDetailsController extends Controller
{
    public function index($id)
    {
        $product = Product::with([
            'subcategory.category',
            'subcategory',
            'brand',
            'reviews.user'
        ])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->findOrFail($id);

        // ✅ إصلاح JSON string مشكلة (الأهم!)
        if (is_string($product->images)) {
            $product->images = json_decode($product->images, true) ?? [];
        }


        // ✅ إضافة attributes مفيدة
        $product->final_price = $product->discount_price ?? $product->price;
        $product->has_discount = !is_null($product->discount_price) && $product->discount_price < $product->price;
        $product->average_rating = round($product->reviews_avg_rating ?? 0, 1);
        $product->reviews_count = $product->reviews_count ?? 0;
        $product->has_video = !empty($product->video);
        $product->colors = array_keys($product->images ?? []);

        // ✅ Rating Distribution (شغال)
        $ratingDistribution = DB::table('reviews')
            ->where('product_id', $product->id)
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();

        foreach ([1, 2, 3, 4, 5] as $rating) {
            $ratingDistribution[$rating] = $ratingDistribution[$rating] ?? 0;
        }

        $totalReviews = array_sum($ratingDistribution);
        $ratingPercentages = [];
        foreach ($ratingDistribution as $rating => $count) {
            $ratingPercentages[$rating] = $totalReviews ? round(($count / $totalReviews) * 100, 1) : 0;
        }

        // ✅ Top Products Today (groupBy مُصحح)
        $topProductsToday = Product::query()
            ->select('products.*')
            ->selectRaw('
            COALESCE(SUM(oi.quantity), 0) as total_sold,
            COALESCE(AVG(r.rating), 0) as avg_rating,
            COUNT(DISTINCT r.id) as reviews_count
        ')
            ->leftJoin('order_items as oi', 'oi.product_id', '=', 'products.id')
            ->leftJoin('orders', 'orders.id', '=', 'oi.order_id')
            ->leftJoin('reviews as r', 'r.product_id', '=', 'products.id')
            ->where('products.status', 'active')
            ->whereDate('orders.created_at', today())
            ->where('orders.order_status', 'delivered')
            ->where('orders.payment_status', 'paid')
            ->groupBy([
                'products.id',
                'products.name',
                'products.slug',
                'products.description',
                'products.price',
                'products.discount_price',
                'products.stock',
                'products.subcategory_id',
                'products.brand_id',
                'products.status',
                'products.created_at',
                'products.updated_at'
            ])
            ->orderByDesc('total_sold')
            ->orderByDesc('avg_rating')
            ->limit(4)
            ->get()
            ->each(function ($product) {
                $product->final_price = $product->discount_price ?? $product->price;
            });

        // ✅ Session tracking
        $interests = session('interested_categories', []);
        $categoryId = $product->subcategory?->category_id ?? 1;
        $interests[$categoryId] = ($interests[$categoryId] ?? 0) + 1;
        session()->put('interested_categories', $interests);

        // ✅ Weekly Popular (groupBy مُصحح)
        $weeklyPopularProducts = Product::select([
            'products.id',
            'products.name',
            'products.slug',
            'products.price',
            'products.discount_price',
            'products.images',
            'products.stock'
        ])
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->where('orders.order_status', 'delivered')
            ->whereBetween('orders.created_at', [
                now()->subDays(7)->startOfDay(),
                now()->endOfDay(),
            ])
            ->groupBy([
                'products.id',
                'products.name',
                'products.slug',
                'products.price',
                'products.discount_price',
                'products.images',
                'products.stock'
            ])
            ->orderByRaw('COUNT(order_items.id) DESC')
            ->limit(4)
            ->get();

        $wishlistIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray()
            : [];

        $weeklyPopularProducts->each(function ($product) use ($wishlistIds) {
            $product->is_wished = in_array($product->id, $wishlistIds);
            $product->final_price = $product->discount_price ?? $product->price;

            if (is_string($product->images)) {
                $product->images = json_decode($product->images, true) ?? [];
            }
        });

        return view('User.Pages.ProductDetails.index', compact(
            'product',
            'ratingDistribution',
            'ratingPercentages',
            'topProductsToday',
            'weeklyPopularProducts'
        ));
    }
}
