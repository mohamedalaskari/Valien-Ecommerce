<?php

namespace App\Http\Controllers\Admin\Dashboard\Coupon;

use App\DataTables\Admin\Coupon\CouponDataTable;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{

    public function index(CouponDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.coupon.index');
    }


    public function create()
    {
        return view('admin.dashboard.coupon.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'         => 'required|string|max:50|unique:coupons,code',
            'type'         => 'required|in:percent,fixed',
            'value'        => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit'  => 'nullable|integer|min:1',
            'expire_at'    => 'nullable|date|after:now',
        ]);

        Coupon::create([
            'code'         => strtoupper($request->code),
            'type'         => $request->type,
            'value'        => $request->value,
            'min_purchase' => $request->min_purchase,
            'max_discount' => $request->max_discount,
            'usage_limit'  => $request->usage_limit,
            'expire_at'    => $request->expire_at,
        ]);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'تم إضافة الكوبون بنجاح');
    }


    public function edit($coupon)
    {
        $coupon = Coupon::findOrFail($coupon);

        return view('admin.dashboard.coupon.edit', compact('coupon'));
    }


    public function update(Request $request, $coupon)
    {
        $coupon = Coupon::findOrFail($coupon);

        $request->validate([
            'code'         => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'type'         => 'required|in:percent,fixed',
            'value'        => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit'  => 'nullable|integer|min:1',
            'expire_at'    => 'nullable|date',
        ]);

        $coupon->update([
            'code'         => strtoupper($request->code),
            'type'         => $request->type,
            'value'        => $request->value,
            'min_purchase' => $request->min_purchase,
            'max_discount' => $request->max_discount,
            'usage_limit'  => $request->usage_limit,
            'expire_at'    => $request->expire_at,
        ]);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'تم تعديل الكوبون بنجاح');
    }


    public function destroy($coupon)
    {
        $coupon = Coupon::findOrFail($coupon);
        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الكوبون بنجاح',
        ]);
    }
}
