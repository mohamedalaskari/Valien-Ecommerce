<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $Brands = Brand::where('is_active', true)
            ->withCount('products')
            ->paginate(5);
        return view('User.Pages.Brand.index', compact('Brands'));
    }


    public function show(Brand $brand)
    {
        $category = $brand->category;

        $subcategories = Subcategory::whereHas('products', function ($query) use ($brand) {
            $query->where('brand_id', $brand->id);
        })
            ->orderBy('name')
            ->get();

        $selectedSubcategory = request('subcategory')
            ? $subcategories->where('slug', request('subcategory'))->first()
            : null;

        $productsQuery = Product::where('brand_id', $brand->id)
            ->where('status', 'active');

        if ($selectedSubcategory) {
            $productsQuery->where('subcategory_id', $selectedSubcategory->id);
        }

        $products = $productsQuery->latest()->paginate(12);

        return view('User.Pages.Brand.show', compact('brand', 'products', 'subcategories', 'selectedSubcategory'));
    }
}
