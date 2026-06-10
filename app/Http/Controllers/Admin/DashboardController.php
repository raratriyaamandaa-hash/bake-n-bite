<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts  = Product::count();
        $totalOrders    = Order::count();
        $pendingOrders  = Order::where('status', 'pending')->count();
        $totalRevenue   = Order::where('status', 'completed')->sum('total_price');
        $recentOrders   = Order::with('orderItems.product')
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'recentOrders'
        ));
    }
}
