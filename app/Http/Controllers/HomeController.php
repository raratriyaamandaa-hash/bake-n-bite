<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $readyProducts = Product::where('is_ready_now', true)->limit(4)->get();
        $allProducts = Product::orderBy('created_at', 'desc')->limit(3)->get();
        return view('home', compact('readyProducts', 'allProducts'));
    }
}
