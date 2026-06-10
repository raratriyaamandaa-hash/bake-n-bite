<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .product-detail { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; max-width: 900px; margin: 0 auto 3rem; align-items: start; }
    .product-img-wrap { background: var(--cream); border-radius: 16px; overflow: hidden; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; font-size: 120px; border: 0.5px solid var(--border); }
    .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .product-info { display: flex; flex-direction: column; gap: 1rem; }
    .product-name { font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 500; color: var(--brown); line-height: 1.2; }
    .product-price { font-size: 26px; font-weight: 500; color: var(--brown-light); }
    .product-desc { font-size: 15px; color: var(--muted); line-height: 1.7; }
    .product-meta { display: flex; flex-wrap: wrap; gap: 8px; }
    .meta-chip { font-size: 12px; padding: 4px 12px; border-radius: 20px; background: var(--cream); color: var(--brown); border: 0.5px solid var(--border); }
    .btn-order-big { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: var(--brown); color: #FDF6EC; border-radius: 12px; font-size: 16px; font-weight: 500; text-decoration: none; transition: background 0.15s; }
    .btn-order-big:hover { background: var(--brown-light); }
    .section-title { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 500; color: var(--brown); margin-bottom: 1rem; }
    .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
    .related-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; overflow: hidden; text-decoration: none; color: var(--text); transition: box-shadow 0.2s, transform 0.2s; }
    .related-card:hover { box-shadow: 0 6px 20px rgba(107,58,42,0.1); transform: translateY(-2px); }
    .related-img { height: 130px; background: var(--cream); display: flex; align-items: center; justify-content: center; font-size: 56px; overflow: hidden; }
    .related-img img { width: 100%; height: 100%; object-fit: cover; }
    .related-body { padding: 12px; }
    .related-name { font-weight: 500; font-size: 14px; margin-bottom: 4px; }
    .related-price { font-size: 14px; color: var(--brown-light); font-weight: 500; }
    .divider { height: 0.5px; background: var(--border); margin: 2.5rem 0; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div style="margin-bottom:1.25rem">
    <a href="/products" style="color:var(--muted);font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
        <i class="ti ti-arrow-left" style="font-size:14px"></i> Kembali ke Menu
    </a>
</div>

<div class="product-detail">
    
    <div class="product-img-wrap">
        <?php if($product->image): ?>
            <img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="<?php echo e($product->name); ?>">
        <?php else: ?>
            🍞
        <?php endif; ?>
    </div>

    
    <div class="product-info">
        <div>
            <div class="product-name"><?php echo e($product->name); ?></div>
            <div class="product-price" style="margin-top:8px">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
        </div>

        <div class="product-desc"><?php echo e($product->description); ?></div>

        <div class="product-meta">
            <?php if($product->is_ready_now): ?>
                <span class="meta-chip" style="background:#D1FAE5;color:#065F46;border-color:#A7F3D0">
                    <i class="ti ti-circle-check" style="font-size:11px;vertical-align:-1px"></i> Ready Now
                </span>
            <?php endif; ?>
            <?php if($product->is_pre_order): ?>
                <span class="meta-chip">
                    <i class="ti ti-clock" style="font-size:11px;vertical-align:-1px"></i>
                    Pre-Order <?php echo e($product->pre_order_days ? '(H-'.$product->pre_order_days.')' : ''); ?>

                </span>
            <?php endif; ?>
            <span class="meta-chip">
                <i class="ti ti-package" style="font-size:11px;vertical-align:-1px"></i>
                Stok: <?php echo e($product->stock > 0 ? $product->stock.' pcs' : 'Habis'); ?>

            </span>
        </div>

        <?php if($product->is_active && $product->stock > 0): ?>
            <a href="/order/create" class="btn-order-big">
                <i class="ti ti-shopping-bag"></i> Pesan Sekarang
            </a>
        <?php else: ?>
            <div style="padding:14px;background:#FEE2E2;border-radius:12px;color:#991B1B;font-size:14px;text-align:center">
                <i class="ti ti-alert-circle" style="vertical-align:-2px;margin-right:4px"></i>
                Produk ini sedang tidak tersedia
            </div>
        <?php endif; ?>

        <div style="background:var(--cream);border-radius:10px;padding:14px;font-size:13px;color:var(--muted)">
            <i class="ti ti-info-circle" style="vertical-align:-2px;margin-right:4px;color:var(--brown-light)"></i>
            Pesanan diproses H-1. Jika ada pertanyaan, hubungi kami lewat halaman <a href="/contact" style="color:var(--brown)">Kontak</a>.
        </div>
    </div>
</div>


<?php if($relatedProducts->count()): ?>
<div class="divider"></div>
<div class="section-title">Produk Lainnya</div>
<div class="related-grid">
    <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="/products/<?php echo e($related->slug); ?>" class="related-card">
        <div class="related-img">
            <?php if($related->image): ?>
                <img src="<?php echo e(asset('storage/'.$related->image)); ?>" alt="<?php echo e($related->name); ?>">
            <?php else: ?>
                🍰
            <?php endif; ?>
        </div>
        <div class="related-body">
            <div class="related-name"><?php echo e($related->name); ?></div>
            <div class="related-price">Rp <?php echo e(number_format($related->price, 0, ',', '.')); ?></div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/products/show.blade.php ENDPATH**/ ?>