<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // جلب كل الفئات النشطة (لعرضها في الفلتر)
        $categories = Category::where('is_active', true)
            ->withCount('subcategories') // اختياري: عشان تعرف عدد الـ subcategories
            ->get();

        // بناء الـ query الأساسي
        $query = Product::where('status', 'active')
            ->with([
                'subcategory.category',  // للوصول لاسم الفئة في الـ view
                'subcategory',
                'brand',
                'reviews'
            ]);

        // === فلتر بالـ Category ===
        if ($request->filled('category') && $request->category !== 'all') {
            $categoryId = $request->category;

            $query->whereHas('subcategory', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        // === فلتر السعر (على السعر النهائي اللي المستخدم هيدفعه) ===
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $min = $request->min_price ?? 0;
            $max = $request->max_price ?? PHP_FLOAT_MAX;

            $query->where(function ($q) use ($min, $max) {
                // منتجات لها خصم → نفلتر على discount_price
                $q->whereNotNull('discount_price')
                    ->where('discount_price', '>=', $min)
                    ->where('discount_price', '<=', $max)

                    // أو منتجات بدون خصم → نفلتر على price
                    ->orWhere(function ($q2) use ($min, $max) {
                        $q2->where(function ($q3) {
                            $q3->whereNull('discount_price')
                                ->orWhere('discount_price', '<=', 0);
                        })
                            ->where('price', '>=', $min)
                            ->where('price', '<=', $max);
                    });
            });
        }

        // تنفيذ الـ query مع pagination
        $products = $query->latest()->paginate(8);

        // إضافة التقييم المتوسط وعدد الريفيوهات لكل منتج
        $products->getCollection()->transform(function ($product) {
            $product->average_rating = round($product->reviews->avg('rating') ?? 0, 1);
            $product->reviews_count  = $product->reviews->count();
            return $product;
        });

        return view('user.pages.products.index', compact('products', 'categories'));
    }


    public function show($id)
    {
        $product = Product::findOrFail($id);

        $interests = session('interested_categories', []);
        $categoryId = $product->category_id;

        $interests[$categoryId] = ($interests[$categoryId] ?? 0) + 1;
        session()->put('interested_categories', $interests);

        return view('User.ProductShow', compact('product'));
    }
}
