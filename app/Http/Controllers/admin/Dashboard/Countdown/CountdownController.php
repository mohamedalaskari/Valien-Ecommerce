<?php

namespace App\Http\Controllers\admin\Dashboard\Countdown;

use App\DataTables\Admin\Countdown\CountdownDataTable;
use App\Http\Controllers\Controller;
use App\Models\CountdownDeal;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountdownController extends Controller
{

    public function index(CountdownDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Countdown.index');
    }


    public function create()
    {
        $products = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard.Countdown.create', compact('products'));
    }

    /**
     * حفظ عرض جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_price' => 'required|numeric|min:0.01',
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
        ], [
            'product_id.required' => 'المنتج مطلوب',
            'product_id.exists' => 'المنتج غير موجود',
            'discount_price.required' => 'سعر العرض مطلوب',
            'discount_price.min' => 'سعر العرض يجب أن يكون أكبر من صفر',
            'start_at.required' => 'تاريخ البدء مطلوب',
            'start_at.after' => 'تاريخ البدء يجب أن يكون في المستقبل',
            'end_at.required' => 'تاريخ الانتهاء مطلوب',
            'end_at.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء',
        ]);

        // تحقق من عدم وجود عرض نشط لنفس المنتج
        $existingDeal = CountdownDeal::where('product_id', $request->product_id)
            ->where('start_at', '<=', now())
            ->where('end_at', '>', now())
            ->first();

        if ($existingDeal) {
            return back()->withErrors(['product_id' => 'يوجد عرض نشط بالفعل لهذا المنتج']);
        }

        CountdownDeal::create([
            'product_id' => $request->product_id,
            'discount_price' => $request->discount_price,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()
            ->route('admin.countdown_deals.index')
            ->with('success', 'تم إضافة العرض المحدود بنجاح');
    }

    /**
     * عرض صفحة تعديل العرض
     */
    public function edit($id)
    {
        $deal = CountdownDeal::with('product')->findOrFail($id);
        $products = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.dashboard.Countdown.edit', compact('deal', 'products'));
    }

    /**
     * تحديث بيانات العرض
     */
    public function update(Request $request, $id)
    {
        $deal = CountdownDeal::findOrFail($id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_price' => 'required|numeric|min:0.01',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ], [
            'product_id.required' => 'المنتج مطلوب',
            'discount_price.required' => 'سعر العرض مطلوب',
            'start_at.required' => 'تاريخ البدء مطلوب',
            'end_at.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء',
        ]);

        // تحقق من عدم تداخل العروض
        $overlappingDeal = CountdownDeal::where('id', '!=', $id)
            ->where('product_id', $request->product_id)
            ->where('start_at', '<=', $request->end_at)
            ->where('end_at', '>=', $request->start_at)
            ->first();

        if ($overlappingDeal) {
            return back()->withErrors(['product_id' => 'يوجد عرض آخر متداخل مع هذه الفترة الزمنية']);
        }

        $deal->update([
            'product_id' => $request->product_id,
            'discount_price' => $request->discount_price,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()
            ->route('admin.countdown_deals.index')
            ->with('success', 'تم تعديل العرض بنجاح');
    }


    public function destroy($id)
    {
        try {
            $deal = CountdownDeal::findOrFail($id);
            $deal->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف العرض بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ], 500);
        }
    }


    public function toggleStatus(Request $request, $id)
    {
        try {
            $deal = CountdownDeal::findOrFail($id);

            $deal->update(['is_active' => $request->is_active]);

            return response()->json([
                'success' => true,
                'message' => $request->is_active ? 'تم تفعيل العرض' : 'تم تعطيل العرض'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ'
            ], 500);
        }
    }
}
