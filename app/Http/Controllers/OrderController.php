<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return view('checkout.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'       => 'required|string|max:255',
            'customer_phone'      => 'required|string|max:20',
            'pickup_date'         => 'required|date|after:today',
            'pickup_time'         => 'required',
            'payment_method'      => 'required|in:transfer,cod,qris',
            'products'            => 'required|array|min:1',
            'products.*.id'       => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $totalPrice     = 0;
        $orderItemsData = [];
        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $totalPrice      += $product->price * $item['quantity'];
                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                ];
            }
        }

        $orderNumber = 'BNB-' . strtoupper(Str::random(8));
        $order = Order::create([
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'order_number'   => $orderNumber,
            'total_price'    => $totalPrice,
            'pickup_date'    => $request->pickup_date,
            'pickup_time'    => $request->pickup_time,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'notes'          => $request->notes,
            'status'         => 'pending',
        ]);

        foreach ($orderItemsData as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        // COD langsung ke halaman sukses
        // Transfer/QRIS ke halaman konfirmasi pembayaran
        if ($request->payment_method === 'cod') {
            return redirect()->route('order.success', $orderNumber);
        }

        return redirect()->route('order.payment', $orderNumber);
    }

    // Halaman konfirmasi pembayaran (upload bukti + kirim WA)
    public function payment($orderNumber)
    {
        $order = Order::with('orderItems.product')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Kalau sudah bayar / COD, redirect ke sukses
        if ($order->payment_status === 'paid' || $order->payment_method === 'cod') {
            return redirect()->route('order.success', $orderNumber);
        }

        return view('checkout.payment', compact('order'));
    }

    // Upload bukti bayar
    public function uploadProof(Request $request, $orderNumber)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:3072',
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diupload.',
            'payment_proof.image'    => 'File harus berupa gambar.',
            'payment_proof.max'      => 'Ukuran gambar maksimal 3MB.',
        ]);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $order->update([
            'payment_proof'  => $path,
            'payment_status' => 'verifying',
            'payment_date'   => now(),
        ]);

        // Redirect ke halaman sukses dengan flag wa_redirect
        return redirect()->route('order.success', $orderNumber)->with('show_wa', true);
    }

    public function success($orderNumber)
    {
        $order = Order::with('orderItems.product')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
