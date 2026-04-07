<?php

namespace App\Http\Controllers\User\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderCharges;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user();

        $addressId = $request->query('address_id');

        $defaultAddress = $user->addresses()
            ->when($addressId, function ($q) use ($addressId) {
                return $q->where('id', $addressId);
            })
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->first();

        $userId = Auth::id();

        $cartItems = Cart::with('product.brand')
            ->where('user_id', $userId)
            ->whereHas('product')
            ->get();

        Cart::where('user_id', $userId)
            ->whereDoesntHave('product')
            ->delete();

        $cartItems->each(function ($item) {
            $item->display_image = $this->getProductImageByColor(
                $item->product,
                $item->selected_color
            );
        });

        $subtotal = 0;
        foreach ($cartItems as $item) {
            if (!$item->product) {
                continue;
            }

            $price = $item->product->discount_price ?? $item->product->price;
            $subtotal += $price * $item->quantity;
        }


        $couponData = session('cart_coupon');
        $discount   = $couponData['discount'] ?? 0;


        $charges = OrderCharges::latest()->first();

        $deliveryStandard  = $charges->shipping ?? 0;
        $deliveryTomorrow  = $charges->shipping_tomorrow ?? 0;
        $taxPercentage     = $charges->tax ?? 0;

        $delivery = $deliveryStandard;

        $taxBase = max($subtotal - $discount, 0);
        $tax     = round($taxBase * ($taxPercentage / 100), 2);

        $total = round($taxBase + $tax + $delivery, 2);

        $expressExtraCharge = $deliveryTomorrow - $deliveryStandard;

        return view('User.Pages.Checkout.index', compact(
            'defaultAddress',
            'cartItems',
            'subtotal',
            'delivery',
            'discount',
            'tax',
            'total',
            'couponData',
            'deliveryStandard',
            'deliveryTomorrow',
            'expressExtraCharge'
        ));
    }



    private function getProductImageByColor($product, $selectedColor)
    {
        $defaultImage = 'img/userHome/default-img.png';

        // Parse images JSON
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

        return asset($defaultImage);
    }




    public function store(StoreOrderRequest $request)
    {
        Log::info($request);
        $user = $request->user();


        $addressId = $request->query('address_id');
        $defaultAddress = $user->addresses()
            ->when($addressId, function ($q) use ($addressId) {
                return $q->where('id', $addressId);
            })
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->first();

        // Cart items
        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->whereHas('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Calculate totals
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $delivery = 29.99;
        $couponData = session('cart_coupon');
        if ($couponData) {

            $couponid = Coupon::where('code', $couponData['code'] ?? null)->first()->id;
        }
        $discount = $couponData['discount'] ?? 0;

        $taxable = max($subtotal - $discount + $delivery, 0);
        $tax = round($taxable * 0.02, 2);
        $total = round($taxable + $tax, 2);

        $paymentMethod = $request->input('payment_method', 'card');


        $order = Order::create([
            'user_id' => $user->id,
            'coupon_id' => $couponid ?? null,
            'subtotal' => $subtotal,
            'total' => $total,
            'payment_method' => $paymentMethod,
            'address_id' => $defaultAddress->id,
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'selected_color' => $item->selected_color,
            ]);
        }

        // Receiver
        $receiverType = $request->input('receiver_type');
        $order->receiver()->create([
            'user_id' => $user->id,
            'type' => $receiverType,
            'name' => $receiverType === 'self' ? $user->name : $request->input('receiver_name'),
            'phone' => $receiverType === 'self' ? $user->phone : $request->input('receiver_phone'),
            'leave_at_door' => (bool) $request->input('leave_at_door', false),
            'delivery_notes' => $request->input('delivery_notes'),
        ]);

        // Clear cart
        Cart::where('user_id', $user->id)->delete();
        session()->forget('cart_coupon');

        return match ($paymentMethod) {
            'card' => redirect()->route('paymob.token', ['order' => $order->id]),
            'wallet' => redirect()->route('paymob.pay.cash', ['order' => $order->id]),
            default => redirect()->route('orders.placed', $order)
                ->with('success', 'Order placed successfully.')
        };
    }



    public function updatePhone(Request $request)
    {
        try {
            $request->validate([
                'phone' => ['required', 'string', 'max:20'],
            ]);

            $user = $request->user();

            $user->update([
                'phone' => $request->phone,
            ]);

            return response()->json([
                'status' => 'ok',
                'phone'  => $user->phone,
                'name'   => $user->name,
            ]);
        } catch (\Throwable $e) {
            \Log::error('UPDATE PHONE ERROR', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
