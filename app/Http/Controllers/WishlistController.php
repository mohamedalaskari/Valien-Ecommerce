<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WishlistController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return response()->json([
                'redirect' => route('login')
            ], 401);
        }

        $userId = auth()->id();

        $wishlistIds = Wishlist::where('user_id', $userId)
            ->pluck('product_id')
            ->toArray();

        $products = Product::whereIn('id', $wishlistIds)
            ->where('status', 'active')
            ->get()
            ->each(fn($p) => $p->is_wished = true);

        $topProductsToday = Product::query()
            ->select('products.*')
            ->selectRaw('
                COALESCE(SUM(order_items.quantity), 0) as total_sold,
                COALESCE(AVG(reviews.rating), 0)        as avg_rating,
                COUNT(reviews.id)                       as reviews_count
            ')
            ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('reviews', 'reviews.product_id', '=', 'products.id')
            ->where('products.status', 'active')
            ->whereDate('orders.created_at', today())
            ->where('orders.order_status', 'delivered')
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->orderByDesc('avg_rating')
            ->limit(4)
            ->get()
            ->each(function ($product) use ($wishlistIds) {
                $product->is_wished = in_array($product->id, $wishlistIds);
            });

        return view('user.pages.wishlist.index', compact('products', 'topProductsToday'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = auth()->id();

        try {
            $existing = Wishlist::where('user_id', $userId)
                ->where('product_id', $request->product_id)
                ->first();

            if ($existing) {
                $existing->delete();
                $status  = 'removed';
                $message = 'تم إزالة المنتج من المفضلة';
            } else {
                Wishlist::create([
                    'user_id'    => $userId,
                    'product_id' => $request->product_id,
                ]);
                $status  = 'added';
                $message = 'تم إضافة المنتج للمفضلة';
            }

            // لو AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'status'  => $status,
                    'message' => $message
                ]);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ غير متوقع'
                ], 500);
            }

            return back()->with('error', 'حدث خطأ غير متوقع');
        }
    }

    /**
     * توليد رابط المشاركة للـ Wishlist
     */
    public function generateShareLink(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $user = auth()->user();

        if (!$user->wishlist_share_token) {
            $user->wishlist_share_token = Str::random(32);
            $user->wishlist_share_token_generated_at = now();
            $user->save();
        }

        $shareUrl = route('wishlist.shared', [
            'token' => $user->wishlist_share_token,
            'locale' => app()->getLocale()
        ]);

        return response()->json([
            'success' => true,
            'share_url' => $shareUrl,
            'message' => 'تم إنشاء رابط المشاركة بنجاح'
        ]);
    }

    /**
     * عرض الـ Wishlist المشاركة (Public)
     */
    public function viewShared($token)
    {
        // البحث عن المستخدم بالـ token
        $user = User::where('wishlist_share_token', $token)->first();

        if (!$user) {
            abort(404, 'هذا الرابط غير صحيح أو منتهي الصلاحية');
        }

        // جلب IDs المنتجات في المفضلة
        $wishlistIds = Wishlist::where('user_id', $user->id)
            ->pluck('product_id')
            ->toArray();

        // جلب المنتجات
        $products = Product::whereIn('id', $wishlistIds)
            ->where('status', 'active')
            ->get();

        // إضافة is_wished للمنتجات
        if (auth()->check()) {
            $currentUserWishlistIds = Wishlist::where('user_id', auth()->id())
                ->pluck('product_id')
                ->toArray();

            $products->each(function ($product) use ($currentUserWishlistIds) {
                $product->is_wished = in_array($product->id, $currentUserWishlistIds);
            });
        } else {
            $products->each(fn($p) => $p->is_wished = false);
        }

        // أفضل منتجات اليوم
        $topProductsToday = Product::query()
            ->select('products.*')
            ->selectRaw('
                COALESCE(SUM(order_items.quantity), 0) as total_sold,
                COALESCE(AVG(reviews.rating), 0)        as avg_rating,
                COUNT(reviews.id)                       as reviews_count
            ')
            ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('reviews', 'reviews.product_id', '=', 'products.id')
            ->where('products.status', 'active')
            ->whereDate('orders.created_at', today())
            ->where('orders.order_status', 'delivered')
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->orderByDesc('avg_rating')
            ->limit(4)
            ->get();

        if (auth()->check()) {
            $topProductsToday->each(function ($product) use ($currentUserWishlistIds) {
                $product->is_wished = in_array($product->id, $currentUserWishlistIds ?? []);
            });
        } else {
            $topProductsToday->each(fn($p) => $p->is_wished = false);
        }

        return view('user.pages.wishlist.shared', compact('products', 'topProductsToday', 'user'));
    }
}
