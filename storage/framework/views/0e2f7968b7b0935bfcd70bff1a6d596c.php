<?php $__env->startSection('title', isset($product) ? 'Edit Produk' : 'Tambah Produk'); ?>
<?php $__env->startSection('page-title', isset($product) ? 'Edit Produk' : 'Tambah Produk Baru'); ?>

<?php $__env->startSection('content'); ?>

<div style="max-width:640px">
    <a href="/admin/products" class="btn btn-sm" style="margin-bottom:1.25rem">
        <i class="ti ti-arrow-left"></i> Kembali
    </a>

    <div class="card">
        <form method="POST" action="<?php echo e(isset($product) ? '/admin/products/'.$product->id : '/admin/products'); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($product)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            <div class="form-group">
                <label class="form-label">Nama Produk <span style="color:var(--accent)">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $product->name ?? '')); ?>" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi <span style="color:var(--accent)">*</span></label>
                <textarea name="description" class="form-control" rows="4" required><?php echo e(old('description', $product->description ?? '')); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) <span style="color:var(--accent)">*</span></label>
                    <input type="number" name="price" class="form-control" value="<?php echo e(old('price', $product->price ?? '')); ?>" required min="0">
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok <span style="color:var(--accent)">*</span></label>
                    <input type="number" name="stock" class="form-control" value="<?php echo e(old('stock', $product->stock ?? '')); ?>" required min="0">
                    <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Foto Produk</label>
                <?php if(isset($product) && $product->image): ?>
                    <div style="margin-bottom:8px">
                        <img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="Foto"
                             style="height:100px;border-radius:8px;object-fit:cover">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg">
                <div class="form-hint">Format: JPG, PNG. Maks 2MB.</div>
                <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:1.25rem">
                <label class="form-check">
                    <input type="checkbox" name="is_ready_now" value="1" <?php echo e(old('is_ready_now', $product->is_ready_now ?? false) ? 'checked' : ''); ?>>
                    Tersedia langsung (Ready Now)
                </label>
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', $product->is_active ?? true) ? 'checked' : ''); ?>>
                    Aktif (tampil di toko)
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%">
                <i class="ti ti-check"></i> <?php echo e(isset($product) ? 'Simpan Perubahan' : 'Tambah Produk'); ?>

            </button>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>