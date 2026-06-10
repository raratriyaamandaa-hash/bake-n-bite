<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Bake N Bite'); ?> — Toko Roti & Kue</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --cream: #FDF6EC;
            --brown: #6B3A2A;
            --brown-light: #9B6245;
            --warm: #E8C49A;
            --accent: #D4521E;
            --green-ok: #2D7A4F;
            --text: #2C1A0E;
            --muted: #8B6E5A;
            --border: rgba(107,58,42,0.15);
            --card: #FFFFFF;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); min-height: 100vh; }

        /* Navbar */
        .navbar {
            background: var(--brown);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: #FDF6EC;
            font-size: 22px;
            font-weight: 600;
            text-decoration: none;
            flex: 1;
        }
        .navbar-brand span { color: var(--warm); }
        .navbar-nav { display: flex; align-items: center; gap: 4px; }
        .nav-link {
            color: rgba(253,246,236,0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s;
        }
        .nav-link:hover { color: #FDF6EC; background: rgba(255,255,255,0.1); }
        .nav-link.active { color: #FDF6EC; background: var(--accent); }
        .nav-divider { width: 1px; height: 20px; background: rgba(255,255,255,0.2); margin: 0 8px; }

        /* Flash messages */
        .flash { padding: 12px 20px; margin: 1rem 2rem; border-radius: 8px; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .flash-success { background: #D1FAE5; color: #065F46; border: 0.5px solid #A7F3D0; }
        .flash-error   { background: #FEE2E2; color: #991B1B; border: 0.5px solid #FECACA; }

        /* Content */
        .content-wrapper { padding: 2rem; max-width: 1200px; margin: 0 auto; }

        /* Footer */
        footer {
            background: var(--brown);
            color: rgba(253,246,236,0.7);
            text-align: center;
            padding: 1.5rem;
            font-size: 13px;
            margin-top: 4rem;
        }
        footer a { color: var(--warm); text-decoration: none; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<nav class="navbar">
    <a href="/" class="navbar-brand" style="display:flex;align-items:center;gap:10px">
    <img src="<?php echo e(asset('images/logobakenbite.jpeg')); ?>" alt="Bake N Bite" style="height:36px;width:36px;border-radius:50%;object-fit:cover">
    Bake N <span style="margin-left:4px">Bite</span>
</a>
    <div class="navbar-nav">
        <a href="/" class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>">
            <i class="ti ti-home"></i> Beranda
        </a>
        <a href="/products" class="nav-link <?php echo e(request()->is('products*') ? 'active' : ''); ?>">
            <i class="ti ti-bread"></i> Produk
        </a>
        <a href="/order/create" class="nav-link <?php echo e(request()->is('order*') ? 'active' : ''); ?>">
            <i class="ti ti-shopping-bag"></i> Pesan
        </a>
        <a href="/track" class="nav-link <?php echo e(request()->is('track*') ? 'active' : ''); ?>">
            <i class="ti ti-map-pin"></i> Lacak Pesanan
        </a>
        <a href="/contact" class="nav-link <?php echo e(request()->is('contact*') ? 'active' : ''); ?>">
            <i class="ti ti-mail"></i> Kontak
        </a>
        <div class="nav-divider"></div>
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->is_admin): ?>
                <a href="/admin/dashboard" class="nav-link">
                    <i class="ti ti-layout-dashboard"></i> Admin
                </a>
            <?php endif; ?>
            <form method="POST" action="/logout" style="display:inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer">
                    <i class="ti ti-logout"></i> Keluar
                </button>
            </form>
        <?php else: ?>
            <a href="/login" class="nav-link"><i class="ti ti-login"></i> Masuk</a>
        <?php endif; ?>
    </div>
</nav>

<?php if(session('success')): ?>
    <div class="flash flash-success"><i class="ti ti-circle-check"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="flash flash-error"><i class="ti ti-alert-circle"></i> <?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="content-wrapper">
    <?php echo $__env->yieldContent('content'); ?>
</div>

<footer>
    <p>&copy; <?php echo e(date('Y')); ?> <a href="/">Bake N Bite</a> — Semua hak dilindungi.</p>
</footer>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\bake-n-bite\resources\views/layouts/app.blade.php ENDPATH**/ ?>