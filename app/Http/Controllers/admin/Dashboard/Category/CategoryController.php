<?php

namespace App\Http\Controllers\admin\Dashboard\Category;

use App\DataTables\Admin\Category\CategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(CategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Category.index');
    }

    public function create()
    {
        return view('admin.dashboard.Category.create');
    }

   public function store(Request $request)
{
     $request->validate([
        'name' => 'required|string|max:255',
        'color1' => 'required|string',
        'color2' => 'required|string',
        'opacity' => 'required|min:0|max:100',
         'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

     $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
    }

     Category::create([
        'name' => $request->name,
        'slug' => Str::slug($request->name),
        'color1' => $request->color1,
        'color2' => $request->color2,
        'opacity' => $request->opacity,
        'is_active' => $request->is_active ?? 0,
        'image' => $imagePath,
    ]);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category created successfully.');
}

    public function edit($id)
    {
         $category = Category::findOrFail($id);
        return view('admin.dashboard.Category.edit', compact('category'));
    }

   public function update(Request $request,$category)
{
    $category = Category::where('id' , $category)->first();
    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        'color1' => 'required|string',
        'color2' => 'required|string',
        'opacity' => 'required|min:0|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);
     // Handle image upload if new image provided
    $imagePath = $category->image; // Keep existing image
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $imagePath = $request->file('image')->store('categories', 'public');
    }

    $category->update([
        'name' => $request->name,
        'slug' => Str::slug($request->name),
        'color1' => $request->color1,
        'color2' => $request->color2,
        'opacity' => $request->opacity,
        'is_active' => $request->is_active ?? 0,
        'image' => $imagePath,
    ]);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category updated successfully.');
}


    public function destroy($id)
    {
         $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الفئة'
        ]);
    }
}
