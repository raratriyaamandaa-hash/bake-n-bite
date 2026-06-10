@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@push('styles')
<style>
    .summary-row { display:flex;justify-content:space-between;align-items:center;padding:8px 0;font-size:13px;border-bottom:0.5px solid var(--border); }
    .summary-row:last-child { border-bottom:none;font-weight:500;font-size:15px;padding-top:12px; }
    .donut-legend { display:flex;flex-direction:column;gap:10px;justify-content:center; }
    .legend-item { display:flex;align-items:center;gap:8px;font-size:13px; }
    .legend-dot { width:10px;height:10px;border-radius:2px;flex-shrink:0; }
    .chart-row { display:flex;gap:1.5rem;align-items:center; }
</style>
@endpush

@section('content')

<!-- Filter -->
<div class="filter-row">
    <form method="GET" action="/admin/reports" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;width:100%">
        <label style="font-size:13px;color:var(--muted)">Periode:</label>
        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" style="width:160px">
        <span style="font-size:13px;color:var(--muted)">s/d</span>
        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" style="width:160px">
        <button type="submit" class="btn btn-primary"><i class="ti ti-refresh"></i> Update</button>
        <div style="flex:1"></div>
        <a href="/admin/reports/export?start_date={{ $startDate }}&end_date={{ $endDate }}" class="btn">
            <i class="ti ti-download"></i> Export CSV
        </a>
    </form>
</div>

<!-- Metric Cards -->
<div class="metric-grid">
    <div class="metric-card">
        <i class="ti ti-receipt metric-icon"></i>
        <div class="metric-label">Total Pendapatan</div>
        <div class="metric-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="metric-card">
        <i class="ti ti-trending-up metric-icon"></i>
        <div class="metric-label">Laba Bersih</div>
        <div class="metric-value" style="color:var(--green-ok)">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
    </div>
    <div class="metric-card">
        <i class="ti ti-shopping-cart metric-icon"></i>
        <div class="metric-label">Jumlah Transaksi</div>
        <div class="metric-value">{{ $totalOrders }}</div>
    </div>
    <div class="metric-card">
        <i class="ti ti-coins metric-icon"></i>
        <div class="metric-label">Rata-rata Transaksi</div>
        <div class="metric-value">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</div>
    </div>
</div>

