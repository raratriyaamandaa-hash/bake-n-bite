<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;


class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::query()
    ->where('customer_email', Auth::user()->email)
    ->get();

        $activeOrders = $orders->whereIn('status', [
            'pending',
            'processing',
            'ready'
        ])->count();

        $completedOrders = $orders->where('status', 'completed')->count();

        return view('dashboard', compact(
            'orders',
            'activeOrders',
            'completedOrders'
        ));
    }
}
