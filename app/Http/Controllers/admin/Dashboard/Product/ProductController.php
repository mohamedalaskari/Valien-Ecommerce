<?php

namespace App\Http\Controllers\admin\Dashboard\Product;

use App\DataTables\Admin\Product\ProductDataTable;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Subcategory;  // ✅ إزالة Category
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use function Symfony\Component\String\s;

class ProductController extends Controller
{
    /**
     * عرض قائمة المنتجات
     */
    public function index(ProductDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Product.index');
    }

    /**
     * عرض صفحة إضافة منتج جديد
     */
    public function create()
    {
        $subcategories = Subcategory::whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard.Product.create', compact('subcategories', 'brands'))->withErrors([session('errors')]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lte:price',
            'stock' => 'required|integer|min:0',
            // ✅ إزالة category_id، subcategory_id مطلوب الآن
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'status' => 'required|in:active,inactive',

            'colors' => 'required|array|min:1',
            'colors.*.color' => 'required|string|max:7',
            'colors.*.image_count' => 'required|integer|min:1|max:20',

            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',

            // ✅ validation الفيديو الجديد
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400', // 100MB max
        ]);

        // تجهيز الصور حسب اللون
        $imagesByColor = $this->handleImagesByColor($request);

        // حماية إضافية
        if (empty($imagesByColor)) {
            return back()
                ->withErrors(['images' => 'حدث خطأ أثناء رفع الصور'])
                ->withInput();
        }

        // ✅ البيانات الأساسية للمنتج (بدون category_id)
        $productData = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . uniqid(),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'stock' => $validated['stock'],
            'subcategory_id' => $validated['subcategory_id'],  // ✅ مطلوب الآن
            'brand_id' => $validated['brand_id'] ?? null,
            'status' => $validated['status'],
            'images' => $imagesByColor,
        ];

        // ✅ إضافة الفيديو لو موجود
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('products/videos', 'public');
            $productData['video'] = $videoPath;
        }

        // إنشاء المنتج
        Product::create($productData);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    /**
     * عرض صفحة تعديل المنتج
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // ✅ إزالة categories، الاحتفاظ بـ subcategories فقط
        $subcategories = Subcategory::whereNull('deleted_at')->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->whereNull('deleted_at')->get();

        return view('admin.dashboard.Product.edit', compact('product', 'subcategories', 'brands'))->withErrors([session('errors')]);
    }

    /**
     * تحديث المنتج ✅ محدث مع الفيديو
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($id)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lte:price',
            'stock' => 'required|integer|min:0',
            // ✅ إزالة category_id، subcategory_id مطلوب الآن
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'status' => 'required|in:active,inactive',

            'colors' => 'nullable|array',
            'colors.*.color' => 'required_with:colors|string|max:7',
            'colors.*.image_count' => 'required_with:colors|integer|min:1|max:20',

            'new_images' => 'nullable|array',
            'new_images.*' => 'nullable|array',
            'new_images.*.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',

            'delete_images' => 'nullable|array',
            'existing_colors' => 'nullable|array',

            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400',
            'delete_old_video' => 'nullable|boolean',
        ]);

        // ✅ البيانات الأساسية (بدون category_id)
        $updateData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $product->id,
            'description' => $request->description,
            'price' => $request->price,
            'discount_price' => $request->discount_price ?? null,
            'stock' => $request->stock,
            'subcategory_id' => $request->subcategory_id,  // ✅ مطلوب الآن
            'brand_id' => $request->brand_id,
            'status' => $request->status,
        ];

        // ✅ معالجة الصور
        $imagesByColor = $this->updateProductImages($request, $product);
        if ($imagesByColor !== null) {
            $updateData['images'] = $imagesByColor;
        }

        // ✅ معالجة الفيديو
        // حذف الفيديو القديم إذا طلب المستخدم ذلك
        if ($request->input('delete_old_video') == 1 || $request->input('delete_old_video') === 'true') {
            if ($product->video && Storage::disk('public')->exists($product->video)) {
                Storage::disk('public')->delete($product->video);
            }
            $updateData['video'] = null;
        }

        // رفع فيديو جديد
        if ($request->hasFile('video')) {
            // حذف الفيديو القديم
            if ($product->video && Storage::disk('public')->exists($product->video)) {
                Storage::disk('public')->delete($product->video);
            }

            $videoPath = $request->file('video')->store('products/videos', 'public');
            $updateData['video'] = $videoPath;
        }

        // ✅ تحديث المنتج
        $product->update($updateData);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    /**
     * حذف المنتج ✅ محدث مع الفيديو
     */
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);

            // ✅ حذف الفيديو لو موجود
            if ($product->video && Storage::disk('public')->exists($product->video)) {
                Storage::disk('public')->delete($product->video);
            }

            $this->deleteAllProductImages($product->images ?? []);
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ], 500);
        }
    }

    /**
     * حذف فيديو المنتج ✅ جديد
     */
    public function deleteVideo(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->video && Storage::disk('public')->exists($product->video)) {
                Storage::disk('public')->delete($product->video);
                $product->update(['video' => null]);

                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف الفيديو بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'لا يوجد فيديو لحذف'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ], 500);
        }
    }

    // باقي الدوال بدون تغيير...
    private function handleImagesByColor(Request $request): array
    {
        $imagesByColor = [];

        $colors = $request->input('colors', []);
        $images = $request->file('images', []);

        if (empty($colors) || empty($images)) {
            return [];
        }

        $imageIndex = 0;

        foreach ($colors as $colorData) {
            if (empty($colorData['color']) || empty($colorData['image_count'])) {
                continue;
            }

            // لو اللون جاي hex (#ff0000) نشيله #
            $colorKey = ltrim($colorData['color'], '#');
            $imageCount = (int) $colorData['image_count'];

            $imagesByColor[$colorKey] = [];

            for ($i = 0; $i < $imageCount && isset($images[$imageIndex]); $i++) {
                $image = $images[$imageIndex];

                if ($image->isValid()) {
                    $fileName = $colorKey . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                    $path = $image->storeAs(
                        'products',
                        $fileName,
                        'public'
                    );

                    $imagesByColor[$colorKey][] = $path;
                }

                $imageIndex++;
            }

            // لو اللون ملوش صور، نشيله
            if (empty($imagesByColor[$colorKey])) {
                unset($imagesByColor[$colorKey]);
            }
        }

        return $imagesByColor;
    }

    private function updateProductImages(Request $request, Product $product)
    {
        $existingImages = is_array($product->images) ? $product->images : [];
        $imagesByColor = $existingImages;

        // 1️⃣ حذف الصور المحددة للحذف
        if ($request->has('delete_images')) {
            foreach ($request->input('delete_images', []) as $colorHex => $imagePaths) {
                if (!is_array($imagePaths)) continue;

                foreach ($imagePaths as $imagePath) {
                    // حذف من التخزين
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }

                    // حذف من المصفوفة
                    if (isset($imagesByColor[$colorHex])) {
                        $key = array_search($imagePath, $imagesByColor[$colorHex]);
                        if ($key !== false) {
                            unset($imagesByColor[$colorHex][$key]);
                        }

                        // إعادة فهرسة المصفوفة
                        $imagesByColor[$colorHex] = array_values($imagesByColor[$colorHex]);

                        // حذف اللون إذا لم يتبقى صور
                        if (empty($imagesByColor[$colorHex])) {
                            unset($imagesByColor[$colorHex]);
                        }
                    }
                }
            }
        }

        // 2️⃣ إضافة صور جديدة للألوان الموجودة
        if ($request->hasFile('new_images')) {
            $newImages = $request->file('new_images');
            $existingColors = $request->input('existing_colors', []);

            foreach ($newImages as $colorIndex => $images) {
                if (!is_array($images) || empty($images)) continue;

                // الحصول على اللون الصحيح
                $colorHex = isset($existingColors[$colorIndex])
                    ? ltrim($existingColors[$colorIndex], '#')
                    : null;

                if (!$colorHex) continue;

                // التأكد من وجود المصفوفة
                if (!isset($imagesByColor[$colorHex])) {
                    $imagesByColor[$colorHex] = [];
                }

                // رفع الصور الجديدة
                foreach ($images as $image) {
                    if ($image->isValid()) {
                        $fileName = $colorHex . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $path = $image->storeAs('products', $fileName, 'public');
                        $imagesByColor[$colorHex][] = $path;
                    }
                }
            }
        }

        // 3️⃣ إضافة ألوان جديدة تماماً
        if ($request->has('colors') && $request->hasFile('images')) {
            $colors = $request->input('colors', []);
            $images = $request->file('images', []);

            $imageIndex = 0;
            $existingColorCount = count($request->input('existing_colors', []));

            foreach ($colors as $colorIndex => $colorData) {
                // تخطي الألوان الموجودة
                if ($colorIndex < $existingColorCount) {
                    continue;
                }

                if (empty($colorData['color']) || empty($colorData['image_count'])) {
                    continue;
                }

                $colorKey = ltrim($colorData['color'], '#');
                $imageCount = (int) $colorData['image_count'];

                if (!isset($imagesByColor[$colorKey])) {
                    $imagesByColor[$colorKey] = [];
                }

                for ($i = 0; $i < $imageCount && isset($images[$imageIndex]); $i++) {
                    $image = $images[$imageIndex];

                    if ($image->isValid()) {
                        $fileName = $colorKey . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $path = $image->storeAs('products', $fileName, 'public');
                        $imagesByColor[$colorKey][] = $path;
                    }

                    $imageIndex++;
                }

                // حذف اللون إذا لم يتم رفع صور له
                if (empty($imagesByColor[$colorKey])) {
                    unset($imagesByColor[$colorKey]);
                }
            }
        }

        return $imagesByColor;
    }

    /**
     * حذف جميع صور المنتج
     */
    private function deleteAllProductImages($images)
    {
        if (is_array($images)) {
            foreach ($images as $colorImages) {
                if (is_array($colorImages)) {
                    foreach ($colorImages as $imagePath) {
                        if (Storage::disk('public')->exists($imagePath)) {
                            Storage::disk('public')->delete($imagePath);
                        }
                    }
                }
            }
        }
    }

    /**
     * حذف صورة معينة
     */
    public function deleteImage(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $colorIndex = $request->input('color_index');
            $imageIndex = $request->input('image_index');

            $images = $product->images;

            if (isset($images[$colorIndex][$imageIndex])) {
                $imagePath = $images[$colorIndex][$imageIndex];

                // Delete from storage
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }

                // Remove from array
                unset($images[$colorIndex][$imageIndex]);
                $images[$colorIndex] = array_values($images[$colorIndex]);

                // Remove color if no images left
                if (empty($images[$colorIndex])) {
                    unset($images[$colorIndex]);
                }

                $product->update(['images' => $images]);

                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف الصورة بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'الصورة غير موجودة'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ], 500);
        }
    }

    /**
     * عرض تفاصيل المنتج ✅ محدث
     */
    public function show($id)
    {
        $product = Product::with([
            'subcategory',  // ✅ إزالة category
            'brand'
        ])->findOrFail($id);

        return view('admin.dashboard.Product.show', compact('product'));
    }
}
