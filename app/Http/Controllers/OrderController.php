<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function placed(Order $order)
    {
        $order->load(['address', 'items.product.brand', 'shipment', 'user']);

        // ✅ إضافة الصورة الصحيحة لكل عنصر حسب اللون
        $order->items->each(function ($item) {
            $item->display_image = $this->getProductImageByColor($item->product, $item->selected_color);
        });

        $brands = Brand::get();
        return view('User.Pages.Orderplaced.index', compact('order', 'brands'));
    }

    /**
     * ✅ دالة للحصول على الصورة حسب اللون
     */
    private function getProductImageByColor($product, $selectedColor)
    {
        $defaultImage = 'img/userHome/default-img.png';

        // Check if product exists
        if (!$product) {
            return asset($defaultImage);
        }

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

        // If no images
        if (empty($images)) {
            return asset($defaultImage);
        }

        // ✅ If color is selected and exists
        if ($selectedColor && isset($images[$selectedColor]) && !empty($images[$selectedColor])) {
            return Storage::url($images[$selectedColor][0]);
        }

        // ✅ Fallback: first available image
        $firstColor = array_key_first($images);
        if ($firstColor && !empty($images[$firstColor])) {
            return Storage::url($images[$firstColor][0]);
        }

        return asset($defaultImage);
    }
    public function setting()
    {
        $orders = Order::with([
            'items.product.brand', // ✅ جلب البراند
            'address',
            'receiver'
        ])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        // ✅ إضافة الصورة الصحيحة لكل OrderItem حسب اللون
        $orders->each(function ($order) {
            $order->items->each(function ($item) {
                $item->display_image = $this->getProductImageByColor($item->product, $item->selected_color);
            });
        });

        $inProgressOrders = $orders->whereIn('order_status', ['pending', 'processing', 'shipped']);
        $deliveredOrders = $orders->where('order_status', 'delivered');
        $cancelledOrders = $orders->where('order_status', 'cancelled');

        return view('user.pages.setting.order', compact(
            'orders',
            'inProgressOrders',
            'deliveredOrders',
            'cancelledOrders'
        ));
    }





    public function show($id)
    {
        
        $order = Order::with([
            'items.product.brand',
            'address',
            'receiver',
            'coupon',
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // ✅ إضافة الصورة الصحيحة لكل OrderItem حسب اللون المختار
        $order->items->each(function ($item) {
            $item->display_image = $this->getProductImageByColor($item->product, $item->selected_color);
        });

        return view('user.pages.setting.order-details', compact('order'));
    }
}
