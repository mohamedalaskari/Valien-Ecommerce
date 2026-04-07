<?php

namespace App\Http\Controllers\admin\Dashboard\SubCategory;

use App\DataTables\Admin\SubCategory\SubCategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubCategoryController extends Controller
{

    public function index(SubCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Subcategory.index');
    }


    public function create()
    {
        $categories = Category::where('is_active', 1)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard.Subcategory.create', compact('categories'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        Subcategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . uniqid(),
            'category_id' => $validated['category_id'],
            'is_active' => $validated['is_active'] ?? 1,
        ]);

        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'تم إضافة التصنيف الفرعي بنجاح');
    }


    public function edit($id)
    {
        $subcategory = Subcategory::with('category')->findOrFail($id);
        $categories = Category::where('is_active', 1)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard.Subcategory.edit', compact('subcategory', 'categories'));
    }


    public function update(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subcategories')->ignore($id)],
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        $subcategory->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'category_id' => $validated['category_id'],
            'is_active' => $validated['is_active'] ?? 1,
        ]);

        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'تم تحديث التصنيف الفرعي بنجاح');
    }


    public function destroy($id)
    {
        try {
            $subcategory = Subcategory::findOrFail($id);

            // تحقق من عدم وجود منتجات مرتبطة
            if ($subcategory->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف التصنيف الفرعي لأنه يحتوي على منتجات'
                ], 422);
            }

            $subcategory->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف التصنيف الفرعي بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ], 500);
        }
    }

    /**
     * تبديل حالة التصنيف الفرعي (اختياري)
     */
    public function toggleStatus($id)
    {
        try {
            $subcategory = Subcategory::findOrFail($id);
            $subcategory->update(['is_active' => !$subcategory->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'تم تغيير حالة التصنيف بنجاح',
                'is_active' => $subcategory->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تغيير الحالة'
            ], 500);
        }
    }
}
