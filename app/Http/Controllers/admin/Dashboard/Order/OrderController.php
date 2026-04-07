<?php

namespace App\Http\Controllers\Admin\Dashboard\Order;

use App\DataTables\Admin\Order\OrderDataTable;
use App\Http\Controllers\Controller;
use App\Models\Order;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;

class OrderController extends Controller
{

    public function index(OrderDataTable $dataTable)
    {
        // جلب الإحصائيات
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('order_status', 'pending')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'delivered' => Order::where('order_status', 'delivered')->count(),
        ];

        return $dataTable->render('admin.dashboard.order.index', compact('stats'));
    }


    public function show($id)
    {
        $order = Order::with([
            'user',
            'address',
            'coupon',
            'items.product',
            'transactions'
        ])->findOrFail($id);


        foreach ($order->items as $item) {
            $item->product_image = $this->getProductImageByColor(
                $item->product,
                $item->color ?? null
            );
        }

        return view('admin.dashboard.order.show', compact('order'));
    }


    private function getProductImageByColor($product, $selectedColor)
    {
        $defaultImage = 'img/userHome/default-img.png';

        if (!$product) {
            return asset($defaultImage);
        }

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

public function update_status(Request $request, $id)
{
    $request->validate([
        'order_status' => 'required|in:processing,cancelled,returned'
    ], [
        'order_status.required' => 'يجب اختيار حالة الطلب',
        'order_status.in' => 'حالة الطلب غير صحيحة'
    ]);

    try {
        $order = Order::findOrFail($id);

        $oldStatus = $order->order_status;

        $order->order_status = $request->order_status;
        $order->save();

        $statusMessages = [
            'processing' => 'تم تحويل الطلب إلى قيد التجهيز بنجاح',
            'cancelled' => 'تم إلغاء الطلب بنجاح',
            'returned' => 'تم تحويل الطلب إلى مرتجع بنجاح'
        ];

        $message = $statusMessages[$request->order_status] ?? 'تم تحديث حالة الطلب بنجاح';



        return redirect()->back()->with('success', $message);

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'حدث خطأ أثناء تحديث حالة الطلب: ' . $e->getMessage());
    }
}



}
