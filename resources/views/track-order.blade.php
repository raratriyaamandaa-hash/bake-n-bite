@extends('layouts.app')

@section('content')
<div class="bg-cream min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-3xl">

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <h1 class="text-3xl font-bold text-center text-[#4A2C1B] mb-6">
                Tracking Pesanan
            </h1>

            {{-- Form Tracking --}}
            <form action="{{ route('track.order') }}" method="GET" class="mb-8">
                <div class="flex gap-3">
                    <input
                        type="text"
                        name="order_number"
                        value="{{ request('order_number') }}"
                        placeholder="Masukkan Nomor Pesanan"
                        class="flex-1 border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#C27A3E]"
                    >

                    <button
                        type="submit"
                        class="bg-[#4A2C1B] text-white px-6 py-3 rounded-lg hover:bg-[#C27A3E] transition">
                        Lacak
                    </button>
                </div>
            </form>

            @if(isset($order))

                @if($order)

                    @php
                        $statuses = [
                            'pending' => [
                                'label' => 'Pending',
                                'icon' => '⏳'
                            ],
                            'confirmed' => [
                                'label' => 'Dikonfirmasi',
                                'icon' => '✅'
                            ],
                            'processing' => [
                                'label' => 'Diproses',
                                'icon' => '👨‍🍳'
                            ],
                            'ready' => [
                                'label' => 'Siap Diambil',
                                'icon' => '🎂'
                            ],
                            'completed' => [
                                'label' => 'Selesai',
                                'icon' => '🎉'
                            ]
                        ];

                        $currentIndex = array_search(
                            $order->status,
                            array_keys($statuses)
                        );

                        if($currentIndex === false){
                            $currentIndex = 0;
                        }

                        $progress = ($currentIndex / 4) * 100;
                    @endphp

                    {{-- Header Pesanan --}}
                    <div class="text-center mb-8">

                        <p class="text-gray-500">
                            Nomor Pesanan
                        </p>

                        <h2 class="text-2xl font-bold text-[#4A2C1B]">
                            {{ $order->order_number }}
                        </h2>

                        <div class="mt-3">
                            <span class="px-4 py-2 rounded-full text-sm font-semibold
                                {{ $order->payment_status == 'paid'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">
                                Pembayaran:
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </div>

                    </div>

                    {{-- Informasi Pesanan --}}
                    <div class="grid md:grid-cols-2 gap-4 mb-8">

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Nama Pelanggan
                            </p>
                            <p class="font-semibold">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Total Pembayaran
                            </p>
                            <p class="font-semibold text-[#C27A3E]">
                                Rp {{ number_format($order->total_price,0,',','.') }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Tanggal Pickup
                            </p>
                            <p class="font-semibold">
                                {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Jam Pickup
                            </p>
                            <p class="font-semibold">
                                {{ $order->pickup_time }}
                            </p>
                        </div>

                    </div>

                    {{-- Progress Tracker --}}
                    <div class="mb-10">

                        <h3 class="font-semibold mb-4">
                            Status Pesanan
                        </h3>

                        <div class="relative">

                            <div class="absolute top-5 left-0 w-full h-1 bg-gray-200 rounded"></div>

                            <div
                                class="absolute top-5 left-0 h-1 bg-[#C27A3E] rounded transition-all duration-500"
                                style="width: {{ $progress }}%">
                            </div>

                            <div class="relative flex justify-between">

                                @foreach($statuses as $key => $status)

                                    @php
                                        $index = array_search(
                                            $key,
                                            array_keys($statuses)
                                        );
                                    @endphp

                                    <div class="text-center">

                                        <div
                                            class="w-10 h-10 mx-auto rounded-full flex items-center justify-center
                                            {{ $index <= $currentIndex
                                                ? 'bg-[#C27A3E] text-white'
                                                : 'bg-gray-200 text-gray-500' }}">
                                            {{ $status['icon'] }}
                                        </div>

                                        <p class="text-xs mt-2">
                                            {{ $status['label'] }}
                                        </p>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                    {{-- Produk Pesanan --}}
                    <div class="mb-8">

                        <h3 class="font-semibold text-lg mb-4">
                            Produk Pesanan
                        </h3>

                        <div class="border rounded-lg">

                            @foreach($order->orderItems as $item)

                                <div class="flex justify-between p-4 border-b last:border-b-0">

                                    <div>
                                        <p class="font-medium">
                                            {{ $item->product->name }}
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            Qty : {{ $item->quantity }}
                                        </p>
                                    </div>

                                    <div class="font-semibold">
                                        Rp {{ number_format($item->price * $item->quantity,0,',','.') }}
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    {{-- Timeline --}}
                    <div>

                        <h3 class="font-semibold text-lg mb-4">
                            Timeline Pesanan
                        </h3>

                        <div class="space-y-4">

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                    ✓
                                </div>
                                <div>
                                    <p class="font-medium">
                                        Pesanan Dibuat
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>

                            @if(in_array($order->status,['confirmed','processing','ready','completed']))
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="font-medium">
                                            Pesanan Dikonfirmasi
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if(in_array($order->status,['processing','ready','completed']))
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="font-medium">
                                            Sedang Diproses
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if(in_array($order->status,['ready','completed']))
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="font-medium">
                                            Pesanan Siap Diambil
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if($order->status == 'completed')
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        ✓
                                    </div>
                                    <div>
                                        <p class="font-medium">
                                            Pesanan Selesai
                                        </p>
                                    </div>
                                </div>
                            @endif

                        </div>

                    </div>

                @else

                    <div class="text-center py-10">
                        <div class="text-6xl mb-4">🔍</div>

                        <h3 class="text-xl font-semibold mb-2">
                            Pesanan Tidak Ditemukan
                        </h3>

                        <p class="text-gray-500">
                            Periksa kembali nomor pesanan yang Anda masukkan.
                        </p>
                    </div>

                @endif

            @endif

        </div>

    </div>
</div>
@endsection
