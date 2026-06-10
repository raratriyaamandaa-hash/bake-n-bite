<?php $__env->startSection('title', 'Kontak Kami'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .contact-wrap { max-width: 780px; margin: 0 auto; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .page-sub { color: var(--muted); font-size: 15px; margin-bottom: 2.5rem; }
    .contact-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 1.5rem; }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 500; color: var(--brown); margin-bottom: 1.25rem; }
    .contact-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 1.1rem; }
    .contact-item:last-child { margin-bottom: 0; }
    .contact-icon { width: 36px; height: 36px; background: var(--cream); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: var(--brown-light); flex-shrink: 0; }
    .contact-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
    .contact-value { font-size: 14px; font-weight: 500; color: var(--text); }
    .contact-value a { color: var(--brown); text-decoration: none; }
    .contact-value a:hover { text-decoration: underline; }
    .form-group { margin-bottom: 1.1rem; }
    .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 10px 14px; font-family: 'DM Sans', sans-serif; font-size: 14px; border: 0.5px solid var(--border); border-radius: 9px; background: var(--card); color: var(--text); outline: none; transition: border-color 0.15s; }
    .form-control:focus { border-color: var(--brown-light); }
    .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 4px; display: block; }
    .btn-send { width: 100%; padding: 12px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 9px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.15s; }
    .btn-send:hover { background: var(--brown-light); }
    .hours-row { display: flex; justify-content: space-between; padding: 7px 0; font-size: 13px; border-bottom: 0.5px solid var(--border); }
    .hours-row:last-child { border-bottom: none; }
    .hours-open { color: var(--green-ok); font-weight: 500; }
    .hours-closed { color: var(--muted); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="contact-wrap">
    <h1 class="page-title">Hubungi Kami ✉️</h1>
    <p class="page-sub">Ada pertanyaan atau pesanan khusus? Kami siap membantu!</p>

    <div class="contact-grid">
        
        <div>
            <div class="card" style="margin-bottom:1rem">
                <div class="card-title">Informasi Kontak</div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="ti ti-map-pin"></i></div>
                    <div>
                        <div class="contact-label">Alamat</div>
                        <div class="contact-value">Jl. Palem IV No.165 Medan Helvetia,<br>Kota Kamu</div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="ti ti-brand-whatsapp"></i></div>
                    <div>
                        <div class="contact-label">WhatsApp</div>
                        <div class="contact-value"><a href="https://wa.me/628123456789">+62 812-3456-789</a></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="ti ti-mail"></i></div>
                    <div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value"><a href="mailto:hello@bakenbitebakery.com">hello@bakenbitebakery.com</a></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="ti ti-brand-instagram"></i></div>
                    <div>
                        <div class="contact-label">Instagram</div>
                        <div class="contact-value"><a href="#">@bakenbitebakery</a></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">Jam Operasional</div>
                <div class="hours-row"><span>Senin – Jumat</span><span class="hours-open">07:00 – 19:00</span></div>
                <div class="hours-row"><span>Sabtu</span><span class="hours-open">07:00 – 20:00</span></div>
                <div class="hours-row"><span>Minggu</span><span class="hours-open">TUTUP</span></div>
                <div style="margin-top:12px;padding:10px;background:var(--cream);border-radius:8px;font-size:12px;color:var(--muted)">
                    <i class="ti ti-info-circle" style="vertical-align:-2px;margin-right:4px;color:var(--brown-light)"></i>
                    Pemesanan online bisa dilakukan 24 jam. Konfirmasi di jam kerja.
                </div>
            </div>
        </div>

        
        <div class="card">
            <div class="card-title">Kirim Pesan</div>

            <?php if(session('success')): ?>
                <div style="background:#D1FAE5;border:0.5px solid #A7F3D0;border-radius:8px;padding:12px 14px;font-size:13px;color:#065F46;margin-bottom:1rem;display:flex;align-items:center;gap:8px">
                    <i class="ti ti-circle-check"></i> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="/contact">
                <?php echo csrf_field(); ?>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label class="form-label">Nama *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subjek *</label>
                    <input type="text" name="subject" class="form-control" value="<?php echo e(old('subject')); ?>"
                           placeholder="Misal: Pertanyaan pesanan, Custom cake..." required>
                    <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Pesan *</label>
                    <textarea name="message" class="form-control" rows="5"
                              placeholder="Tulis pesanmu di sini..." required><?php echo e(old('message')); ?></textarea>
                    <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button type="submit" class="btn-send">
                    <i class="ti ti-send"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/contact.blade.php ENDPATH**/ ?>