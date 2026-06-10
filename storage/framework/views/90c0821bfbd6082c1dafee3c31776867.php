<?php $__env->startSection('title', 'Lacak Pesanan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .track-wrap { max-width: 640px; margin: 0 auto; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .page-sub { color: var(--muted); font-size: 15px; margin-bottom: 2rem; }
    .search-box { display: flex; gap: 10px; margin-bottom: 2rem; }
    .search-box input { flex: 1; padding: 12px 16px; font-family: 'DM Sans', sans-serif; font-size: 15px; border: 0.5px solid var(--border); border-radius: 10px; background: var(--card); color: var(--text); outline: none; }
    .search-box input:focus { border-color: var(--brown-light); }
    .btn-track { padding: 12px 22px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: background 0.15s; white-space: nowrap; }
    .btn-track:hover { background: var(--brown-light); }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .detail-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 9px 0; font-size: 14px; border-bottom: 0.5px solid var(--border); }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--muted); font-size: 13px; flex-shrink: 0; }
    .detail-value { font-weight: 500; text-align: right; }
    .timeline { display: flex; flex-direction: column; gap: 0; }
    .tl-step { display: flex; align-items: flex-start; gap: 14px; padding-bottom: 20px; position: relative; }
    .tl-step:last-child { padding-bottom: 0; }
    .tl-line { position: absolute; left: 13px; top: 30px; bottom: 0; width: 2px; background: var(--border); }
    .tl-line.done { background: var(--green-ok); }
    .tl-dot { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; margin-top: 2px; }
    .tl-done   { background: var(--green-ok); color: white; border: 2px solid var(--green-ok); }
    .tl-active { background: white; color: var(--accent); border: 2px solid var(--accent); }
    .tl-wait   { background: white; color: var(--muted); border: 2px solid var(--border); }
    .tl-cancelled { background: #FEE2E2; color: #991B1B; border: 2px solid #FECACA; }
    .tl-text h4 { font-size: 14px; font-weight: 500; color: var(--text); }
    .tl-text p  { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .empty-state { text-align: center; padding: 3rem; color: var(--muted); background: var(--card); border: 0.5px dashed var(--border); border-radius: 14px; }
    .badge { font-size: 12px; font-weight: 500; padding: 4px 12px; border-radius: 20px; }
    .badge-pending   { background: #FEF3C7; color: #92400E; }
    .badge-confirmed { background: #DBEAFE; color: #1E40AF; }
    .badge-ready     { background: #D1FAE5; color: #065F46; }
    .badge-completed { background: #D1FAE5; color: #065F46; }
    .badge-cancelled { background: #FEE2E2; color: #991B1B; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="track-wrap">
    <h1 class="page-title"><i class="ti ti-map-pin" style="font-size:28px;vertical-align:-3px"></i> Lacak Pesanan</h1>
    <p class="page-sub">Masukkan nomor pesananmu untuk melihat status pengerjaan.</p>

    
    <form method="GET" action="/track">
        <div class="search-box">
            <input type="text" name="order" placeholder="Contoh: BNB-XXXXXXXX"
                   value="<?php echo e(request('order')); ?>" autofocus>
            <button type="submit" class="btn-track">
                <i class="ti ti-search"></i> Lacak
            </button>
        </div>
    </form>

    <?php if(request('order')): ?>
        <?php if(isset($order)): ?>
            
            <?php
                $statusLabels = ['pending'=>'Menunggu Konfirmasi','confirmed'=>'Dikonfirmasi','ready'=>'Siap Pickup','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                $statusBadges = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','ready'=>'badge-ready','completed'=>'badge-completed','cancelled'=>'badge-cancelled'];

                $steps = [
                    ['key'=>'pending',   'label'=>'Pesanan Diterima',        'icon'=>'ti-circle-check',  'desc'=>'Pesanan kamu sudah masuk ke sistem kami'],
                    ['key'=>'confirmed', 'label'=>'Pembayaran Dikonfirmasi', 'icon'=>'ti-credit-card',   'desc'=>'Pembayaran telah kami verifikasi'],
                    ['key'=>'ready',     'label'=>'Selesai Dibuat',          'icon'=>'ti-package',       'desc'=>'Pesanan sudah siap diambil'],
                    ['key'=>'completed', 'label'=>'Selesai Diambil',         'icon'=>'ti-circle-check',  'desc'=>'Terima kasih! Pesanan selesai'],
                ];
                $flow = ['pending','confirmed','ready','completed'];
                $currIdx = array_search($order->status, $flow);
            ?>

            
            <?php if($order->status === 'ready'): ?>
            <div style="background:#D1FAE5;border:0.5px solid #A7F3D0;border-radius:10px;padding:14px 18px;margin-bottom:1.25rem;display:flex;align-items:center;gap:10px;color:#065F46;font-size:14px">
                <i class="ti ti-bell-ringing" style="font-size:20px"></i>
                <div>
                    <div style="font-weight:500">Pesananmu sudah siap! 🎉</div>
                    <div style="font-size:12px;margin-top:2px">Silakan pickup sesuai jadwal yang sudah kamu pilih.</div>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
                    <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:500;color:var(--brown)">Detail Pesanan</div>
                    <span class="badge <?php echo e($statusBadges[$order->status] ?? ''); ?>"><?php echo e($statusLabels[$order->status] ?? $order->status); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">No. Pesanan</span>
                    <span class="detail-value" style="font-family:monospace;font-size:15px"><?php echo e($order->order_number); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Pelanggan</span>
                    <span class="detail-value"><?php echo e($order->customer_name); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Produk</span>
                    <div style="text-align:right">
                        <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="font-size:13px;font-weight:500"><?php echo e($item->product->name ?? '—'); ?> × <?php echo e($item->quantity); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total</span>
                    <span class="detail-value" style="color:var(--brown)">Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Jadwal Pickup</span>
                    <span class="detail-value"><?php echo e(\Carbon\Carbon::parse($order->pickup_date)->locale('id')->isoFormat('D MMMM Y')); ?>, <?php echo e($order->pickup_time); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Pembayaran</span>
                    <span class="detail-value" style="text-transform:uppercase"><?php echo e($order->payment_method); ?></span>
                </div>
                <?php if($order->notes): ?>
                <div class="detail-row">
                    <span class="detail-label">Catatan</span>
                    <span class="detail-value" style="max-width:60%"><?php echo e($order->notes); ?></span>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="card">
                <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:500;color:var(--brown);margin-bottom:1.25rem">Status Pengerjaan</div>
                <div class="timeline">
                    <?php if($order->status === 'cancelled'): ?>
                        <div class="tl-step">
                            <div class="tl-dot tl-done"><i class="ti ti-circle-check" style="font-size:13px"></i></div>
                            <div class="tl-text">
                                <h4>Pesanan Diterima</h4>
                                <p><?php echo e($order->created_at->locale('id')->isoFormat('D MMM Y, HH:mm')); ?></p>
                            </div>
                        </div>
                        <div class="tl-step">
                            <div class="tl-dot tl-cancelled"><i class="ti ti-x" style="font-size:13px"></i></div>
                            <div class="tl-text">
                                <h4 style="color:#991B1B">Pesanan Dibatalkan</h4>
                                <p>Hubungi kami jika ada pertanyaan</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isDone   = $currIdx !== false && $i <= $currIdx;
                            $isActive = $currIdx !== false && $i == $currIdx;
                            $isLast   = $i === count($steps) - 1;
                        ?>
                        <div class="tl-step">
                            <?php if(!$isLast): ?>
                                <div class="tl-line <?php echo e($isDone && !$isActive ? 'done' : ''); ?>"></div>
                            <?php endif; ?>
                            <div class="tl-dot <?php echo e($isDone && !$isActive ? 'tl-done' : ($isActive ? 'tl-active' : 'tl-wait')); ?>">
                                <i class="ti <?php echo e($isDone && !$isActive ? 'ti-check' : $step['icon']); ?>" style="font-size:13px"></i>
                            </div>
                            <div class="tl-text">
                                <h4 style="<?php echo e(!$isDone ? 'color:var(--muted)' : ''); ?>"><?php echo e($step['label']); ?></h4>
                                <p>
                                    <?php if($isActive): ?>
                                        <?php echo e($step['desc']); ?>

                                    <?php elseif($isDone): ?>
                                        ✓ Selesai
                                    <?php else: ?>
                                        Menunggu
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
            </div>

            <div style="text-align:center;margin-top:1rem">
                <a href="/order/create" style="color:var(--brown-light);font-size:13px;text-decoration:none">
                    <i class="ti ti-plus" style="font-size:12px;vertical-align:-1px"></i> Buat pesanan baru
                </a>
            </div>

        <?php else: ?>
            
            <div class="empty-state">
                <div style="font-size:48px;margin-bottom:12px">🔍</div>
                <div style="font-weight:500;font-size:16px;margin-bottom:6px;color:var(--text)">Pesanan tidak ditemukan</div>
                <div style="font-size:13px">Periksa kembali nomor pesanan kamu. Format: <code style="background:var(--cream);padding:1px 6px;border-radius:4px">BNB-XXXXXXXX</code></div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        
        <div class="empty-state">
            <div style="font-size:48px;margin-bottom:12px">📦</div>
            <div style="font-weight:500;font-size:16px;margin-bottom:6px;color:var(--text)">Masukkan nomor pesananmu</div>
            <div style="font-size:13px">Nomor pesanan bisa kamu temukan di halaman sukses setelah memesan,<br>atau di notifikasi yang kamu terima.</div>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/track/index.blade.php ENDPATH**/ ?>