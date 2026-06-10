<?php $__env->startSection('title', 'Menu Produk'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .page-header { margin-bottom: 2rem; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .page-sub { color: var(--muted); font-size: 15px; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
    .product-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; text-decoration: none; color: var(--text); display: flex; flex-direction: column; }
    .product-card:hover { box-shadow: 0 8px 24px rgba(107,58,42,0.12); transform: translateY(-2px); }
    .product-img { height: 180px; background: var(--cream); display: flex; align-items: center; justify-content: center; font-size: 80px; position: relative; overflow: hidden; }
    .product-img img { width: 100%; height: 100%; object-fit: cover; }
    .product-badge { position: absolute; top: 10px; left: 10px; font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 20px; }
    .badge-ready { background: var(--brown); color: #FDF6EC; }
    .badge-preorder { background: var(--warm); color: var(--brown); }
    .badge-sold { background: #FEE2E2; color: #991B1B; }
    .product-body { padding: 14px 16px; flex: 1; display: flex; flex-direction: column; }
    .product-name { font-weight: 500; font-size: 15px; margin-bottom: 6px; }
    .product-desc { font-size: 13px; color: var(--muted); line-height: 1.5; margin-bottom: 12px; flex: 1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .product-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 10px; border-top: 0.5px solid var(--border); }
    .product-price { font-size: 17px; font-weight: 500; color: var(--brown); }
    .btn-order { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; background: var(--brown); color: #FDF6EC; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; transition: background 0.15s; }
    .btn-order:hover { background: var(--brown-light); }
    .btn-order-disabled { background: #E5E7EB; color: #9CA3AF; cursor: not-allowed; }
    .empty-state { text-align: center; padding: 4rem; color: var(--muted); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="page-title">Menu Kami 🍞</h1>
    <p class="page-sub">Dibuat segar setiap hari — pilih favoritmu dan pesan sekarang!</p>
</div>

<div class="product-grid">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="product-card">
        <div class="product-img">
            <?php if($product->image): ?>
                <img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="<?php echo e($product->name); ?>">
            <?php else: ?>
                <div style="font-size:80px">🍰</div>
            <?php endif; ?>
            <?php if(!$product->is_active || $product->stock == 0): ?>
                <span class="product-badge badge-sold">Habis</span>
            <?php elseif($product->is_ready_now): ?>
                <span class="product-badge badge-ready">Ready Now</span>
            <?php elseif($product->is_pre_order): ?>
                <span class="product-badge badge-preorder">Pre-Order</span>
            <?php endif; ?>
        </div>
        <div class="product-body">
            <div class="product-name"><?php echo e($product->name); ?></div>
            <div class="product-desc"><?php echo e($product->description); ?></div>
            <div class="product-footer">
                <div class="product-price">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                <?php if($product->is_active && $product->stock > 0): ?>
                    <a href="/order/create" class="btn-order">
                        <i class="ti ti-shopping-bag" style="font-size:14px"></i> Pesan
                    </a>
                <?php else: ?>
                    <span class="btn-order btn-order-disabled">Habis</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty-state" style="grid-column:1/-1">
        <div style="font-size:48px;margin-bottom:12px">🍞</div>
        <div style="font-weight:500;font-size:16px;margin-bottom:6px;color:var(--text)">Produk segera hadir</div>
        <div>Kami sedang menyiapkan menu terbaik untuk kamu.</div>
    </div>
    <?php endif; ?>
</div>

<?php if(method_exists($products, 'links')): ?>
    <div style="margin-top:2rem;display:flex;justify-content:center"><?php echo e($products->links()); ?></div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/admin/products/index.blade.php ENDPATH**/ ?>