<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index() { $products = Product::all(); return view('admin.products.index', compact('products')); }
    public function create() { return view('admin.products.create'); }
    public function store(Request $request) {
        $request->validate(['name' => 'required', 'description' => 'required', 'price' => 'required|numeric', 'stock' => 'required|integer', 'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null;
        Product::create(['name' => $request->name, 'slug' => Str::slug($request->name), 'description' => $request->description, 'price' => $request->price, 'stock' => $request->stock, 'image' => $imagePath, 'is_ready_now' => $request->has('is_ready_now'), 'is_active' => $request->has('is_active')]);
        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan');
    }
    public function edit($id) { $product = Product::findOrFail($id); return view('admin.products.edit', compact('product')); }
    public function update(Request $request, $id) {
        $product = Product::findOrFail($id);
        $request->validate(['name' => 'required', 'description' => 'required', 'price' => 'required|numeric', 'stock' => 'required|integer', 'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath && \Storage::disk('public')->exists($imagePath)) \Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('products', 'public');
        }
        $product->update(['name' => $request->name, 'slug' => Str::slug($request->name), 'description' => $request->description, 'price' => $request->price, 'stock' => $request->stock, 'image' => $imagePath, 'is_ready_now' => $request->has('is_ready_now'), 'is_active' => $request->has('is_active')]);
        return redirect('/admin/products')->with('success', 'Produk berhasil diupdate');
    }
    public function destroy($id) {
        $product = Product::findOrFail($id);
        if ($product->image && \Storage::disk('public')->exists($product->image)) \Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect('/admin/products')->with('success', 'Produk berhasil dihapus');
    }
}
