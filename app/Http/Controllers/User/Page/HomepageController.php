<?php

namespace App\Http\Controllers\User\Page;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class HomepageController extends Controller
{
    private const CATEGORIES_LIMIT = 6;
    private const TOP_PRODUCTS_PER_CATEGORY = 10;
    private const BEST_OFFERS_LIMIT = 4;
    private const BEST_GOODS_LIMIT = 4;
    private const DEALS_LIMIT = 8;

    public function index(Request $request)
    {
        $brands = $this->getActiveBrands();
        $categories = $this->getCategoriesWithTopProducts();

        [$filterType, $filterId] = $this->parseFilter($request->get('filter'));

        $user = Auth::user();
        $interests = session('interested_categories', []);

        // كل section له data منفصلة تماماً
        $bestOffers = $this->getBestOffers($user, $interests, null, null);
        $bestGoods = $this->getBestGoods($user, $interests, null, null);
        $deals = $this->getDeals($user, $interests, $filterType, $filterId);

        return view('User.HomePage', compact(
            'brands',
            'categories',
            'bestOffers',
            'bestGoods',
            'deals',
            'filterType',
            'filterId'
        ));
    }

    /**
     * Filter Best Offers Section (مستقل تماماً)
     */
    public function filterBestOffers(Request $request)
    {
        try {
            $filter = $request->input('filter');
            $user = Auth::user();
            $interests = session('interested_categories', []);

            [$filterType, $filterId] = $this->parseFilter($filter === 'all' ? null : $filter);

            $bestOffers = $this->getBestOffers($user, $interests, $filterType, $filterId);

            $productsHtml = '';
            foreach ($bestOffers as $product) {
                $productsHtml .= view('components.product-card', [
                    'product' => $product,
                    'route1' => route('cart.store'),
                    'route2' => route('wishlist.toggle')
                ])->render();
            }

            return response()->json([
                'success' => true,
                'html' => $productsHtml,
                'count' => $bestOffers->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Filter Best Offers Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحميل المنتجات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Filter Best Goods Section (مستقل تماماً)
     */
    public function filterBestGoods(Request $request)
    {
        try {
            $filter = $request->input('filter');
            $user = Auth::user();
            $interests = session('interested_categories', []);

            [$filterType, $filterId] = $this->parseFilter($filter === 'all' ? null : $filter);

            $bestGoods = $this->getBestGoods($user, $interests, $filterType, $filterId);

            $productsHtml = '';
            foreach ($bestGoods as $product) {
                $productsHtml .= view('components.product-card', [
                    'product' => $product,
                    'route1' => route('cart.store'),
                    'route2' => route('wishlist.toggle')
                ])->render();
            }

            return response()->json([
                'success' => true,
                'html' => $productsHtml,
                'count' => $bestGoods->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Filter Best Goods Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحميل المنتجات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Filter Deals Section (مستقل تماماً)
     */
    public function filterDeals(Request $request)
    {
        try {
            $filter = $request->input('filter');
            $user = Auth::user();
            $interests = session('interested_categories', []);

            [$filterType, $filterId] = $this->parseFilter($filter === 'all' ? null : $filter);

            $deals = $this->getDeals($user, $interests, $filterType, $filterId);

            $productsHtml = '';
            foreach ($deals as $product) {
                $productsHtml .= view('components.product-card', [
                    'product' => $product,
                    'route1' => route('cart.store'),
                    'route2' => route('wishlist.toggle')
                ])->render();
            }

            return response()->json([
                'success' => true,
                'html' => $productsHtml,
                'count' => $deals->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Filter Deals Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحميل المنتجات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ==================== Private Helper Methods ====================

    private function getActiveBrands(): Collection
    {
        return Brand::where('is_active', true)->get();
    }

    private function getCategoriesWithTopProducts(): Collection
    {
        $categories = Category::where('is_active', true)
            ->orderBy('id')
            ->limit(self::CATEGORIES_LIMIT)
            ->get();

        $categories->each(function ($category) {
            $category->top_products = $this->getTopProductsByCategory($category->id);
        });

        return $categories;
    }

    private function getTopProductsByCategory(int $categoryId): Collection
    {
        return Product::where('status', 'active')
            ->whereHas('subcategory', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->select('products.*', DB::raw('COALESCE(SUM(order_items.quantity), 0) as total_sold'))
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->orderByDesc('products.id')
            ->limit(self::TOP_PRODUCTS_PER_CATEGORY)
            ->get();
    }

    private function parseFilter(?string $rawFilter): array
    {
        if (!$rawFilter || !is_string($rawFilter)) {
            return [null, null];
        }

        if (str_starts_with($rawFilter, 'cat-')) {
            return ['category', (int) str_replace('cat-', '', $rawFilter)];
        }

        if (str_starts_with($rawFilter, 'sub-')) {
            return ['subcategory', (int) str_replace('sub-', '', $rawFilter)];
        }

        return [null, null];
    }

    // ==================== Best Offers Section ====================

    private function getBestOffers($user, array $interests, ?string $filterType, ?int $filterId): Collection
    {
        $bestOffers = collect();

        if (!empty($interests)) {
            $personalizedOffers = $this->getPersonalizedBestOffers($interests, $filterType, $filterId, self::BEST_OFFERS_LIMIT);
            $bestOffers = $bestOffers->merge($personalizedOffers);
        }

        $remaining = self::BEST_OFFERS_LIMIT - $bestOffers->count();
        if ($remaining > 0 && $user) {
            $wishlistOffers = $this->getWishlistBestOffers($user, $filterType, $filterId, $bestOffers->pluck('id'));
            $bestOffers = $bestOffers->merge($wishlistOffers->take($remaining));
        }

        $remaining = self::BEST_OFFERS_LIMIT - $bestOffers->count();
        if ($remaining > 0) {
            $fallbackOffers = $this->getFallbackBestOffers($filterType, $filterId, $bestOffers->pluck('id'), $remaining);
            $bestOffers = $bestOffers->merge($fallbackOffers);
        }

        return $bestOffers;
    }

    private function getPersonalizedBestOffers(array $interests, ?string $filterType, ?int $filterId, int $limit): Collection
    {
        arsort($interests);
        $interestedCategoryIds = array_keys($interests);

        $query = $this->buildProductQuery()
            ->whereHas('subcategory', function ($q) use ($interestedCategoryIds) {
                $q->whereIn('category_id', $interestedCategoryIds);
            })
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count');

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    private function getWishlistBestOffers($user, ?string $filterType, ?int $filterId, Collection $excludeIds): Collection
    {
        return Wishlist::with([
            'product.reviews',
            'product' => function ($q) use ($user, $filterType, $filterId) {
                $q->withExists(['wishlists as is_wished' => function ($q2) use ($user) {
                    $q2->where('user_id', $user->id);
                }]);

                $this->applyFilter($q, $filterType, $filterId);
            }
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->pluck('product')
            ->filter()
            ->whereNotIn('id', $excludeIds);
    }

    private function getFallbackBestOffers(?string $filterType, ?int $filterId, Collection $excludeIds, int $limit): Collection
    {
        $query = $this->buildProductQuery()
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->whereNotIn('id', $excludeIds);

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    // ==================== Best Goods Section ====================

    private function getBestGoods($user, array $interests, ?string $filterType, ?int $filterId): Collection
    {
        $bestGoods = collect();

        if (!empty($interests)) {
            $personalizedGoods = $this->getPersonalizedBestGoods($interests, $filterType, $filterId, self::BEST_GOODS_LIMIT);
            $bestGoods = $bestGoods->merge($personalizedGoods);
        }

        $remaining = self::BEST_GOODS_LIMIT - $bestGoods->count();
        if ($remaining > 0 && $user) {
            $wishlistGoods = $this->getWishlistBestGoods($user, $filterType, $filterId, $bestGoods->pluck('id'));
            $bestGoods = $bestGoods->merge($wishlistGoods->take($remaining));
        }

        $remaining = self::BEST_GOODS_LIMIT - $bestGoods->count();
        if ($remaining > 0) {
            $fallbackGoods = $this->getFallbackBestGoods($filterType, $filterId, $bestGoods->pluck('id'), $remaining);
            $bestGoods = $bestGoods->merge($fallbackGoods);
        }

        return $bestGoods;
    }

    private function getPersonalizedBestGoods(array $interests, ?string $filterType, ?int $filterId, int $limit): Collection
    {
        arsort($interests);
        $interestedCategoryIds = array_keys($interests);

        $query = $this->buildProductQuery()
            ->whereHas('subcategory', function ($q) use ($interestedCategoryIds) {
                $q->whereIn('category_id', $interestedCategoryIds);
            })
            ->orderByDesc('created_at');

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    private function getWishlistBestGoods($user, ?string $filterType, ?int $filterId, Collection $excludeIds): Collection
    {
        return Wishlist::with([
            'product.reviews',
            'product' => function ($q) use ($user, $filterType, $filterId) {
                $q->withExists(['wishlists as is_wished' => function ($q2) use ($user) {
                    $q2->where('user_id', $user->id);
                }]);

                $this->applyFilter($q, $filterType, $filterId);
            }
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->pluck('product')
            ->filter()
            ->whereNotIn('id', $excludeIds);
    }

    private function getFallbackBestGoods(?string $filterType, ?int $filterId, Collection $excludeIds, int $limit): Collection
    {
        $query = $this->buildProductQuery()
            ->orderByDesc('created_at')
            ->whereNotIn('id', $excludeIds);

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    // ==================== Deals Section ====================

    private function getDeals($user, array $interests, ?string $filterType, ?int $filterId): Collection
    {
        $deals = collect();

        if (!empty($interests)) {
            $personalizedDeals = $this->getPersonalizedDeals($interests, $filterType, $filterId, self::DEALS_LIMIT);
            $deals = $deals->merge($personalizedDeals);
        }

        $remaining = self::DEALS_LIMIT - $deals->count();
        if ($remaining > 0 && $user) {
            $wishlistDeals = $this->getWishlistDeals($user, $filterType, $filterId, $deals->pluck('id'));
            $deals = $deals->merge($wishlistDeals->take($remaining));
        }

        $remaining = self::DEALS_LIMIT - $deals->count();
        if ($remaining > 0) {
            $fallbackDeals = $this->getFallbackDeals($filterType, $filterId, $deals->pluck('id'), $remaining);
            $deals = $deals->merge($fallbackDeals);
        }

        return $deals;
    }

    private function getPersonalizedDeals(array $interests, ?string $filterType, ?int $filterId, int $limit): Collection
    {
        arsort($interests);
        $interestedCategoryIds = array_keys($interests);

        $query = Product::where('status', 'active')
            ->whereNotNull('discount_price')
            ->whereHas('subcategory', function ($q) use ($interestedCategoryIds) {
                $q->whereIn('category_id', $interestedCategoryIds);
            })
            ->orderByRaw('(price - discount_price) DESC');

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    private function getWishlistDeals($user, ?string $filterType, ?int $filterId, Collection $excludeIds): Collection
    {
        return Wishlist::with([
            'product.reviews',
            'product' => function ($q) use ($user, $filterType, $filterId) {
                $q->where('status', 'active')
                    ->whereNotNull('discount_price')
                    ->withExists(['wishlists as is_wished' => function ($q2) use ($user) {
                        $q2->where('user_id', $user->id);
                    }]);

                $this->applyFilter($q, $filterType, $filterId);
            }
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->pluck('product')
            ->filter()
            ->whereNotIn('id', $excludeIds);
    }

    private function getFallbackDeals(?string $filterType, ?int $filterId, Collection $excludeIds, int $limit): Collection
    {
        $query = Product::where('status', 'active')
            ->whereNotNull('discount_price')
            ->whereNotIn('id', $excludeIds)
            ->orderByRaw('(price - discount_price) DESC');

        $this->applyFilter($query, $filterType, $filterId);

        return $query->take($limit)->get();
    }

    // ==================== Shared Utility Methods ====================

    private function buildProductQuery(): EloquentBuilder
    {
        $user = Auth::user();

        return Product::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withExists(['wishlists as is_wished' => function ($q) use ($user) {
                $q->where('user_id', $user?->id);
            }])
            ->where('status', 'active');
    }



    private function applyFilter(Builder|Relation $query, ?string $filterType, ?int $filterId): void
    {
        if ($filterType === 'category' && $filterId) {
            $query->whereHas('subcategory', function ($q) use ($filterId) {
                $q->where('category_id', $filterId);
            });
        } elseif ($filterType === 'subcategory' && $filterId) {
            $query->where('subcategory_id', $filterId);
        }
    }
}
