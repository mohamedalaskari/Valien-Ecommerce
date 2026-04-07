<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\OrderCharges;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CartController extends Controller
{
    protected function calculateCartTotals($cartItems): array
    {
        $subtotal = 0;

        foreach ($cartItems as $item) {

            if (!$item->product) {
                $item->delete();
                continue;
            }

            $subtotal += $item->product->price * $item->quantity;
        }

        $delivery = 29.99;

        $couponData = session('cart_coupon');
        $discount   = $couponData['discount'] ?? 0;

        $taxable = max($subtotal - $discount + $delivery, 0);

        $tax = round($taxable * 0.02, 2);

        $total = round($taxable + $tax, 2);

        return compact('subtotal', 'delivery', 'discount', 'tax', 'total', 'couponData');
    }


    public function index()
    {
        $userId = Auth::id();

        $cartItems = Cart::with('product.brand')
            ->where('user_id', $userId)
            ->get();

        $cartItems->each(function ($item) {
            $item->display_image = $this->getProductImageByColor(
                $item->product,
                $item->selected_color
            );
        });

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->final_price * $item->quantity;
        });

        $couponData = session('coupon', []);
        $discount   = $couponData['discount'] ?? 0;

        $charges = OrderCharges::latest()->first();

        $delivery = $charges->shipping ?? 0;

        // tax stored as percentage (example: 14)
        $taxPercentage = $charges->tax ?? 0;
        $tax = ($subtotal - $discount) * ($taxPercentage / 100);

        $total = $subtotal - $discount + $delivery + $tax;

        return view('user.pages.cart.index', compact(
            'cartItems',
            'subtotal',
            'discount',
            'delivery',
            'tax',
            'total',
            'couponData'
        ));
    }
    /**
     * ✅ دالة للحصول على الصورة حسب اللون
     */
    private function getProductImageByColor($product, $selectedColor)
    {
        $defaultImage = 'img/userHome/default-img.png';

        $images = [];
        if (is_string($product->images) && !empty(trim($product->images))) {
            $decoded = json_decode($product->images, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $images = $decoded;
            }
        } elseif (is_array($product->images)) {
            $images = $product->images;
        }

        if (empty($images)) {
            return asset($defaultImage);
        }

        if ($selectedColor && isset($images[$selectedColor]) && !empty($images[$selectedColor])) {
            return Storage::url($images[$selectedColor][0]);
        }

        $firstColor = array_key_first($images);
        if ($firstColor && !empty($images[$firstColor])) {
            return Storage::url($images[$firstColor][0]);
        }

        // Last resort: default image
        return asset($defaultImage);
    }




    public function update(Request $request)
    {
        $request->validate([
            'cart_id'  => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();

        $cartItem = Cart::with('product')
            ->where('id', $request->cart_id)
            ->where('user_id', $userId)
            ->first();

        if (! $cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found',
            ], 404);
        }

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        $totals       = $this->calculateCartTotals($cartItems);
        $itemSubtotal = $cartItem->product->price * $cartItem->quantity;

        return response()->json([
            'success' => true,
            'message' => 'Quantity updated successfully',
            'totals'  => [
                'cart_id'   => $cartItem->id,
                'item_total' => number_format($itemSubtotal, 2),
                'subtotal'  => number_format($totals['subtotal'], 2),
                'discount'  => number_format($totals['discount'], 2),
                'delivery'  => number_format($totals['delivery'], 2),
                'tax'       => number_format($totals['tax'], 2),
                'total'     => number_format($totals['total'], 2),
            ],
        ]);
    }




    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color' => 'nullable|string|max:10',
        ]);

        $userId = Auth::id();

        $cart = Cart::firstOrNew([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'selected_color' => $request->color,
        ]);

        $cart->quantity = $cart->exists ? $cart->quantity + 1 : 1;
        $cart->save();

        $message = 'تم إضافة المنتج للسلة بنجاح';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => Cart::where('user_id', $userId)->sum('quantity')
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $userId = Auth::id();

        $cartItem = Cart::with('product')
            ->where('id', $request->cart_id)
            ->where('user_id', $userId)
            ->first();

        if (! $cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found',
            ], 404);
        }

        $cartItem->forceDelete();

        // إعادة حساب الكارت كله
        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $delivery = $cartItems->count() > 0 ? 29.99 : 0;
        $discount = 0;
        $tax      = ($subtotal + $delivery - $discount) * 0.02;
        $total    = $subtotal + $delivery - $discount + $tax;

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart',
            'totals'  => [
                'subtotal' => number_format($subtotal, 2),
                'discount' => number_format($discount, 2),
                'delivery' => number_format($delivery, 2),
                'tax'      => number_format($tax, 2),
                'total'    => number_format($total, 2),
            ],
        ]);
    }

    public function clear()
    {
        $userId = Auth::id();

        Cart::where('user_id', $userId)->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully',
            'totals'  => [
                'subtotal' => number_format(0, 2),
                'discount' => number_format(0, 2),
                'delivery' => number_format(0, 2),
                'tax'      => number_format(0, 2),
                'total'    => number_format(0, 2),
            ],
        ]);
    }
}
