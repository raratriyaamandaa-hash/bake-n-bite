<?php $__env->startSection('title', 'Manajemen Pesanan'); ?>
<?php $__env->startSection('page-title', 'Manajemen Pesanan'); ?>

<?php $__env->startSection('content'); ?>

<div class="filter-row">
    <form method="GET" action="/admin/orders" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;width:100%">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / no. pesanan..."
               value="<?php echo e(request('search')); ?>" style="width:220px">
        <select name="status" class="form-control" style="width:160px">
            <option value="">Semua Status</option>
            <?php $__currentLoopData = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php echo e(request('status')==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <input type="date" name="date" class="form-control" value="<?php echo e(request('date')); ?>" style="width:160px">
        <button type="submit" class="btn btn-primary"><i class="ti ti-search"></i> Filter</button>
        <a href="/admin/orders" class="btn"><i class="ti ti-x"></i> Reset</a>
        <div style="flex:1"></div>
        <a href="/admin/reports/export?start_date=<?php echo e(request('date', now()->startOfMonth()->format('Y-m-d'))); ?>&end_date=<?php echo e(now()->format('Y-m-d')); ?>"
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
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $badges = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','ready'=>'badge-ready','completed'=>'badge-completed','cancelled'=>'badge-cancelled'];
                $labels = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
            ?>
            <tr>
                <td style="font-family:monospace;font-size:12px;color:var(--muted)"><?php echo e($order->order_number); ?></td>
                <td style="font-weight:500"><?php echo e($order->customer_name); ?></td>
                <td style="font-size:12px;color:var(--muted)"><?php echo e($order->customer_phone); ?></td>
                <td style="font-size:12px;max-width:160px">
                    <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($item->product->name ?? '—'); ?> × <?php echo e($item->quantity); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>
                <td style="font-weight:500">Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
                <td style="font-size:12px">
                    <?php echo e(\Carbon\Carbon::parse($order->pickup_date)->format('d M Y')); ?><br>
                    <span style="color:var(--muted)"><?php echo e($order->pickup_time); ?></span>
                </td>
                <td style="text-transform:uppercase;font-size:11px;font-weight:500"><?php echo e($order->payment_method); ?></td>
                <td><span class="badge <?php echo e($badges[$order->status] ?? ''); ?>"><?php echo e($labels[$order->status] ?? $order->status); ?></span></td>
                <td>
                    <a href="/admin/orders/<?php echo e($order->id); ?>/edit" class="btn btn-sm btn-primary">
                        <i class="ti ti-edit"></i> Edit
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="9" style="text-align:center;color:var(--muted);padding:3rem">
                    <i class="ti ti-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                    Tidak ada pesanan ditemukan
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if(method_exists($orders, 'links')): ?>
    <div style="margin-top:1rem"><?php echo e($orders->withQueryString()->links()); ?></div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>