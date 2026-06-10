<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Bake N Bite</title>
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
            --sidebar-w: 230px;
        }
        body { font-family: 'DM Sans', sans-serif; background: #F5EFE4; color: var(--text); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--brown);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 50;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #FDF6EC;
            font-weight: 600;
            border-bottom: 0.5px solid rgba(255,255,255,0.12);
            text-decoration: none;
            display: block;
        }
        .sidebar-brand span { color: var(--warm); }
        .sidebar-label {
            padding: 1.25rem 1.5rem 0.4rem;
            font-size: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(253,246,236,0.4);
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 1.5rem;
            color: rgba(253,246,236,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 400;
            border-radius: 0;
            transition: all 0.15s;
        }
        .sidebar-link:hover { color: #FDF6EC; background: rgba(255,255,255,0.08); }
        .sidebar-link.active { color: #FDF6EC; background: var(--accent); }
        .sidebar-link i { font-size: 18px; }
        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 0.5px solid rgba(255,255,255,0.12);
            font-size: 12px;
            color: rgba(253,246,236,0.4);
        }

        /* Main */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background: var(--card);
            border-bottom: 0.5px solid var(--border);
            padding: 0 2rem;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-title { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 500; color: var(--brown); }
        .topbar-actions { display: flex; align-items: center; gap: 12px; font-size: 13px; color: var(--muted); }
        .content { padding: 2rem; flex: 1; }

        /* Flash */
        .flash { padding: 12px 16px; border-radius: 8px; font-size: 13px; display: flex; align-items: center; gap: 8px; margin-bottom: 1.25rem; }
        .flash-success { background: #D1FAE5; color: #065F46; border: 0.5px solid #A7F3D0; }
        .flash-error   { background: #FEE2E2; color: #991B1B; border: 0.5px solid #FECACA; }

        /* Cards */
        .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1.25rem 1.5rem; margin-bottom: 1.25rem; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 500; color: var(--brown); margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between; gap: 8px; }

        /* Metric cards */
        .metric-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 1.5rem; }
        .metric-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1rem 1.25rem; }
        .metric-icon { font-size: 22px; color: var(--brown-light); margin-bottom: 6px; display: block; }
        .metric-label { font-size: 12px; color: var(--muted); }
        .metric-value { font-size: 22px; font-weight: 500; color: var(--brown); margin-top: 2px; }
        .metric-delta { font-size: 11px; color: var(--green-ok); margin-top: 2px; }
        .metric-delta.neg { color: var(--accent); }

        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; padding: 8px 14px; font-size: 11px; font-weight: 500; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 0.5px solid var(--border); }
        td { padding: 12px 14px; border-bottom: 0.5px solid var(--border); color: var(--text); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #FDF6EC; }

        /* Badges */
        .badge { font-size: 11px; font-weight: 500; padding: 3px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
        .badge-pending    { background: #FEF3C7; color: #92400E; }
        .badge-confirmed  { background: #DBEAFE; color: #1E40AF; }
        .badge-ready      { background: #D1FAE5; color: #065F46; }
        .badge-completed  { background: #D1FAE5; color: #065F46; }
        .badge-cancelled  { background: #FEE2E2; color: #991B1B; }
        .badge-active     { background: #D1FAE5; color: #065F46; }
        .badge-inactive   { background: #F3F4F6; color: #6B7280; }

        /* Buttons */
        .btn { font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500; padding: 8px 16px; border-radius: 8px; border: 0.5px solid var(--border); background: var(--card); color: var(--brown); cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: all 0.15s; }
        .btn:hover { background: var(--cream); border-color: var(--brown-light); }
        .btn-primary { background: var(--brown); color: #FDF6EC; border-color: var(--brown); }
        .btn-primary:hover { background: var(--brown-light); border-color: var(--brown-light); }
        .btn-danger  { background: #FEE2E2; color: #991B1B; border-color: #FECACA; }
        .btn-danger:hover { background: #FECACA; }
        .btn-sm { font-size: 12px; padding: 5px 10px; border-radius: 6px; }

        /* Form elements */
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 9px 14px; font-family: 'DM Sans', sans-serif; font-size: 13px; border: 0.5px solid var(--border); border-radius: 8px; background: var(--card); color: var(--text); outline: none; transition: border-color 0.15s; }
        .form-control:focus { border-color: var(--brown-light); }
        .form-hint { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .form-check { display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; }
        .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 4px; }

        /* Filter row */
        .filter-row { display: flex; align-items: center; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }

        /* Two column grid */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }

        /* Progress bar */
        .progress-bar { height: 6px; background: var(--cream); border-radius: 3px; overflow: hidden; margin-top: 4px; }
        .progress-fill { height: 100%; background: var(--brown); border-radius: 3px; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="/admin/dashboard" class="sidebar-brand">Bake N <span>Bite</span></a>

    <div class="sidebar-label">Utama</div>
    <a href="/admin/dashboard" class="sidebar-link <?php echo e(request()->is('admin/dashboard') ? 'active' : ''); ?>">
        <i class="ti ti-layout-dashboard"></i> Dashboard
    </a>
    <a href="/admin/orders" class="sidebar-link <?php echo e(request()->is('admin/orders*') ? 'active' : ''); ?>">
        <i class="ti ti-clipboard-list"></i> Pesanan
        <?php $pending = \App\Models\Order::where('status','pending')->count(); ?>
        <?php if($pending > 0): ?>
            <span style="margin-left:auto;background:var(--accent);color:white;font-size:10px;font-weight:600;padding:1px 7px;border-radius:20px;"><?php echo e($pending); ?></span>
        <?php endif; ?>
    </a>
    <a href="/admin/products" class="sidebar-link <?php echo e(request()->is('admin/products*') ? 'active' : ''); ?>">
        <i class="ti ti-bread"></i> Produk
    </a>

    <div class="sidebar-label">Laporan</div>
    <a href="/admin/reports" class="sidebar-link <?php echo e(request()->is('admin/reports*') ? 'active' : ''); ?>">
        <i class="ti ti-chart-bar"></i> Laporan Penjualan
    </a>

    <div class="sidebar-label">Lainnya</div>
    <a href="/" class="sidebar-link" target="_blank">
        <i class="ti ti-external-link"></i> Lihat Toko
    </a>
    <div class="sidebar-footer">
        <div style="font-weight:500;color:rgba(253,246,236,0.6);margin-bottom:2px"><?php echo e(auth()->user()->name ?? 'Admin'); ?></div>
        <form method="POST" action="/logout">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:none;border:none;color:rgba(253,246,236,0.4);font-size:12px;cursor:pointer;padding:0;font-family:inherit;">
                <i class="ti ti-logout" style="font-size:13px;vertical-align:-2px"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Main Content -->
<div class="main">
    <div class="topbar">
        <div class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
        <div class="topbar-actions">
            <i class="ti ti-calendar" style="font-size:16px"></i>
            <?php echo e(now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?>

        </div>
    </div>

    <div class="content">
        <?php if(session('success')): ?>
            <div class="flash flash-success"><i class="ti ti-circle-check"></i> <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="flash flash-error"><i class="ti ti-alert-circle"></i> <?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\bake-n-bite\resources\views/layouts/admin.blade.php ENDPATH**/ ?>