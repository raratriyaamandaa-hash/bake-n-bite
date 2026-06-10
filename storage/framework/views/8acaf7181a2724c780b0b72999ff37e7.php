<?php $__env->startSection('title', 'Tentang Kami'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .about-wrap { max-width: 820px; margin: 0 auto; }
    .hero-about { background: linear-gradient(135deg, var(--brown), #8B4A35); border-radius: 16px; padding: 3.5rem; text-align: center; margin-bottom: 3rem; color: #FDF6EC; }
    .hero-about .emoji { font-size: 64px; margin-bottom: 1rem; display: block; }
    .hero-about h1 { font-family: 'Playfair Display', serif; font-size: 38px; font-weight: 600; margin-bottom: 12px; }
    .hero-about h1 span { color: var(--warm); }
    .hero-about p { font-size: 16px; color: rgba(253,246,236,0.8); line-height: 1.7; max-width: 520px; margin: 0 auto; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 500; color: var(--brown); margin-bottom: 1.5rem; }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 3rem; }
    .value-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1.25rem; text-align: center; }
    .value-icon { font-size: 36px; margin-bottom: 10px; display: block; }
    .value-title { font-weight: 500; font-size: 15px; color: var(--brown); margin-bottom: 6px; }
    .value-desc { font-size: 13px; color: var(--muted); line-height: 1.6; }
    .team-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; }
    .team-card { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; padding: 1.25rem; text-align: center; }
    .team-avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--cream); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px; }
    .team-name { font-weight: 500; font-size: 14px; color: var(--text); }
    .team-role { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .story-text { font-size: 15px; line-height: 1.8; color: var(--text); }
    .story-text p { margin-bottom: 1rem; }
    .story-text p:last-child { margin-bottom: 0; }
    .cta-wrap { text-align: center; background: var(--cream); border: 0.5px solid var(--border); border-radius: 14px; padding: 2.5rem; margin-top: 3rem; }
    .cta-title { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .cta-sub { color: var(--muted); font-size: 15px; margin-bottom: 1.5rem; }
    .btn-cta { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: var(--brown); color: #FDF6EC; border-radius: 10px; font-size: 15px; font-weight: 500; text-decoration: none; transition: background 0.15s; }
    .btn-cta:hover { background: var(--brown-light); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="about-wrap">

    
    <div class="hero-about">
        <span class="emoji">🥐</span>
        <h1>Bake N <span>Bite</span></h1>
        <p>Kami percaya bahwa makanan yang baik lahir dari bahan yang baik, dibuat dengan hati, dan disajikan dengan cinta.</p>
    </div>

    
    <div style="margin-bottom:3rem">
        <h2 class="section-title">Cerita Kami</h2>
        <div class="card story-text">
            <p>Bake N Bite bermula dari dapur kecil rumahan pada 2020 — dari rasa cinta terhadap roti dan kue yang dibuat dengan cara tradisional, menggunakan bahan-bahan pilihan tanpa pengawet buatan.</p>
            <p>Yang awalnya hanya membagi-bagikan ke tetangga dan keluarga, kini berkembang menjadi toko online yang melayani ratusan pelanggan setia. Kami percaya setiap gigitan harus membawa kebahagiaan.</p>
            <p>Setiap produk kami dibuat fresh to order — artinya tidak ada yang diproduksi massal. Pesananmu dibuat spesial, tepat saat kamu membutuhkannya.</p>
        </div>
    </div>

    
    <h2 class="section-title">Nilai Kami</h2>
    <div class="values-grid">
        <div class="value-card">
            <span class="value-icon">🌾</span>
            <div class="value-title">Bahan Berkualitas</div>
            <div class="value-desc">Hanya menggunakan bahan pilihan segar, tanpa pengawet dan pewarna buatan.</div>
        </div>
        <div class="value-card">
            <span class="value-icon">❤️</span>
            <div class="value-title">Dibuat dengan Hati</div>
            <div class="value-desc">Setiap produk diproses dengan teliti dan penuh perhatian seperti memasak untuk keluarga sendiri.</div>
        </div>
        <div class="value-card">
            <span class="value-icon">🤝</span>
            <div class="value-title">Kepercayaan Pelanggan</div>
            <div class="value-desc">Kejujuran dan konsistensi kualitas adalah prioritas kami di atas segalanya.</div>
        </div>
        <div class="value-card">
            <span class="value-icon">♻️</span>
            <div class="value-title">Ramah Lingkungan</div>
            <div class="value-desc">Kemasan kami menggunakan bahan yang bisa didaur ulang untuk menjaga bumi tetap hijau.</div>
        </div>
        <div class="value-card">
            <span class="value-icon">📦</span>
            <div class="value-title">Fresh to Order</div>
            <div class="value-desc">Tidak ada produk stok lama. Semua dibuat segar sesuai pesanan kamu.</div>
        </div>
        <div class="value-card">
            <span class="value-icon">⭐</span>
            <div class="value-title">Kualitas Konsisten</div>
            <div class="value-desc">Setiap batch dipastikan melewati standar kualitas kami sebelum sampai ke tanganmu.</div>
        </div>
    </div>

    
    <div class="cta-wrap">
        <div class="cta-title">Siap mencoba?</div>
        <div class="cta-sub">Pesan sekarang dan rasakan perbedaannya 🍞</div>
        <a href="/order/create" class="btn-cta"><i class="ti ti-shopping-bag"></i> Pesan Sekarang</a>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/about.blade.php ENDPATH**/ ?>