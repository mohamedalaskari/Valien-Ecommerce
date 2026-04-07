<?php

namespace App\Http\Controllers\Admin\Dashboard\OrderCharges;

use App\Http\Controllers\Controller;
use App\Models\OrderCharges;
use Illuminate\Http\Request;

use function Symfony\Component\String\s;

class OrderChargesController extends Controller
{
    public function index()
    {
        $orderCharges = OrderCharges::first();

        if (!$orderCharges) {
            $orderCharges = new OrderCharges();
            $orderCharges->tax = 0;
            $orderCharges->shipping = 0;
            $orderCharges->shipping_tomorrow = 0;
            $orderCharges->save();
        }

        return view('admin.dashboard.OrderCharges.index', compact('orderCharges'))->witherror(session('error'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tax' => 'required|numeric|min:0|max:100',
            'shipping' => 'required|numeric|min:0',
            'shipping_tomorrow' => 'required|numeric|min:0',
        ]);

        $orderCharges = OrderCharges::first();

        if (!$orderCharges) {
            $orderCharges = new OrderCharges();
        }

        $orderCharges->tax = $request->input('tax', 0);
        $orderCharges->shipping = $request->input('shipping', 0);
        $orderCharges->shipping_tomorrow = $request->input('shipping_tomorrow', 0);
        $orderCharges->save();

        return redirect()->back()->with('success', 'Order charges updated successfully.');
    }
}
