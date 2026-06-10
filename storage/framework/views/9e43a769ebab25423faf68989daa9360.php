<?php $__env->startSection('title', 'Laporan Penjualan'); ?>
<?php $__env->startSection('page-title', 'Laporan Penjualan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .summary-row { display:flex;justify-content:space-between;align-items:center;padding:8px 0;font-size:13px;border-bottom:0.5px solid var(--border); }
    .summary-row:last-child { border-bottom:none;font-weight:500;font-size:15px;padding-top:12px; }
    .donut-legend { display:flex;flex-direction:column;gap:10px;justify-content:center; }
    .legend-item { display:flex;align-items:center;gap:8px;font-size:13px; }
    .legend-dot { width:10px;height:10px;border-radius:2px;flex-shrink:0; }
    .chart-row { display:flex;gap:1.5rem;align-items:center; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Filter -->
<div class="filter-row">
    <form method="GET" action="/admin/reports" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;width:100%">
        <label style="font-size:13px;color:var(--muted)">Periode:</label>
        <input type="date" name="start_date" class="form-control" value="<?php echo e($startDate); ?>" style="width:160px">
        <span style="font-size:13px;color:var(--muted)">s/d</span>
        <input type="date" name="end_date" class="form-control" value="<?php echo e($endDate); ?>" style="width:160px">
        <button type="submit" class="btn btn-primary"><i class="ti ti-refresh"></i> Update</button>
        <div style="flex:1"></div>
        <a href="/admin/reports/export?start_date=<?php echo e($startDate); ?>&end_date=<?php echo e($endDate); ?>" class="btn">
            <i class="ti ti-download"></i> Export CSV
        </a>
    </form>
</div>

<!-- Metric Cards -->
<div class="metric-grid">
    <div class="metric-card">
        <i class="ti ti-receipt metric-icon"></i>
        <div class="metric-label">Total Pendapatan</div>
        <div class="metric-value">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></div>
    </div>
    <div class="metric-card">
        <i class="ti ti-trending-up metric-icon"></i>
        <div class="metric-label">Laba Bersih</div>
        <div class="metric-value" style="color:var(--green-ok)">Rp <?php echo e(number_format($netProfit, 0, ',', '.')); ?></div>
    </div>
    <div class="metric-card">
        <i class="ti ti-shopping-cart metric-icon"></i>
        <div class="metric-label">Jumlah Transaksi</div>
        <div class="metric-value"><?php echo e($totalOrders); ?></div>
    </div>
    <div class="metric-card">
        <i class="ti ti-coins metric-icon"></i>
        <div class="metric-label">Rata-rata Transaksi</div>
        <div class="metric-value">Rp <?php echo e(number_format($averageOrderValue, 0, ',', '.')); ?></div>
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
                    COD — Rp <?php echo e(number_format($paymentRevenue['cod'], 0, ',', '.')); ?>

                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#9B6245"></div>
                    Transfer — Rp <?php echo e(number_format($paymentRevenue['transfer'], 0, ',', '.')); ?>

                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#E8C49A"></div>
                    QRIS — Rp <?php echo e(number_format($paymentRevenue['qris'], 0, ',', '.')); ?>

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
                <span>Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Biaya Bahan (40%)</span>
                <span style="color:var(--accent)">- Rp <?php echo e(number_format($totalCost, 0, ',', '.')); ?></span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Laba Kotor</span>
                <span>Rp <?php echo e(number_format($grossProfit, 0, ',', '.')); ?></span>
            </div>
            <div class="summary-row">
                <span style="color:var(--muted)">Biaya Operasional</span>
                <span style="color:var(--accent)">- Rp <?php echo e(number_format($operationalCost, 0, ',', '.')); ?></span>
            </div>
            <div class="summary-row">
                <span>Laba Bersih</span>
                <span style="color:var(--green-ok)">Rp <?php echo e(number_format($netProfit, 0, ',', '.')); ?></span>
            </div>
            <div style="margin-top:12px;padding:10px 14px;background:var(--cream);border-radius:8px;font-size:13px;display:flex;justify-content:space-between">
                <span style="color:var(--muted)">Margin Laba</span>
                <span style="font-weight:500;color:<?php echo e($profitMargin > 0 ? 'var(--green-ok)' : 'var(--accent)'); ?>">
                    <?php echo e(number_format($profitMargin, 1)); ?>%
                </span>
            </div>
        </div>
    </div>

    <!-- Order Status Breakdown -->
    <div class="card">
        <div class="card-title">Status Pesanan</div>
        <?php
            $statusItems = [
                ['label'=>'Pending',      'count'=>$orderStatus['pending'],   'color'=>'#92400E','bg'=>'#FEF3C7'],
                ['label'=>'Dikonfirmasi', 'count'=>$orderStatus['confirmed'], 'color'=>'#1E40AF','bg'=>'#DBEAFE'],
                ['label'=>'Siap Pickup',  'count'=>$orderStatus['ready'],     'color'=>'#065F46','bg'=>'#D1FAE5'],
                ['label'=>'Selesai',      'count'=>$orderStatus['completed'], 'color'=>'#065F46','bg'=>'#D1FAE5'],
                ['label'=>'Dibatalkan',   'count'=>$orderStatus['cancelled'], 'color'=>'#991B1B','bg'=>'#FEE2E2'],
            ];
            $allCount = array_sum(array_column($statusItems, 'count'));
        ?>
        <div style="display:flex;flex-direction:column;gap:12px">
            <?php $__currentLoopData = $statusItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px">
                    <span style="display:flex;align-items:center;gap:6px">
                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:<?php echo e($si['bg']); ?>;border:1.5px solid <?php echo e($si['color']); ?>"></span>
                        <?php echo e($si['label']); ?>

                    </span>
                    <span style="color:var(--muted)"><?php echo e($si['count']); ?></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?php echo e($allCount > 0 ? ($si['count']/$allCount*100) : 0); ?>%"></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php $__empty_1 = true; $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td style="font-weight:500;color:var(--brown)"><?php echo e($i+1); ?></td>
                <td style="font-weight:500"><?php echo e($item->product->name ?? '—'); ?></td>
                <td><?php echo e($item->total_sold); ?> pcs</td>
                <td>
                    <?php $pct = $item->total_sold > 0 && $bestSellers->sum('total_sold') > 0 ? ($item->total_sold / $bestSellers->sum('total_sold') * 100) : 0; ?>
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="progress-bar" style="width:100px;flex-shrink:0">
                            <div class="progress-fill" style="width:<?php echo e($pct); ?>%"></div>
                        </div>
                        <span style="font-size:12px;color:var(--muted)"><?php echo e(number_format($pct,1)); ?>%</span>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:2rem">Belum ada data penjualan</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Monthly Table -->
<?php if($monthlyReport->count()): ?>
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
            <?php $__currentLoopData = $monthlyReport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $row->month)->locale('id')->isoFormat('MMMM Y')); ?></td>
                <td><?php echo e($row->orders); ?> pesanan</td>
                <td style="font-weight:500">Rp <?php echo e(number_format($row->revenue, 0, ',', '.')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Daily Sales
    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dailySales->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')), 15, 512) ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?php echo json_encode($dailySales->pluck('total'), 15, 512) ?>,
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
                data: [<?php echo e($paymentRevenue['cod']); ?>, <?php echo e($paymentRevenue['transfer']); ?>, <?php echo e($paymentRevenue['qris']); ?>],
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>