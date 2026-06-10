@extends('layouts.app')

@section('content')

<div class="container mx-auto py-8">

    <h2 class="text-3xl font-bold mb-6">
        Halo, {{ auth()->user()->name }} 👋
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Pesanan Aktif</p>
            <h3 class="text-3xl font-bold text-yellow-600">
                {{ $activeOrders }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Pesanan Selesai</p>
            <h3 class="text-3xl font-bold text-green-600">
                {{ $completedOrders }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Total Pesanan</p>
            <h3 class="text-3xl font-bold text-[#6B3A2A]">
                {{ $orders->count() }}
            </h3>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="font-bold text-xl mb-4">
            Riwayat Pesanan
        </h3>

        <table class="w-full">

            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">No Order</th>
                    <th class="text-left py-2">Tanggal</th>
                    <th class="text-left py-2">Total</th>
                    <th class="text-left py-2">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                <tr class="border-b">
                    <td class="py-3">{{ $order->order_number }}</td>
                    <td class="py-3">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td class="py-3">
                        Rp {{ number_format($order->total_price,0,',','.') }}
                    </td>
                    <td class="py-3">
                        {{ ucfirst($order->status) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 text-center">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection
