<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #2C1A0E; background: #fff; }

    /* Header */
    .header { background: #6B3A2A; color: #FDF6EC; padding: 20px 24px; margin-bottom: 20px; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 22px; font-weight: bold; }
    .brand span { color: #E8C49A; }
    .header-meta { text-align: right; font-size: 10px; color: rgba(253,246,236,0.75); line-height: 1.6; }
    .report-title { font-size: 13px; margin-top: 6px; color: rgba(253,246,236,0.9); }

    /* Sections */
    .section { margin-bottom: 18px; }
    .section-title {
        font-size: 11px; font-weight: bold; text-transform: uppercase;
        letter-spacing: 0.08em; color: #6B3A2A;
        border-bottom: 1.5px solid #6B3A2A;
        padding-bottom: 4px; margin-bottom: 10px;
    }

    /* Metric grid */
    .metric-grid { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    .metric-grid td { width: 25%; padding: 10px 12px; border: 0.5px solid #e0cfc0; vertical-align: top; }
    .metric-label { font-size: 9px; color: #8B6E5A; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px; }
    .metric-value { font-size: 15px; font-weight: bold; color: #6B3A2A; }
    .metric-sub   { font-size: 9px; color: #8B6E5A; margin-top: 2px; }

    /* Summary table */
    .summary-table { width: 100%; border-collapse: collapse; }
    .summary-table tr td { padding: 7px 12px; border-bottom: 0.5px solid #ede0d0; font-size: 11px; }
    .summary-table tr:last-child td { border-bottom: none; font-weight: bold; font-size: 13px; color: #6B3A2A; border-top: 1.5px solid #6B3A2A; padding-top: 8px; }
    .summary-table .label { color: #8B6E5A; width: 60%; }
    .summary-table .value { text-align: right; }
    .summary-table .neg { color: #D4521E; }
    .summary-table .pos { color: #2D7A4F; font-weight: bold; }

    /* Data tables */
    .data-table { width: 100%; border-collapse: collapse; font-size: 10px; }
    .data-table th { background: #6B3A2A; color: #FDF6EC; padding: 7px 10px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 0.05em; }
    .data-table td { padding: 7px 10px; border-bottom: 0.5px solid #ede0d0; }
    .data-table tr:nth-child(even) td { background: #fdf6ec; }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table .right { text-align: right; }
    .data-table .center { text-align: center; }

    /* Two column */
    .two-col { width: 100%; border-collapse: collapse; }
    .two-col td { width: 50%; vertical-align: top; padding-right: 10px; }
    .two-col td:last-child { padding-right: 0; padding-left: 10px; }

    /* Payment badges */
    .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
    .badge-cod      { background: #FEF3C7; color: #92400E; }
    .badge-transfer { background: #DBEAFE; color: #1E40AF; }
    .badge-qris     { background: #EDE9FE; color: #5B21B6; }

    /* Footer */
    .footer { margin-top: 24px; padding-top: 10px; border-top: 0.5px solid #ede0d0; font-size: 9px; color: #8B6E5A; display: flex; justify-content: space-between; }

    /* Rank */
    .rank-1 { color: #B7791F; font-weight: bold; }
    .rank-2 { color: #718096; font-weight: bold; }
    .rank-3 { color: #C05621; font-weight: bold; }

    /* Progress bar (simple box) */
    .bar-wrap { background: #ede0d0; border-radius: 3px; height: 6px; width: 100px; display: inline-block; vertical-align: middle; }
    .bar-fill  { background: #6B3A2A; border-radius: 3px; height: 6px; }
</style>
</head>
<body>

{{-- Header --}}
<div class="header">
    <div class="header-top">
        <div>
            <div class="brand">🥐 Bake N <span>Bite</span></div>
            <div class="report-title">Laporan Penjualan</div>
        </div>
        <div class="header-meta">
            <div>Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></div>
            <div>Dicetak: {{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</div>
            <div>Dibuat oleh sistem Bake N Bite</div>
        </div>
    </div>
</div>

{{-- Metric Cards --}}
<div class="section">
    <div class="section-title">Ringkasan Utama</div>
    <table class="metric-grid">
        <tr>
            <td>
                <div class="metric-label">Total Pendapatan</div>
                <div class="metric-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="metric-label">Laba Bersih</div>
                <div class="metric-value" style="color:#2D7A4F">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
                <div class="metric-sub">Margin {{ number_format($profitMargin, 1) }}%</div>
            </td>
            <td>
                <div class="metric-label">Jumlah Transaksi</div>
                <div class="metric-value">{{ $totalOrders }}</div>
                <div class="metric-sub">pesanan selesai</div>
            </td>
            <td>
                <div class="metric-label">Rata-rata Transaksi</div>
                <div class="metric-value">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>
</div>

{{-- Dua Kolom: Keuangan + Produk Terlaris --}}
<table class="two-col" style="margin-bottom:18px">
<tr>
    {{-- Ringkasan Keuangan --}}
    <td>
        <div class="section-title">Ringkasan Keuangan</div>
        <table class="summary-table">
            <tr><td class="label">Total Pendapatan</td><td class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td></tr>
            <tr><td class="label">Biaya Bahan (40%)</td><td class="value neg">- Rp {{ number_format($totalCost, 0, ',', '.') }}</td></tr>
            <tr><td class="label">Laba Kotor</td><td class="value">Rp {{ number_format($grossProfit, 0, ',', '.') }}</td></tr>
            <tr><td class="label">Biaya Operasional</td><td class="value neg">- Rp {{ number_format($operationalCost, 0, ',', '.') }}</td></tr>
            <tr><td class="label">Laba Bersih</td><td class="value pos">Rp {{ number_format($netProfit, 0, ',', '.') }}</td></tr>
        </table>

        <div style="margin-top:14px">
            <div class="section-title">Metode Pembayaran</div>
            <table class="summary-table">
                <tr>
                    <td class="label">COD</td>
                    <td class="value">Rp {{ number_format($paymentRevenue['cod'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Transfer Bank</td>
                    <td class="value">Rp {{ number_format($paymentRevenue['transfer'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">QRIS</td>
                    <td class="value">Rp {{ number_format($paymentRevenue['qris'], 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </td>

    {{-- Produk Terlaris --}}
    <td>
        <div class="section-title">Produk Terlaris</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th class="center">#</th>
                    <th>Produk</th>
                    <th class="right">Terjual</th>
                    <th class="right">Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSold = $bestSellers->sum('total_sold'); @endphp
                @forelse($bestSellers as $i => $item)
                <tr>
                    <td class="center {{ $i==0 ? 'rank-1' : ($i==1 ? 'rank-2' : ($i==2 ? 'rank-3' : '')) }}">
                        {{ $i+1 }}
                    </td>
                    <td>{{ $item->product->name ?? '—' }}</td>
                    <td class="right"><strong>{{ $item->total_sold }}</strong> pcs</td>
                    <td class="right">
                        @php $pct = $totalSold > 0 ? ($item->total_sold / $totalSold * 100) : 0; @endphp
                        {{ number_format($pct, 1) }}%
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#8B6E5A">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:14px">
            <div class="section-title">Status Pesanan (Periode Ini)</div>
            <table class="summary-table">
                <tr><td class="label">Pending</td><td class="value">{{ $orderStatus['pending'] }}</td></tr>
                <tr><td class="label">Dikonfirmasi</td><td class="value">{{ $orderStatus['confirmed'] }}</td></tr>
                <tr><td class="label">Siap Pickup</td><td class="value">{{ $orderStatus['ready'] }}</td></tr>
                <tr><td class="label">Selesai</td><td class="value pos">{{ $orderStatus['completed'] }}</td></tr>
                <tr><td class="label">Dibatalkan</td><td class="value neg">{{ $orderStatus['cancelled'] }}</td></tr>
            </table>
        </div>
    </td>
</tr>
</table>

{{-- Detail Transaksi --}}
<div class="section">
    <div class="section-title">Detail Transaksi ({{ $orders->count() }} pesanan)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th class="right">Total</th>
                <th class="center">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td style="font-family:monospace;font-size:9px">{{ $order->order_number }}</td>
                <td><strong>{{ $order->customer_name }}</strong></td>
                <td style="white-space:nowrap">{{ $order->created_at->format('d/m/Y') }}</td>
                <td style="font-size:9px">
                    @foreach($order->orderItems as $item)
                        {{ $item->product->name ?? '—' }} ×{{ $item->quantity }}<br>
                    @endforeach
                </td>
                <td class="right"><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                <td class="center">
                    <span class="badge badge-{{ $order->payment_method }}">{{ strtoupper($order->payment_method) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#8B6E5A;padding:16px">Tidak ada transaksi di periode ini</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Footer --}}
<div class="footer">
    <div>Bake N Bite — Laporan Otomatis</div>
    <div>Periode: {{ $startDate }} s/d {{ $endDate }}</div>
    <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
</div>

</body>
</html>
