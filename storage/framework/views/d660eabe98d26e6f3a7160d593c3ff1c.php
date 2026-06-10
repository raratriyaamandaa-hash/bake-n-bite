<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Bake N Bite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --cream: #FDF6EC; --brown: #6B3A2A; --brown-light: #9B6245;
            --warm: #E8C49A; --accent: #D4521E; --text: #2C1A0E;
            --muted: #8B6E5A; --border: rgba(107,58,42,0.15); --card: #FFFFFF;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, var(--brown) 0%, #8B4A35 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: var(--card);
            border-radius: 18px;
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .auth-brand {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 600;
            color: var(--brown);
            text-align: center;
            margin-bottom: 6px;
        }
        .auth-brand span { color: var(--brown-light); }
        .auth-sub { text-align: center; color: var(--muted); font-size: 14px; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.1rem; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 16px; }
        .form-control {
            width: 100%;
            padding: 10px 14px 10px 38px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            border: 0.5px solid var(--border);
            border-radius: 9px;
            background: var(--card);
            color: var(--text);
            outline: none;
            transition: border-color 0.15s;
        }
        .form-control:focus { border-color: var(--brown-light); }
        .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 4px; display: block; }
        .form-check { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--muted); cursor: pointer; }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--brown);
            color: #FDF6EC;
            border: none;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
            margin-top: 0.5rem;
        }
        .btn-submit:hover { background: var(--brown-light); }
        .auth-footer { text-align: center; font-size: 13px; color: var(--muted); margin-top: 1.5rem; }
        .auth-footer a { color: var(--brown); text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }
        .back-link { display: flex; align-items: center; justify-content: center; gap: 4px; font-size: 12px; color: var(--muted); text-decoration: none; margin-top: 1rem; }
        .back-link:hover { color: var(--brown); }
        .flash-error { background: #FEE2E2; color: #991B1B; border: 0.5px solid #FECACA; border-radius: 8px; padding: 10px 14px; font-size: 13px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-brand">🥐 Bake N <span>Bite</span></div>
    <div class="auth-sub">Selamat datang kembali</div>

    <?php if(session('status')): ?>
        <div style="background:#D1FAE5;border:0.5px solid #A7F3D0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065F46;margin-bottom:1rem">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="/login">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label class="form-label">Email</label>
            <div class="input-wrap">
                <i class="ti ti-mail input-icon"></i>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>"
                       placeholder="kamu@email.com" required autofocus autocomplete="username">
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label class="form-label" style="display:flex;justify-content:space-between">
                Password
                <?php if(Route::has('password.request')): ?>
                    <a href="<?php echo e(route('password.request')); ?>" style="font-size:12px;color:var(--brown-light);text-decoration:none">Lupa password?</a>
                <?php endif; ?>
            </label>
            <div class="input-wrap">
                <i class="ti ti-lock input-icon"></i>
                <input type="password" name="password" class="form-control"
                       placeholder="••••••••" required autocomplete="current-password">
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <label class="form-check" style="margin-bottom:1.25rem">
            <input type="checkbox" name="remember">
            Ingat saya
        </label>

        <button type="submit" class="btn-submit">
            <i class="ti ti-login" style="vertical-align:-2px;margin-right:6px"></i> Masuk
        </button>
    </form>

    <?php if(Route::has('register')): ?>
    <div class="auth-footer">
        Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar sekarang</a>
    </div>
    <?php endif; ?>
    <a href="/" class="back-link"><i class="ti ti-arrow-left" style="font-size:13px"></i> Kembali ke toko</a>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\bake-n-bite\resources\views/auth/login.blade.php ENDPATH**/ ?>