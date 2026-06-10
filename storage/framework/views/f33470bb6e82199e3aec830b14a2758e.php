<?php $__env->startSection('title', 'Bake N Bite — Roti & Kue Artisan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Hero */
    .hero {
        background: linear-gradient(135deg, var(--brown) 0%, #8B4A35 60%, #A05A3A 100%);
        border-radius: 16px;
        padding: 4rem 3rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        margin-bottom: 3rem;
        overflow: hidden;
        position: relative;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 280px; height: 280px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
    }
    .hero-text { flex: 1; z-index: 1; }
    .hero-eyebrow { font-size: 13px; font-weight: 500; color: var(--warm); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; }
    .hero-title { font-family: 'Playfair Display', serif; font-size: 44px; font-weight: 600; color: #FDF6EC; line-height: 1.15; margin-bottom: 16px; }
    .hero-title span { color: var(--warm); }
    .hero-sub { font-size: 16px; color: rgba(253,246,236,0.75); line-height: 1.6; margin-bottom: 2rem; max-width: 440px; }
    .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-hero { display: inline-flex; align-items: center; gap: 8px; padding: 13px 26px; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; text-decoration: none; transition: all 0.2s; }
    .btn-hero-primary { background: var(--warm); color: var(--brown); }
    .btn-hero-primary:hover { background: #F0D4A8; transform: translateY(-1px); }
    .btn-hero-outline { background: rgba(255,255,255,0.1); color: #FDF6EC; border: 1px solid rgba(255,255,255,0.3); }
    .btn-hero-outline:hover { background: rgba(255,255,255,0.18); }
    .hero-emoji { font-size: 120px; z-index: 1; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.2)); }

    /* Section */
    .section-header { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 1.5rem; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 500; color: var(--brown); }
    .section-link { font-size: 13px; color: var(--brown-light); text-decoration: none; }
    .section-link:hover { text-decoration: underline; }

    /* Product cards */
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1rem; margin-bottom: 3rem; }
    .product-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; text-decoration: none; color: var(--text); }
    .product-card:hover { box-shadow: 0 8px 24px rgba(107,58,42,0.12); transform: translateY(-2px); }
    .product-img { height: 170px; background: var(--cream); display: flex; align-items: center; justify-content: center; font-size: 72px; position: relative; }
    .product-badge { position: absolute; top: 10px; left: 10px; font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 20px; background: var(--brown); color: #FDF6EC; }
    .product-body { padding: 14px 16px; }
    .product-name { font-weight: 500; font-size: 15px; margin-bottom: 4px; }
    .product-desc { font-size: 12px; color: var(--muted); line-height: 1.5; margin-bottom: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .product-footer { display: flex; align-items: center; justify-content: space-between; }
    .product-price { font-size: 16px; font-weight: 500; color: var(--brown); }
    .product-stock { font-size: 11px; color: var(--muted); }

    /* Features strip */
    .features { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 3rem; }
    .feature-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1.25rem; text-align: center; }
    .feature-icon { font-size: 32px; margin-bottom: 8px; }
    .feature-title { font-weight: 500; font-size: 14px; margin-bottom: 4px; color: var(--brown); }
    .feature-desc { font-size: 12px; color: var(--muted); line-height: 1.5; }

    /* CTA banner */
    .cta-banner { background: var(--cream); border: 0.5px solid var(--border); border-radius: 14px; padding: 2.5rem; text-align: center; margin-bottom: 3rem; }
    .cta-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 500; color: var(--brown); margin-bottom: 10px; }
    .cta-sub { font-size: 15px; color: var(--muted); margin-bottom: 1.5rem; }
    .btn-cta { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: var(--brown); color: #FDF6EC; border-radius: 10px; font-size: 15px; font-weight: 500; text-decoration: none; transition: background 0.15s; }
    .btn-cta:hover { background: var(--brown-light); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="hero">
    <div class="hero-text">
        <div class="hero-eyebrow">🏠 Homemade with love</div>
        <h1 class="hero-title">Roti & Kue <span>Artisan</span><br>Langsung dari Dapur Kami</h1>
        <p class="hero-sub">Dibuat segar setiap hari dengan bahan pilihan. Pesan sekarang, ambil sesuai jadwalmu.</p>
        <div class="hero-actions">
            <a href="/order/create" class="btn-hero btn-hero-primary">
                <i class="ti ti-shopping-bag"></i> Pesan Sekarang
            </a>
            <a href="/products" class="btn-hero btn-hero-outline">
                <i class="ti ti-bread"></i> Lihat Menu
            </a>
        </div>
    </div>
    <div class="hero-emoji">🥐</div>
</div>


<div class="features">
    <div class="feature-card">
        <div class="feature-icon">🌾</div>
        <div class="feature-title">Bahan Segar</div>
        <div class="feature-desc">Dibuat setiap hari dari bahan-bahan pilihan berkualitas</div>
    </div>
    <div class="feature-card">
        <div class="feature-icon">📦</div>
        <div class="feature-title">Pre-Order</div>
        <div class="feature-desc">Pesan H-1, ambil sendiri sesuai jadwal yang kamu pilih</div>
    </div>
    <div class="feature-card">
        <div class="feature-icon">📍</div>
        <div class="feature-title">Lacak Pesanan</div>
        <div class="feature-desc">Pantau status pengerjaanmu secara real-time</div>
    </div>
    <div class="feature-card">
        <div class="feature-icon">💳</div>
        <div class="feature-title">Bayar Fleksibel</div>
        <div class="feature-desc">COD, Transfer Bank, atau QRIS tersedia</div>
    </div>
</div>


<?php if($readyProducts->count()): ?>
<div class="section-header">
    <h2 class="section-title">✨ Tersedia Sekarang</h2>
    <a href="/products" class="section-link">Lihat semua →</a>
</div>
<div class="product-grid">
    <?php $__currentLoopData = $readyProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="/products/<?php echo e($p->slug); ?>" class="product-card">
        <div class="product-img">
            <?php if($p->image): ?>
                <img src="<?php echo e(asset('storage/'.$p->image)); ?>" alt="<?php echo e($p->name); ?>"
                     style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <div style="font-size:72px">🍞</div>
            <?php endif; ?>
            <span class="product-badge">Ready Now</span>
        </div>
        <div class="product-body">
            <div class="product-name"><?php echo e($p->name); ?></div>
            <div class="product-desc"><?php echo e($p->description); ?></div>
            <div class="product-footer">
                <div class="product-price">Rp <?php echo e(number_format($p->price, 0, ',', '.')); ?></div>
                <div class="product-stock">Stok: <?php echo e($p->stock); ?></div>
            </div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>


<div class="section-header">
    <h2 class="section-title">Menu Terbaru</h2>
    <a href="/products" class="section-link">Lihat semua →</a>
</div>
<div class="product-grid">
    <?php $__empty_1 = true; $__currentLoopData = $allProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <a href="/products/<?php echo e($p->slug); ?>" class="product-card">
        <div class="product-img">
            <?php if($p->image): ?>
                <img src="<?php echo e(asset('storage/'.$p->image)); ?>" alt="<?php echo e($p->name); ?>"
                     style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <div style="font-size:72px">🍰</div>
            <?php endif; ?>
            <?php if(!$p->is_active || $p->stock == 0): ?>
                <span class="product-badge" style="background:#991B1B">Habis</span>
            <?php endif; ?>
        </div>
        <div class="product-body">
            <div class="product-name"><?php echo e($p->name); ?></div>
            <div class="product-desc"><?php echo e($p->description); ?></div>
            <div class="product-footer">
                <div class="product-price">Rp <?php echo e(number_format($p->price, 0, ',', '.')); ?></div>
                <?php if($p->is_pre_order): ?>
                    <div class="product-stock" style="color:var(--brown-light)">Pre-order</div>
                <?php endif; ?>
            </div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div style="grid-column:1/-1;text-align:center;color:var(--muted);padding:3rem">
        Produk segera hadir.
    </div>
    <?php endif; ?>
</div>


<div class="cta-banner">
    <div class="cta-title">Sudah punya pesanan?</div>
    <div class="cta-sub">Lacak status pengerjaan pesananmu secara real-time.</div>
    <a href="/track" class="btn-cta"><i class="ti ti-map-pin"></i> Lacak Pesanan</a>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/home.blade.php ENDPATH**/ ?>