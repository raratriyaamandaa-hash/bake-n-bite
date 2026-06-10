@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .order-num { font-family: monospace; font-size: 12px; color: var(--muted); }
    .summary-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; border-bottom: 0.5px solid var(--border); }
    .summary-row:last-child { border-bottom: none; font-weight: 500; font-size: 15px; }
    .chart-wrap { position: relative; height: 220px; }
</style>
@endpush

@section('content')

<!-- Metric Cards -->
<div class="metric-grid">
    <div class="metric-card">
        <i class="ti ti-shopping-bag metric-icon"></i>
        <div class="metric-label">Total Pesanan</div>
        <div class="metric-value">{{ $totalOrders }}</div>
    </div>
    <div class="metric-card">
        <i class="ti ti-cash metric-icon"></i>
        <div class="metric-label">Total Pendapatan</div>
        <div class="metric-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="metric-card">
        <i class="ti ti-clock metric-icon"></i>
        <div class="metric-label">Pesanan Pending</div>
        <div class="metric-value">{{ $pendingOrders }}</div>
        @if($pendingOrders > 0)
            <div class="metric-delta neg">Perlu diproses</div>
        @endif
    </div>
    <div class="metric-card">
        <i class="ti ti-package metric-icon"></i>
        <div class="metric-label">Total Produk</div>
        <div class="metric-value">{{ $totalProducts }}</div>
    </div>
</div>

<div class="two-col">
    <!-- Sales Chart -->
    <div class="card">
        <div class="card-title">Penjualan 7 Hari Terakhir</div>
        <div class="chart-wrap">
            <canvas id="salesChart" role="img" aria-label="Grafik penjualan 7 hari terakhir">Data penjualan mingguan.</canvas>
        </div>
    </div>

    <!-- Status Breakdown -->
    <div class="card">
        <div class="card-title">Status Pesanan Hari Ini</div>
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:4px">
            @php
                $statusMap = [
                    'pending'   => ['label' => 'Pending',       'color' => '#92400E', 'bg' => '#FEF3C7'],
                    'confirmed' => ['label' => 'Dikonfirmasi',  'color' => '#1E40AF', 'bg' => '#DBEAFE'],
                    'ready'     => ['label' => 'Siap Pickup',   'color' => '#065F46', 'bg' => '#D1FAE5'],
                    'completed' => ['label' => 'Selesai',       'color' => '#065F46', 'bg' => '#D1FAE5'],
                    'cancelled' => ['label' => 'Dibatalkan',    'color' => '#991B1B', 'bg' => '#FEE2E2'],
                ];
                $todayTotal = $recentOrders->count();
            @endphp
            @foreach($statusMap as $key => $s)
                @php $count = $recentOrders->where('status', $key)->count(); @endphp
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px">
                        <span style="display:flex;align-items:center;gap:6px">
                            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $s['bg'] }};border:1.5px solid {{ $s['color'] }}"></span>
                            {{ $s['label'] }}
                        </span>
                        <span style="color:var(--muted)">{{ $count }}</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $todayTotal > 0 ? ($count/$todayTotal*100) : 0 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card" style="padding:0;overflow:hidden">
    <div style="padding:1.25rem 1.5rem;display:flex;align-items:center;justify-content:space-between;border-bottom:0.5px solid var(--border)">
        <div class="card-title" style="margin:0">Pesanan Terbaru</div>
        <a href="/admin/orders" class="btn btn-sm"><i class="ti ti-arrow-right"></i> Lihat semua</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Pickup</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
            <tr>
                <td class="order-num">{{ $order->order_number }}</td>
                <td style="font-weight:500">{{ $order->customer_name }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td style="font-size:12px;color:var(--muted)">
                    {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M') }},
                    {{ $order->pickup_time }}
                </td>
                <td><span style="text-transform:uppercase;font-size:11px;font-weight:500">{{ $order->payment_method }}</span></td>
                <td>
                    @php $badges = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','ready'=>'badge-ready','completed'=>'badge-completed','cancelled'=>'badge-cancelled']; @endphp
                    @php $labels = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan']; @endphp
                    <span class="badge {{ $badges[$order->status] ?? '' }}">{{ $labels[$order->status] ?? $order->status }}</span>
                </td>
                <td>
                    <a href="/admin/orders/{{ $order->id }}/edit" class="btn btn-sm"><i class="ti ti-edit"></i> Edit</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2rem">Belum ada pesanan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    @php
        $chartLabels = [];
        $chartData = [];
        for ($d = 6; $d >= 0; $d--) {
            $chartLabels[] = now()->subDays($d)->format('d M');
            $chartData[] = \App\Models\Order::whereDate('created_at', now()->subDays($d))
                ->where('status', 'completed')
                ->sum('total_price');
        }
    @endphp
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendapatan',
                data: @json($chartData),
                borderColor: '#6B3A2A',
                backgroundColor: 'rgba(107,58,42,0.08)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#6B3A2A',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { ticks: { callback: v => 'Rp' + (v/1000).toFixed(0) + 'rb', font: {size:11} }, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { ticks: { font: {size:11} }, grid: { display: false } }
            }
        }
    });
</script>
@endpush
