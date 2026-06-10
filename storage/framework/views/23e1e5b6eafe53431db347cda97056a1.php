<?php $__env->startSection('title', 'FAQ'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .faq-wrap { max-width: 700px; margin: 0 auto; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 500; color: var(--brown); margin-bottom: 8px; }
    .page-sub { color: var(--muted); font-size: 15px; margin-bottom: 2.5rem; }
    .faq-item { background: var(--card); border: 0.5px solid var(--border); border-radius: 12px; margin-bottom: 10px; overflow: hidden; }
    .faq-question { padding: 16px 20px; font-weight: 500; font-size: 15px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 12px; user-select: none; color: var(--text); }
    .faq-question:hover { background: var(--cream); }
    .faq-icon { font-size: 18px; color: var(--brown-light); transition: transform 0.2s; flex-shrink: 0; }
    .faq-answer { padding: 0 20px; max-height: 0; overflow: hidden; transition: max-height 0.3s ease, padding 0.2s; font-size: 14px; color: var(--muted); line-height: 1.7; }
    .faq-item.open .faq-answer { max-height: 300px; padding: 0 20px 16px; }
    .faq-item.open .faq-icon { transform: rotate(180deg); }
    .faq-item.open .faq-question { background: var(--cream); color: var(--brown); }
    .category-label { font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin: 2rem 0 0.75rem; }
    .category-label:first-child { margin-top: 0; }
    .cta-strip { background: var(--brown); border-radius: 14px; padding: 2rem; text-align: center; color: #FDF6EC; margin-top: 3rem; }
    .cta-strip h3 { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 500; margin-bottom: 8px; }
    .cta-strip p { color: rgba(253,246,236,0.75); font-size: 14px; margin-bottom: 1.25rem; }
    .btn-cta { display: inline-flex; align-items: center; gap: 6px; padding: 10px 22px; background: var(--warm); color: var(--brown); border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: background 0.15s; }
    .btn-cta:hover { background: #F0D4A8; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="faq-wrap">
    <h1 class="page-title">Pertanyaan Umum ❓</h1>
    <p class="page-sub">Temukan jawaban untuk pertanyaan yang paling sering kami terima.</p>

    <div class="category-label">Pemesanan</div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Bagaimana cara memesan?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Pilih produk yang kamu inginkan di halaman Menu, lalu klik "Pesan Sekarang". Isi data pemesan, pilih jadwal pickup, dan metode pembayaran. Pesananmu akan langsung kami terima.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Berapa jauh hari sebelumnya saya harus memesan?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Kami menerima pesanan minimal H-1 (satu hari sebelum pickup). Untuk produk pre-order tertentu, bisa memakan waktu 2–3 hari. Pastikan kamu membaca keterangan di halaman produk masing-masing.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Apakah bisa pesan dalam jumlah besar / event?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Tentu bisa! Kami menerima pesanan dalam jumlah besar untuk acara pernikahan, ulang tahun, arisan, dan lain-lain. Hubungi kami langsung lewat WhatsApp untuk mendapatkan penawaran khusus.
        </div>
    </div>

    <div class="category-label">Pembayaran</div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Metode pembayaran apa yang tersedia?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Kami menerima: <strong>COD (bayar saat pickup)</strong>, Transfer Bank (BRI, BCA, Mandiri), dan QRIS (semua e-wallet). Pilih yang paling mudah untukmu saat checkout.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Kapan saya harus mentransfer pembayaran?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Untuk transfer, lakukan pembayaran dalam 2 jam setelah pesanan dibuat agar pesananmu segera kami proses. Kirim bukti transfer ke WhatsApp kami.
        </div>
    </div>

    <div class="category-label">Pengambilan Pesanan</div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Di mana saya bisa mengambil pesanan?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Saat ini kami hanya melayani pickup di toko. Alamat lengkap kami ada di halaman Kontak. Kami tidak melayani pengiriman ke rumah untuk sementara waktu.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Bagaimana jika saya terlambat mengambil pesanan?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Jika tidak memungkinkan datang tepat waktu, segera hubungi kami via WhatsApp. Kami bisa menahan pesananmu maksimal 3 jam setelah jadwal pickup. Lebih dari itu, pesanan bisa kami lepas ke pembeli lain.
        </div>
    </div>

    <div class="category-label">Produk</div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Apakah produk menggunakan bahan pengawet?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Tidak! Semua produk kami dibuat dari bahan-bahan alami segar tanpa pengawet buatan. Oleh karena itu, produk kami paling enak dikonsumsi dalam 1–2 hari setelah pickup.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            Bagaimana cara melacak status pesanan saya?
            <i class="ti ti-chevron-down faq-icon"></i>
        </div>
        <div class="faq-answer">
            Kamu bisa menggunakan fitur <a href="/track" style="color:var(--brown)">Lacak Pesanan</a> di menu atas. Masukkan nomor pesananmu (format BNB-XXXXXXXX) yang kamu terima setelah checkout.
        </div>
    </div>

    
    <div class="cta-strip">
        <h3>Masih ada pertanyaan?</h3>
        <p>Tim kami siap menjawab lewat WhatsApp atau email.</p>
        <a href="/contact" class="btn-cta"><i class="ti ti-message"></i> Hubungi Kami</a>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleFaq(el) {
    const item = el.closest('.faq-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/faq.blade.php ENDPATH**/ ?>