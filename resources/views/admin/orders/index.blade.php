@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('page-title', 'Manajemen Pesanan')

@section('content')

<div class="filter-row">
    <form method="GET" action="/admin/orders" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;width:100%">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / no. pesanan..."
               value="{{ request('search') }}" style="width:220px">
        <select name="status" class="form-control" style="width:160px">
            <option value="">Semua Status</option>
            @foreach(['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val => $lbl)
                <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        <input type="date" name="date" class="form-control" value="{{ request('date') }}" style="width:160px">
        <button type="submit" class="btn btn-primary"><i class="ti ti-search"></i> Filter</button>
        <a href="/admin/orders" class="btn"><i class="ti ti-x"></i> Reset</a>
        <div style="flex:1"></div>
        <a href="/admin/reports/export?start_date={{ request('date', now()->startOfMonth()->format('Y-m-d')) }}&end_date={{ now()->format('Y-m-d') }}"
           class="btn"><i class="ti ti-download"></i> Export CSV</a>
    </form>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table>
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Kontak</th>
                <th>Produk</th>
                <th>Total</th>
                <th>Pickup</th>
                <th>Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $badges = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','ready'=>'badge-ready','completed'=>'badge-completed','cancelled'=>'badge-cancelled'];
                $labels = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
            @endphp
            <tr>
                <td style="font-family:monospace;font-size:12px;color:var(--muted)">{{ $order->order_number }}</td>
                <td style="font-weight:500">{{ $order->customer_name }}</td>
                <td style="font-size:12px;color:var(--muted)">{{ $order->customer_phone }}</td>
                <td style="font-size:12px;max-width:160px">
                    @foreach($order->orderItems as $item)
                        <div>{{ $item->product->name ?? '—' }} × {{ $item->quantity }}</div>
                    @endforeach
                </td>
                <td style="font-weight:500">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td style="font-size:12px">
                    {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}<br>
                    <span style="color:var(--muted)">{{ $order->pickup_time }}</span>
                </td>
                <td style="text-transform:uppercase;font-size:11px;font-weight:500">{{ $order->payment_method }}</td>
                <td><span class="badge {{ $badges[$order->status] ?? '' }}">{{ $labels[$order->status] ?? $order->status }}</span></td>
                <td>
                    <a href="/admin/orders/{{ $order->id }}/edit" class="btn btn-sm btn-primary">
                        <i class="ti ti-edit"></i> Edit
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;color:var(--muted);padding:3rem">
                    <i class="ti ti-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                    Tidak ada pesanan ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(method_exists($orders, 'links'))
    <div style="margin-top:1rem">{{ $orders->withQueryString()->links() }}</div>
@endif

@endsection
