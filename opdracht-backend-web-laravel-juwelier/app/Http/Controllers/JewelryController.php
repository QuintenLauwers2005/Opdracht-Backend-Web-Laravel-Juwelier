<?php

namespace App\Http\Controllers;

use App\Models\JewelryCategory;
use App\Models\JewelryProduct;
use Illuminate\Http\Request;

class JewelryController extends Controller
{
    public function index(Request $request)
    {
        $query = JewelryProduct::with('category');

        // Alleen een geldig getal als categorie accepteren
        if ($request->filled('category')) {
            $query->where('jewelry_category_id', $request->integer('category'));
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = JewelryCategory::all();

        return view('jewelry.index', compact('products', 'categories'));
    }

    public function show(JewelryProduct $product)
    {
        $product->load('category');
        $relatedProducts = JewelryProduct::where('jewelry_category_id', $product->jewelry_category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('jewelry.show', compact('product', 'relatedProducts'));
    }
}
