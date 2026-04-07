<?php

namespace App\Http\Controllers\Admin\Dashboard\Brand;

use App\DataTables\Admin\Brand\BrandDataTable;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index(BrandDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Brand.index');
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.dashboard.Brand.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'logo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'boolean'
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'logo' => $logoPath,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'تم إضافة البراند بنجاح.');
    }

    public function edit($id)
    {
        $brand = Brand::with('category')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();

        return view('admin.dashboard.Brand.edit', compact('brand', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $id,
            'category_id' => 'required|exists:categories,id',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'boolean'
        ]);

        $logoPath = $brand->logo;
        if ($request->hasFile('logo')) {
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }

            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        $brand->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'logo' => $logoPath,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'تم تعديل البراند بنجاح.');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف البراند بنجاح'
        ]);
    }
}
