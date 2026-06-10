<?php $__env->startSection('title', 'Buat Pesanan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .order-form { max-width: 800px; margin: 0 auto; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 500; color: var(--brown); margin-bottom: 1rem; }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 10px 14px; font-family: 'DM Sans', sans-serif; font-size: 14px; border: 0.5px solid var(--border); border-radius: 8px; background: var(--card); color: var(--text); outline: none; }
    .form-control:focus { border-color: var(--brown-light); }
    .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 4px; }
    .product-item { border: 0.5px solid var(--border); border-radius: 10px; padding: 14px; display: flex; align-items: center; gap: 12px; cursor: pointer; transition: all 0.15s; user-select: none; }
    .product-item:hover { border-color: var(--brown-light); background: var(--cream); }
    .product-item.selected { border-color: var(--brown); background: #FDF0E4; }
    .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 1rem; }
    .product-emoji { width: 80px; height: 80px; background: var(--cream); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 36px; flex-shrink: 0; overflow: hidden; }
    .qty-control { display: flex; align-items: center; gap: 8px; }
    .qty-btn { width: 28px; height: 28px; border: 0.5px solid var(--border); border-radius: 6px; background: var(--card); cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; transition: all 0.1s; }
    .qty-btn:hover { background: var(--cream); border-color: var(--brown-light); }
    .pay-option { border: 0.5px solid var(--border); border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; transition: all 0.15s; }
    .pay-option:hover { border-color: var(--brown-light); }
    .pay-option.selected { border-color: var(--brown); background: #FDF0E4; }
    .pay-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .order-summary { background: var(--cream); border-radius: 8px; padding: 1rem; }
    .summary-item { display: flex; justify-content: space-between; font-size: 13px; padding: 4px 0; }
    .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 500; color: var(--brown); padding-top: 10px; margin-top: 6px; border-top: 0.5px solid var(--border); }
    .btn-submit { width: 100%; padding: 14px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.15s; }
    .btn-submit:hover { background: var(--brown-light); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="order-form">
    <div class="section-title">Buat Pesanan</div>

    <form method="POST" action="/order" id="orderForm">
        <?php echo csrf_field(); ?>

        <!-- Pilih Produk -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">1. Pilih Produk</div>
            <div class="product-grid" id="productGrid">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-item" id="product-<?php echo e($product->id); ?>" onclick="toggleProduct(<?php echo e($product->id); ?>)">
                    <div class="product-emoji">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:6px">
                        <?php else: ?>
                            🍞
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:500;font-size:14px;margin-bottom:2px"><?php echo e($product->name); ?></div>
                        <div style="font-size:13px;color:var(--brown-light)">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
                        <div style="font-size:11px;color:var(--muted)">Stok: <?php echo e($product->stock); ?></div>
                    </div>
                    <div class="qty-control" id="qty-ctrl-<?php echo e($product->id); ?>" style="display:none" onclick="event.stopPropagation()">
                        <button type="button" class="qty-btn" onclick="changeQty(<?php echo e($product->id); ?>, -1)">−</button>
                        <span id="qty-display-<?php echo e($product->id); ?>" style="font-weight:500;min-width:20px;text-align:center">1</span>
                        <button type="button" class="qty-btn" onclick="changeQty(<?php echo e($product->id); ?>, 1)">+</button>
                    </div>

                    <input type="hidden" name="products[<?php echo e($loop->index); ?>][id]"
                           id="input-id-<?php echo e($product->id); ?>" value="<?php echo e($product->id); ?>" disabled>
                    <input type="hidden" name="products[<?php echo e($loop->index); ?>][quantity]"
                           id="input-qty-<?php echo e($product->id); ?>" value="1" disabled>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['products'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback">Pilih minimal 1 produk</div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <!-- Data Pelanggan -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">2. Data Pemesan</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="customer_name" class="form-control" value="<?php echo e(old('customer_name')); ?>" required>
                    <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon / WhatsApp *</label>
                    <input type="text" name="customer_phone" class="form-control" value="<?php echo e(old('customer_phone')); ?>" required placeholder="0812xxxxxxxx">
                    <?php $__errorArgs = ['customer_phone'];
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
                <label class="form-label">Email (opsional)</label>
                <input type="email" name="customer_email" class="form-control" value="<?php echo e(old('customer_email')); ?>">
            </div>
        </div>

        <!-- Waktu Pickup -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">3. Jadwal Pickup</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Tanggal Pickup *</label>
                    <input type="date" name="pickup_date" class="form-control" value="<?php echo e(old('pickup_date')); ?>"
                           min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" required>
                    <?php $__errorArgs = ['pickup_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Jam Pickup *</label>
                    <select name="pickup_time" class="form-control" required>
                        <option value="">Pilih jam...</option>
                        <?php $__currentLoopData = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($time); ?>" <?php echo e(old('pickup_time')==$time?'selected':''); ?>><?php echo e($time); ?> WIB</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['pickup_time'];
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
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Misalnya: tanpa gula, topping khusus, dll..."><?php echo e(old('notes')); ?></textarea>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">4. Metode Pembayaran</div>
            <div class="pay-grid">
                <?php $__currentLoopData = ['cod'=>['label'=>'COD (Bayar di Tempat)','icon'=>'💵'],'transfer'=>['label'=>'Transfer Bank','icon'=>'🏦'],'qris'=>['label'=>'QRIS','icon'=>'📱']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="pay-option" id="pay-<?php echo e($val); ?>" onclick="selectPay('<?php echo e($val); ?>')">
                    <span style="font-size:22px"><?php echo e($opt['icon']); ?></span>
                    <div>
                        <div style="font-size:13px;font-weight:500"><?php echo e($val === 'cod' ? 'COD' : ($val === 'transfer' ? 'Transfer Bank' : 'QRIS')); ?></div>
                        <div style="font-size:11px;color:var(--muted)"><?php echo e($val === 'cod' ? 'Bayar saat pickup' : ($val === 'transfer' ? 'BRI / BCA / Mandiri' : 'Semua e-wallet')); ?></div>
                    </div>
                    <input type="radio" name="payment_method" value="<?php echo e($val); ?>" id="pay-input-<?php echo e($val); ?>"
                           style="margin-left:auto" <?php echo e(old('payment_method')==$val?'checked':''); ?>>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback" style="margin-top:6px">Pilih metode pembayaran</div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <!-- Summary & Submit -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">Ringkasan Pesanan</div>
            <div class="order-summary">
                <div id="summaryItems" style="display:flex;flex-direction:column;gap:4px;margin-bottom:4px">
                    <div style="color:var(--muted);font-size:13px">Belum ada produk dipilih</div>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span id="summaryTotal">Rp 0</span>
                </div>
            </div>
            <button type="submit" class="btn-submit" style="margin-top:1.25rem">
                <i class="ti ti-shopping-bag"></i> Buat Pesanan
            </button>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const products = <?php echo json_encode($products->map(fn($p) => ['id'=>$p->id, 'name'=>$p->name, 'price'=>$p->price])) ?>;
let selected = {};

function toggleProduct(id) {
    if (selected[id]) {
        delete selected[id];
        document.getElementById('product-'+id).classList.remove('selected');
        document.getElementById('qty-ctrl-'+id).style.display = 'none';
        document.getElementById('input-id-'+id).disabled = true;
        document.getElementById('input-qty-'+id).disabled = true;
    } else {
        selected[id] = 1;
        document.getElementById('product-'+id).classList.add('selected');
        document.getElementById('qty-ctrl-'+id).style.display = 'flex';
        document.getElementById('input-id-'+id).disabled = false;
        document.getElementById('input-qty-'+id).disabled = false;
    }
    updateSummary();
}

function changeQty(id, delta) {
    if (!selected[id]) return;
    selected[id] = Math.max(1, selected[id] + delta);
    document.getElementById('qty-display-'+id).textContent = selected[id];
    document.getElementById('input-qty-'+id).value = selected[id];
    updateSummary();
}

function updateSummary() {
    const summaryItems = document.getElementById('summaryItems');
    const summaryTotal = document.getElementById('summaryTotal');
    let total = 0;
    let html = '';
    Object.keys(selected).forEach(id => {
        const p = products.find(x => x.id == id);
        if (!p) return;
        const sub = p.price * selected[id];
        total += sub;
        html += `<div class="summary-item"><span>${p.name} × ${selected[id]}</span><span>Rp ${sub.toLocaleString('id-ID')}</span></div>`;
    });
    summaryItems.innerHTML = html || '<div style="color:var(--muted);font-size:13px">Belum ada produk dipilih</div>';
    summaryTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function selectPay(val) {
    document.querySelectorAll('.pay-option').forEach(el => el.classList.remove('selected'));
    document.getElementById('pay-'+val).classList.add('selected');
    document.getElementById('pay-input-'+val).checked = true;
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/checkout/create.blade.php ENDPATH**/ ?>