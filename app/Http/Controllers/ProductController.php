<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index() { $products = Product::paginate(12); return view('products.index', compact('products')); }
    public function show($slug) {
        $product = Product::where('slug', $slug)->first();
        if (!$product) return redirect('/products')->with('error', 'Produk tidak ditemukan');
        $relatedProducts = Product::where('id', '!=', $product->id)->limit(4)->get();
        return view('products.show', compact('product', 'relatedProducts'));
    }
}
