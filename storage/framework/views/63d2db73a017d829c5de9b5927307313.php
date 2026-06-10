<?php $__env->startSection('title', 'Edit Pesanan'); ?>
<?php $__env->startSection('page-title', 'Edit Pesanan — ' . $order->order_number); ?>

<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;gap:12px;margin-bottom:1.5rem">
    <a href="/admin/orders" class="btn btn-sm"><i class="ti ti-arrow-left"></i> Kembali</a>
</div>

<div class="two-col">
    <!-- Order Details -->
    <div class="card">
        <div class="card-title">Detail Pesanan</div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;font-size:13px;margin-bottom:1.25rem">
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">No. Pesanan</div>
                <div style="font-family:monospace;font-weight:500"><?php echo e($order->order_number); ?></div>
            </div>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Tanggal Pesan</div>
                <div><?php echo e($order->created_at->format('d M Y, H:i')); ?></div>
            </div>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Pelanggan</div>
                <div style="font-weight:500"><?php echo e($order->customer_name); ?></div>
            </div>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Telepon</div>
                <div><?php echo e($order->customer_phone); ?></div>
            </div>
            <?php if($order->customer_email): ?>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Email</div>
                <div><?php echo e($order->customer_email); ?></div>
            </div>
            <?php endif; ?>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Pickup</div>
                <div><?php echo e(\Carbon\Carbon::parse($order->pickup_date)->format('d M Y')); ?>, <?php echo e($order->pickup_time); ?></div>
            </div>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Metode Bayar</div>
                <div style="text-transform:uppercase;font-weight:500"><?php echo e($order->payment_method); ?></div>
            </div>
            <div>
                <div style="color:var(--muted);font-size:11px;margin-bottom:2px">Total</div>
                <div style="font-weight:500;font-size:15px;color:var(--brown)">Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></div>
            </div>
        </div>

        <?php if($order->notes): ?>
        <div style="background:var(--cream);border-radius:8px;padding:12px;font-size:13px;color:var(--muted)">
            <div style="font-weight:500;color:var(--text);margin-bottom:4px">Catatan:</div>
            <?php echo e($order->notes); ?>

        </div>
        <?php endif; ?>

        <!-- Items -->
        <div style="margin-top:1.25rem">
            <div style="font-size:13px;font-weight:500;color:var(--brown);margin-bottom:8px">Item Pesanan</div>
            <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:0.5px solid var(--border);font-size:13px">
                <div>
                    <span style="font-weight:500"><?php echo e($item->product->name ?? '(Produk Dihapus)'); ?></span>
                    <span style="color:var(--muted);margin-left:6px">× <?php echo e($item->quantity); ?></span>
                </div>
                <span>Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;justify-content:space-between;padding:10px 0 0;font-size:15px;font-weight:500;color:var(--brown)">
                <span>Total</span>
                <span>Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
            </div>
        </div>
    </div>

    <!-- Update Status -->
    <div>
        <div class="card">
            <div class="card-title">Update Status</div>
            <form method="POST" action="/admin/orders/<?php echo e($order->id); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="form-group">
                    <label class="form-label">Status Pesanan</label>
                    <select name="status" class="form-control">
                        <?php $__currentLoopData = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>" <?php echo e($order->status==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="payment_status" class="form-control">
                        <?php $__currentLoopData = ['pending'=>'Belum Dibayar','paid'=>'Sudah Dibayar','failed'=>'Gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>" <?php echo e($order->payment_status==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Tracking Timeline -->
        <div class="card">
            <div class="card-title">Status Pengerjaan</div>
            <?php
                $steps = [
                    ['key'=>'pending',   'label'=>'Pesanan Diterima',        'icon'=>'ti-circle-check'],
                    ['key'=>'confirmed', 'label'=>'Pembayaran Dikonfirmasi', 'icon'=>'ti-credit-card'],
                    ['key'=>'ready',     'label'=>'Siap Pickup',             'icon'=>'ti-package'],
                    ['key'=>'completed', 'label'=>'Selesai',                 'icon'=>'ti-circle-check'],
                ];
                $order_flow = ['pending','confirmed','ready','completed'];
                $current_idx = array_search($order->status, $order_flow);
            ?>
            <div style="display:flex;flex-direction:column;gap:0">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isDone   = $current_idx !== false && $i <= $current_idx;
                    $isActive = $current_idx !== false && $i == $current_idx;
                ?>
                <div style="display:flex;align-items:flex-start;gap:12px;padding-bottom:<?php echo e($i < count($steps)-1 ? '16px' : '0'); ?>;position:relative">
                    <?php if($i < count($steps)-1): ?>
                        <div style="position:absolute;left:13px;top:28px;bottom:0;width:2px;background:<?php echo e($isDone && !$isActive ? '#2D7A4F' : 'var(--border)'); ?>"></div>
                    <?php endif; ?>
                    <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;
                        <?php echo e($isDone ? 'background:'.($isActive ? 'white' : '#2D7A4F').';color:'.($isActive ? 'var(--accent)' : 'white').';border:2px solid '.($isActive ? 'var(--accent)' : '#2D7A4F') : 'background:white;color:var(--muted);border:2px solid var(--border)'); ?>">
                        <i class="ti <?php echo e($isDone && !$isActive ? 'ti-check' : $step['icon']); ?>" style="font-size:13px"></i>
                    </div>
                    <div style="padding-top:4px">
                        <div style="font-size:13px;font-weight:<?php echo e($isActive ? '500' : '400'); ?>;color:<?php echo e($isDone ? 'var(--text)' : 'var(--muted)'); ?>"><?php echo e($step['label']); ?></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($order->status === 'cancelled'): ?>
                <div style="display:flex;align-items:center;gap:12px;padding-top:8px">
                    <div style="width:28px;height:28px;border-radius:50%;background:#FEE2E2;color:#991B1B;border:2px solid #FECACA;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-x" style="font-size:13px"></i>
                    </div>
                    <div style="font-size:13px;font-weight:500;color:#991B1B">Pesanan Dibatalkan</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/admin/orders/edit.blade.php ENDPATH**/ ?>