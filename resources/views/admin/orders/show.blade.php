@extends('layouts.app')

@section('content')
<div class="bg-cream min-h-screen py-12">
    <div class="container mx-auto px-6 max-w-4xl">
        <div class="bg-white rounded-xl shadow-md p-8">
            <h1 class="font-playfair text-2xl text-[#4A2C1B] mb-6">Detail Pesanan #{{ $order->order_number }}</h1>

            <!-- Informasi Customer -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2 border-b pb-2">Informasi Customer</h3>
                <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
                <p><strong>WhatsApp:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email ?? '-' }}</p>
            </div>

            <!-- Detail Pesanan -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2 border-b pb-2">Detail Pesanan</h3>
                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-3 text-left">Produk</th>
                            <th class="py-2 px-3 text-center">Qty</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr class="border-t">
                            <td class="py-2 px-3">{{ $item->product->name }}</td>
                            <td class="py-2 px-3 text-center">{{ $item->quantity }}</td>
                            <td class="py-2 px-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-2 px-3 text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="py-2 px-3 text-right font-bold">Total:</td>
                            <td class="py-2 px-3 text-right font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Status Pesanan -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2 border-b pb-2">Update Status Pesanan</h3>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf @method('PUT')
                    <div class="flex gap-3">
                        <select name="status" class="border rounded-lg p-2 flex-1">
                            <option value="pending" @selected($order->status == 'pending')>⏳ Pending</option>
                            <option value="confirmed" @selected($order->status == 'confirmed')>✅ Confirmed</option>
                            <option value="ready" @selected($order->status == 'ready')>🎂 Ready</option>
                            <option value="completed" @selected($order->status == 'completed')>🎉 Completed</option>
                            <option value="cancelled" @selected($order->status == 'cancelled')>❌ Cancelled</option>
                        </select>
                        <button type="submit" class="bg-[#4A2C1B] text-white px-6 py-2 rounded-full hover:bg-[#C27A3E] transition">Update</button>
                    </div>
                </form>
            </div>

            <!-- ========== PEMBAYARAN ========== -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2 border-b pb-2">💰 Informasi Pembayaran</h3>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p><strong>Metode Pembayaran:</strong>
                            @if($order->payment_method == 'cod')
                                <span class="text-blue-600">Cash on Delivery (COD)</span>
                            @else
                                <span class="text-purple-600">Transfer Bank</span>
                            @endif
                        </p>
                        <p><strong>Status Pembayaran:</strong>
                            @if($order->payment_status == 'pending')
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">⏳ Pending</span>
                            @elseif($order->payment_status == 'paid')
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">✅ Paid</span>
                            @else
                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">❌ Failed</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        @if($order->payment_date)
                            <p><strong>Tanggal Bayar:</strong> {{ $order->payment_date }}</p>
                        @endif
                    </div>
                </div>

                <!-- Update Status Pembayaran -->
                <form method="POST" action="{{ route('admin.orders.payment', $order) }}" class="mb-4">
                    @csrf @method('PUT')
                    <div class="flex gap-3">
                        <select name="payment_status" class="border rounded-lg p-2">
                            <option value="pending" @selected($order->payment_status == 'pending')>⏳ Pending</option>
                            <option value="paid" @selected($order->payment_status == 'paid')>✅ Paid</option>
                            <option value="failed" @selected($order->payment_status == 'failed')>❌ Failed</option>
                        </select>
                        <button type="submit" class="bg-[#4A2C1B] text-white px-6 py-2 rounded-full hover:bg-[#C27A3E] transition">Update Status</button>
                    </div>
                </form>

                <!-- Upload Bukti Pembayaran -->
                @if($order->payment_method != 'cod')
                <div class="border-t pt-4 mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">Upload Bukti Pembayaran</h4>
                    <form method="POST" action="{{ route('admin.orders.upload-proof', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="flex gap-3">
                            <input type="file" name="payment_proof" accept="image/*" class="border rounded-lg p-2 flex-1" required>
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-full hover:bg-green-700 transition">Upload</button>
                        </div>
                    </form>

                    @if($order->payment_proof)
                        <div class="mt-3">
                            <p class="text-sm text-gray-600">Bukti pembayaran saat ini:</p>
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="text-blue-600 hover:underline">Lihat Bukti</a>
                        </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- Informasi Pengambilan -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2 border-b pb-2">📦 Informasi Pengambilan</h3>
                <p><strong>Tanggal:</strong> {{ $order->pickup_date }}</p>
                <p><strong>Jam:</strong> {{ $order->pickup_time }}</p>
                @if($order->notes)
                    <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                @endif
            </div>

            <a href="{{ route('admin.orders.index') }}" class="inline-block text-blue-600 hover:text-blue-800">← Kembali</a>
        </div>
    </div>
</div>
@endsection
