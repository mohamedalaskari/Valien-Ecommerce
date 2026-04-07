<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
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

public function applyCoupon(Request $request)
{
    try {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $coupon = Coupon::where('code', $request->code)
            ->where(function ($q) {
                $q->whereNull('expire_at')
                  ->orWhere('expire_at', '>=', now());
            })
            ->first();

        if (! $coupon) {
            return response()->json([
                'success' => false,
                'message' => __('Invalid or expired coupon.'),
            ], 404);
        }

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => __('Your cart is empty.'),
            ], 400);
        }

        $subtotal = 0;

        foreach ($cartItems as $item) {
            if (!$item->product) {
                $item->delete();
                continue;
            }

            $subtotal += $item->product->price * $item->quantity;
        }

        if ($subtotal <= 0) {
            return response()->json([
                'success' => false,
                'message' => __('Your cart is empty.'),
            ], 400);
        }

        // تحقق من الحد الأدنى
        if ($coupon->min_purchase && $subtotal < $coupon->min_purchase) {
            return response()->json([
                'success' => false,
                'message' => __('Order total is less than coupon minimum.'),
            ], 400);
        }

        // حساب الخصم
        $discount = ($coupon->type === 'percent')
            ? $subtotal * ($coupon->value / 100)
            : $coupon->value;

        if ($coupon->max_discount && $discount > $coupon->max_discount) {
            $discount = $coupon->max_discount;
        }

        $discount = round($discount, 2);

        session([
            'cart_coupon' => [
                'code'     => $coupon->code,
                'type'     => $coupon->type,
                'value'    => $coupon->value,
                'discount' => $discount,
            ],
        ]);

        $totals = $this->calculateCartTotals($cartItems);

        return response()->json([
            'success' => true,
            'message' => __('Coupon applied successfully.'),
            'totals'  => [
                'subtotal' => number_format($totals['subtotal'], 2),
                'discount' => number_format($totals['discount'], 2),
                'delivery' => number_format($totals['delivery'], 2),
                'tax'      => number_format($totals['tax'], 2),
                'total'    => number_format($totals['total'], 2),
            ],
        ]);

    } catch (\Throwable $e) {

        \Log::error('Coupon error: '.$e->getMessage());

        return response()->json([
            'success' => false,
            'message' => __('An error occurred, please try again'),
        ], 500);
    }
}

}