<div class="two-col">
    <!-- Daily Chart -->
    <div class="card">
        <div class="card-title">Grafik Penjualan Harian</div>
        <div style="position:relative;height:220px">
            <canvas id="dailyChart" role="img" aria-label="Grafik penjualan harian">Penjualan per hari selama periode.</canvas>
        </div>
    </div>

    <!-- Payment method donut -->
    <div class="card">
        <div class="card-title">Metode Pembayaran</div>
        <div class="chart-row">
            <div style="position:relative;height:180px;width:180px;flex-shrink:0">
                <canvas id="payChart" role="img" aria-label="Distribusi metode pembayaran">COD, Transfer, QRIS.</canvas>
            </div>
            <div class="donut-legend">
                <div class="legend-item">
                    <div class="legend-dot" style="background:#6B3A2A"></div>
                    COD — Rp {{ number_format($paymentRevenue['cod'], 0, ',', '.') }}
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#9B6245"></div>
                    Transfer — Rp {{ number_format($paymentRevenue['transfer'], 0, ',', '.') }}
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#E8C49A"></div>
                    QRIS — Rp {{ number_format($paymentRevenue['qris'], 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="two-col">
    <!-- Financial Summary -->
    <div class="card">
        <div class="card-title">Ringkasan Keuangan</div>
        <div>
            <div class="summary-row">
                <span style="color:var(--muted)">Total Pendapatan</span>
                <span>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Biaya Bahan (40%)</span>
                <span style="color:var(--accent)">- Rp {{ number_format($totalCost, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Laba Kotor</span>
                <span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Biaya Operasional</span>
                <span style="color:var(--accent)">- Rp {{ number_format($operationalCost, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Laba Bersih</span>
                <span style="color:var(--green-ok)">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
            </div>
            <div style="margin-top:12px;padding:10px 14px;background:var(--cream);border-radius:8px;font-size:13px;display:flex;justify-content:space-between">
                <span style="color:var(--muted)">Margin Laba</span>
                <span style="font-weight:500;color:{{ $profitMargin > 0 ? 'var(--green-ok)' : 'var(--accent)' }}">
                    {{ number_format($profitMargin, 1) }}%
                </span>
            </div>
        </div>
    </div>

    <!-- Order Status Breakdown -->
    <div class="card">
        <div class="card-title">Status Pesanan</div>
        @php
            $statusItems = [
                ['label'=>'Pending',      'count'=>$orderStatus['pending'],   'color'=>'#92400E','bg'=>'#FEF3C7'],
                ['label'=>'Dikonfirmasi', 'count'=>$orderStatus['confirmed'], 'color'=>'#1E40AF','bg'=>'#DBEAFE'],
                ['label'=>'Siap Pickup',  'count'=>$orderStatus['ready'],     'color'=>'#065F46','bg'=>'#D1FAE5'],
                ['label'=>'Selesai',      'count'=>$orderStatus['completed'], 'color'=>'#065F46','bg'=>'#D1FAE5'],
                ['label'=>'Dibatalkan',   'count'=>$orderStatus['cancelled'], 'color'=>'#991B1B','bg'=>'#FEE2E2'],
            ];
            $allCount = array_sum(array_column($statusItems, 'count'));
        @endphp
        <div style="display:flex;flex-direction:column;gap:12px">
            @foreach($statusItems as $si)
            <div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px">
                    <span style="display:flex;align-items:center;gap:6px">
                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $si['bg'] }};border:1.5px solid {{ $si['color'] }}"></span>
                        {{ $si['label'] }}
                    </span>
                    <span style="color:var(--muted)">{{ $si['count'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:{{ $allCount > 0 ? ($si['count']/$allCount*100) : 0 }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Best Sellers -->
<div class="card" style="padding:0;overflow:hidden">
    <div style="padding:1.25rem 1.5rem;border-bottom:0.5px solid var(--border)">
        <div class="card-title" style="margin:0">Produk Terlaris (Periode Ini)</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Produk</th>
                <th>Terjual</th>
                <th>Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bestSellers as $i => $item)
            <tr>
                <td style="font-weight:500;color:var(--brown)">{{ $i+1 }}</td>
                <td style="font-weight:500">{{ $item->product->name ?? '—' }}</td>
                <td>{{ $item->total_sold }} pcs</td>
                <td>
                    @php $pct = $item->total_sold > 0 && $bestSellers->sum('total_sold') > 0 ? ($item->total_sold / $bestSellers->sum('total_sold') * 100) : 0; @endphp
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="progress-bar" style="width:100px;flex-shrink:0">
                            <div class="progress-fill" style="width:{{ $pct }}%"></div>
                        </div>
                        <span style="font-size:12px;color:var(--muted)">{{ number_format($pct,1) }}%</span>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:2rem">Belum ada data penjualan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Monthly Table -->
@if($monthlyReport->count())
<div class="card" style="padding:0;overflow:hidden">
    <div style="padding:1.25rem 1.5rem;border-bottom:0.5px solid var(--border)">
        <div class="card-title" style="margin:0">Rekap Bulanan</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Pesanan</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyReport as $row)
            <tr>
                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->locale('id')->isoFormat('MMMM Y') }}</td>
                <td>{{ $row->orders }} pesanan</td>
                <td style="font-weight:500">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Daily Sales
    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: @json($dailySales->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))),
            datasets: [{
                label: 'Pendapatan',
                data: @json($dailySales->pluck('total')),
                backgroundColor: '#9B6245',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { ticks: { callback: v => 'Rp '+(v/1000).toFixed(0)+'rb', font:{size:11} }, grid:{color:'rgba(0,0,0,0.05)'} },
                x: { ticks: { font:{size:11} }, grid:{display:false} }
            }
        }
    });

    // Payment Donut
    new Chart(document.getElementById('payChart'), {
        type: 'doughnut',
        data: {
            labels: ['COD','Transfer','QRIS'],
            datasets: [{
                data: [{{ $paymentRevenue['cod'] }}, {{ $paymentRevenue['transfer'] }}, {{ $paymentRevenue['qris'] }}],
                backgroundColor: ['#6B3A2A','#9B6245','#E8C49A'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            cutout: '65%'
        }
    });
</script>
@endpush
