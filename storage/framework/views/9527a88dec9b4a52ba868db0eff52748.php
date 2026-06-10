<?php $__env->startSection('title', 'Pesanan Berhasil'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .success-wrap { max-width: 560px; margin: 0 auto; text-align: center; }
    .success-icon { font-size: 72px; margin-bottom: 1rem; animation: pop 0.4s ease; }
    @keyframes pop { 0%{transform:scale(0.5);opacity:0} 80%{transform:scale(1.1)} 100%{transform:scale(1);opacity:1} }
    .success-title { font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .success-sub { color: var(--muted); font-size: 15px; margin-bottom: 2rem; }
    .order-num-big { font-family: monospace; font-size: 22px; font-weight: 700; color: var(--brown); background: var(--cream); padding: 10px 24px; border-radius: 10px; display: inline-block; margin-bottom: 1.75rem; letter-spacing: 2px; border: 0.5px solid var(--border); }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; margin-bottom: 1.25rem; text-align: left; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 500; color: var(--brown); margin-bottom: 1rem; }
    .detail-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 13px; border-bottom: 0.5px solid var(--border); }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--muted); }
    .detail-value { font-weight: 500; text-align: right; }

    /* Timeline */
    .timeline { display: flex; justify-content: space-between; position: relative; margin: 0.5rem 0 1rem; }
    .timeline::before { content: ''; position: absolute; top: 14px; left: 8%; right: 8%; height: 2px; background: var(--border); z-index: 0; }
    .tl-step { display: flex; flex-direction: column; align-items: center; gap: 6px; z-index: 1; flex: 1; }
    .tl-dot { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; }
    .tl-dot.done   { background: var(--green-ok); border: 2px solid var(--green-ok); color: white; }
    .tl-dot.active { background: white; border: 2px solid var(--accent); color: var(--accent); }
    .tl-dot.wait   { background: white; border: 2px solid var(--border); color: var(--muted); }
    .tl-label { font-size: 11px; color: var(--muted); text-align: center; max-width: 70px; line-height: 1.3; }

    /* Buttons */
    .action-row { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem; }
    .btn { display: inline-flex; align-items: center; gap: 7px; padding: 11px 22px; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 500; text-decoration: none; cursor: pointer; transition: all 0.15s; border: none; }
    .btn-wa-admin    { background: #25D366; color: white; }
    .btn-wa-admin:hover { background: #1DB954; }
    .btn-wa-customer { background: #128C7E; color: white; }
    .btn-wa-customer:hover { background: #0e7066; }
    .btn-track   { background: var(--brown); color: #FDF6EC; }
    .btn-track:hover { background: var(--brown-light); }
    .btn-outline { background: var(--card); color: var(--brown); border: 0.5px solid var(--border); }
    .btn-outline:hover { background: var(--cream); }

    /* Info box */
    .info-box { border-radius: 10px; padding: 12px 16px; font-size: 13px; margin-bottom: 1.25rem; display: flex; align-items: flex-start; gap: 10px; }
    .info-box-yellow { background: #FEF3C7; border: 0.5px solid #FCD34D; color: #92400E; }
    .info-box-green  { background: #D1FAE5; border: 0.5px solid #A7F3D0; color: #065F46; }

    /* Payment info */
    .pay-detail { background: var(--cream); border-radius: 10px; padding: 14px 16px; font-size: 13px; }
    .pay-detail strong { color: var(--brown); display: block; margin-bottom: 6px; }
    .pay-detail p { color: var(--muted); margin: 2px 0; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="success-wrap">

    <div class="success-icon">🎉</div>
    <div class="success-title">Pesanan Berhasil Dibuat!</div>
    <div class="success-sub">Terima kasih, <strong><?php echo e($order->customer_name); ?></strong>! Pesananmu sudah kami terima.</div>

    <div class="order-num-big"><?php echo e($order->order_number); ?></div>

    
    <?php if($order->payment_method === 'transfer'): ?>
    <div class="info-box info-box-yellow">
        <i class="ti ti-alert-triangle" style="font-size:20px;flex-shrink:0;margin-top:1px"></i>
        <div>
            <div style="font-weight:500;margin-bottom:4px">Selesaikan pembayaran dalam 2 jam!</div>
            <div class="pay-detail" style="margin-top:6px;background:rgba(255,255,255,0.6)">
                <strong>Info Transfer:</strong>
                <p>BCA: 1234567890 a/n Bake N Bite</p>
                <p>BRI: 0987654321 a/n Bake N Bite</p>
                <p style="margin-top:6px;font-weight:500">Nominal: Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></p>
                <p>Kirim bukti transfer ke WhatsApp admin.</p>
            </div>
        </div>
    </div>
    <?php elseif($order->payment_method === 'qris'): ?>
    <div class="info-box info-box-yellow">
        <i class="ti ti-qrcode" style="font-size:20px;flex-shrink:0;margin-top:1px"></i>
        <div>
            <div style="font-weight:500;margin-bottom:2px">Bayar via QRIS</div>
            <div>Scan QRIS di toko saat pickup atau hubungi admin untuk QRIS online.</div>
        </div>
    </div>
    <?php else: ?>
    <div class="info-box info-box-green">
        <i class="ti ti-cash" style="font-size:20px;flex-shrink:0;margin-top:1px"></i>
        <div>
            <div style="font-weight:500;margin-bottom:2px">Bayar saat pickup</div>
            <div>Siapkan uang pas <strong>Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></strong> saat mengambil pesanan.</div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="card">
        <div class="card-title">Status Pengerjaan</div>
        <div class="timeline">
            <div class="tl-step">
                <div class="tl-dot done"><i class="ti ti-check" style="font-size:13px"></i></div>
                <div class="tl-label">Pesanan Diterima</div>
            </div>
            <div class="tl-step">
                <div class="tl-dot active"><i class="ti ti-clock" style="font-size:13px"></i></div>
                <div class="tl-label">Sedang Diproses</div>
            </div>
            <div class="tl-step">
                <div class="tl-dot wait"><i class="ti ti-package" style="font-size:13px"></i></div>
                <div class="tl-label">Siap Pickup</div>
            </div>
            <div class="tl-step">
                <div class="tl-dot wait"><i class="ti ti-circle-check" style="font-size:13px"></i></div>
                <div class="tl-label">Selesai</div>
            </div>
        </div>
    </div>

    
    <div class="card">
        <div class="card-title">Detail Pesanan</div>
        <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="detail-row">
            <span class="detail-label"><?php echo e($item->product->name ?? '—'); ?> × <?php echo e($item->quantity); ?></span>
            <span class="detail-value">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="detail-row" style="font-size:15px;font-weight:600;color:var(--brown)">
            <span>Total</span>
            <span>Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
        </div>
    </div>

    
    <div class="card">
        <div class="card-title">Info Pickup</div>
        <div class="detail-row">
            <span class="detail-label">Tanggal</span>
            <span class="detail-value"><?php echo e(\Carbon\Carbon::parse($order->pickup_date)->locale('id')->isoFormat('dddd, D MMMM Y')); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Jam</span>
            <span class="detail-value"><?php echo e($order->pickup_time); ?> WIB</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Pembayaran</span>
            <span class="detail-value" style="text-transform:uppercase"><?php echo e($order->payment_method); ?></span>
        </div>
        <?php if($order->notes): ?>
        <div class="detail-row">
            <span class="detail-label">Catatan</span>
            <span class="detail-value"><?php echo e($order->notes); ?></span>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="action-row">
        
        <?php
            $adminPhone = env('ADMIN_WHATSAPP_NUMBER', '6281234567890');
            $adminMsg   = "Halo min, saya mau konfirmasi pesanan *{$order->order_number}* atas nama *{$order->customer_name}*. Total Rp " . number_format($order->total_price, 0, ',', '.') . ". Terima kasih!";
            $waAdminUrl = 'https://wa.me/' . $adminPhone . '?text=' . rawurlencode($adminMsg);
        ?>
        <a href="<?php echo e($waAdminUrl); ?>" target="_blank" class="btn btn-wa-admin">
            <i class="ti ti-brand-whatsapp"></i> Chat Admin WA
        </a>

        <a href="<?php echo e(url('/track?order=' . $order->order_number)); ?>" class="btn btn-track">
            <i class="ti ti-map-pin"></i> Lacak Pesanan
        </a>

        <a href="/products" class="btn btn-outline">
            <i class="ti ti-bread"></i> Belanja Lagi
        </a>
    </div>

    <div style="margin-top:1.5rem;font-size:12px;color:var(--muted)">
        Simpan nomor pesananmu: <strong><?php echo e($order->order_number); ?></strong>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/checkout/success.blade.php ENDPATH**/ ?>