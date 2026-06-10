@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran')

@push('styles')
<style>
    .payment-wrap { max-width: 560px; margin: 0 auto; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 500; color: var(--brown); margin-bottom: 6px; }
    .page-sub { color: var(--muted); font-size: 14px; margin-bottom: 2rem; }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 500; color: var(--brown); margin-bottom: 1rem; }
    .detail-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 13px; border-bottom: 0.5px solid var(--border); }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: var(--muted); }
    .detail-value { font-weight: 500; }

    /* Bank info */
    .bank-item { background: var(--cream); border-radius: 10px; padding: 12px 16px; margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; }
    .bank-name { font-weight: 500; font-size: 14px; color: var(--brown); }
    .bank-number { font-family: monospace; font-size: 16px; font-weight: 600; color: var(--text); }
    .bank-owner { font-size: 11px; color: var(--muted); margin-top: 2px; }
    .copy-btn { font-size: 11px; padding: 4px 10px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 6px; cursor: pointer; font-family: 'DM Sans', sans-serif; }
    .copy-btn:hover { background: var(--brown-light); }

    /* Upload area */
    .upload-area {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
        position: relative;
    }
    .upload-area:hover { border-color: var(--brown-light); background: var(--cream); }
    .upload-area.has-file { border-color: var(--green-ok); border-style: solid; background: #F0FDF4; }
    .upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .upload-icon { font-size: 36px; margin-bottom: 8px; color: var(--muted); }
    .upload-text { font-size: 14px; font-weight: 500; color: var(--text); margin-bottom: 4px; }
    .upload-hint { font-size: 12px; color: var(--muted); }
    .preview-img { max-width: 100%; max-height: 200px; border-radius: 8px; margin-top: 12px; display: none; }

    /* Buttons */
    .btn-upload { width: 100%; padding: 13px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.15s; margin-top: 1rem; }
    .btn-upload:hover { background: var(--brown-light); }
    .btn-wa { width: 100%; padding: 13px; background: #25D366; color: white; border: none; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; transition: background 0.15s; margin-top: 10px; }
    .btn-wa:hover { background: #1DB954; }

    /* Total highlight */
    .total-box { background: var(--brown); color: #FDF6EC; border-radius: 10px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; }
    .total-label { font-size: 13px; color: rgba(253,246,236,0.75); }
    .total-amount { font-size: 22px; font-weight: 600; }

    .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 6px; display: block; }
    .steps { display: flex; gap: 0; margin-bottom: 2rem; }
    .step { flex: 1; text-align: center; font-size: 12px; color: var(--muted); position: relative; }
    .step::before { content: ''; position: absolute; top: 14px; left: 50%; right: -50%; height: 2px; background: var(--border); z-index: 0; }
    .step:last-child::before { display: none; }
    .step-dot { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; margin: 0 auto 6px; z-index: 1; position: relative; }
    .step-dot.done   { background: var(--green-ok); color: white; border: 2px solid var(--green-ok); }
    .step-dot.active { background: white; color: var(--accent); border: 2px solid var(--accent); }
    .step-dot.wait   { background: white; color: var(--muted); border: 2px solid var(--border); }
</style>
@endpush

@section('content')
<div class="payment-wrap">

    <h1 class="page-title">Konfirmasi Pembayaran</h1>
    <p class="page-sub">Selesaikan pembayaran dan upload bukti transfer untuk mengkonfirmasi pesananmu.</p>

    {{-- Steps --}}
    <div class="steps">
        <div class="step">
            <div class="step-dot done"><i class="ti ti-check" style="font-size:13px"></i></div>
            <div>Pesanan Dibuat</div>
        </div>
        <div class="step">
            <div class="step-dot active"><i class="ti ti-credit-card" style="font-size:13px"></i></div>
            <div>Pembayaran</div>
        </div>
        <div class="step">
            <div class="step-dot wait"><i class="ti ti-circle-check" style="font-size:13px"></i></div>
            <div>Selesai</div>
        </div>
    </div>

    {{-- Total --}}
    <div class="total-box">
        <div>
            <div class="total-label">Total yang harus dibayar</div>
            <div style="font-size:11px;color:rgba(253,246,236,0.6);margin-top:2px">No. Pesanan: {{ $order->order_number }}</div>
        </div>
        <div class="total-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
    </div>

    {{-- Info Pembayaran --}}
    @if($order->payment_method === 'transfer')
    <div class="card">
        <div class="card-title">📋 Info Transfer Bank</div>
        <div class="bank-item">
            <div>
                <div class="bank-name">Mandiri</div>
                <div class="bank-number">1050019833189</div>
                <div class="bank-owner">a/n Syaila Putri Adelia</div>
            </div>
            <button class="copy-btn" onclick="copyText('1122334455', this)">Salin</button>
        </div>
        <div style="margin-top:10px;padding:10px 14px;background:#FEF3C7;border-radius:8px;font-size:12px;color:#92400E">
            <i class="ti ti-alert-triangle" style="vertical-align:-2px;margin-right:4px"></i>
            Transfer tepat <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> — selesaikan dalam <strong>2 jam</strong>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-title">📱 Pembayaran QRIS</div>
        <div style="text-align:center;padding:1rem">
            <img src="{{ asset('images/qris bakenbite.jpeg') }}" alt="QRIS Bake N Bite"
                 style="max-width:220px;width:100%;border-radius:12px;border:0.5px solid var(--border)">
            <div style="margin-top:12px;font-size:13px;color:var(--muted)">
                Scan QRIS di atas menggunakan aplikasi e-wallet atau m-banking apapun
            </div>
        </div>
    </div>
    @endif

    {{-- Upload Bukti --}}
    <div class="card">
        <div class="card-title">📎 Upload Bukti Pembayaran</div>
        <form method="POST" action="{{ route('order.upload-proof', $order->order_number) }}" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="upload-area" id="uploadArea">
                <input type="file" name="payment_proof" id="fileInput" accept="image/*" onchange="previewFile(this)">
                <i class="ti ti-photo-up upload-icon"></i>
                <div class="upload-text">Klik atau drag foto bukti transfer</div>
                <div class="upload-hint">JPG, PNG — Maks 3MB</div>
                <img id="previewImg" class="preview-img" src="" alt="Preview">
            </div>
            @error('payment_proof')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror

            <button type="submit" class="btn-upload" id="uploadBtn">
                <i class="ti ti-upload"></i> Upload & Konfirmasi
            </button>
        </form>

        {{-- Tombol WA Admin --}}
        @php
            $adminPhone = env('ADMIN_WHATSAPP_NUMBER', '6281234567890');
            $items = $order->orderItems->map(fn($i) => ($i->product->name ?? '-') . ' ×' . $i->quantity)->join(', ');
            $waMsg = "Halo admin Bake N Bite!\n\n"
                . "Saya ingin konfirmasi pembayaran pesanan berikut:\n\n"
                . "No. Pesanan: *{$order->order_number}*\n"
                . "Nama: *{$order->customer_name}*\n"
                . "Produk: {$items}\n"
                . "Total: *Rp " . number_format($order->total_price, 0, ',', '.') . "*\n"
                . "Metode: " . strtoupper($order->payment_method) . "\n"
                . "Pickup: " . \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') . " jam {$order->pickup_time}\n\n"
                . "Terlampir bukti pembayaran. Mohon dikonfirmasi. Terima kasih!";
            $waUrl = 'https://wa.me/' . $adminPhone . '?text=' . rawurlencode($waMsg);
        @endphp
        <a href="{{ $waUrl }}" target="_blank" class="btn-wa">
            <i class="ti ti-brand-whatsapp"></i> Kirim Bukti via WhatsApp
        </a>
        <div style="text-align:center;font-size:11px;color:var(--muted);margin-top:8px">
            Upload bukti di atas <strong>DAN</strong> kirim via WhatsApp untuk konfirmasi lebih cepat
        </div>
    </div>

    {{-- Detail Ringkas --}}
    <div class="card">
        <div class="card-title">Detail Pesanan</div>
        @foreach($order->orderItems as $item)
        <div class="detail-row">
            <span class="detail-label">{{ $item->product->name ?? '—' }} × {{ $item->quantity }}</span>
            <span class="detail-value">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
        </div>
        @endforeach
        <div class="detail-row" style="font-size:15px;color:var(--brown)">
            <span>Total</span>
            <span class="detail-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Pickup</span>
            <span class="detail-value">{{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}, {{ $order->pickup_time }}</span>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function previewFile(input) {
    const area  = document.getElementById('uploadArea');
    const img   = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            img.style.display = 'block';
            area.classList.add('has-file');
            area.querySelector('.upload-text').textContent = input.files[0].name;
            area.querySelector('.upload-hint').textContent = (input.files[0].size / 1024).toFixed(0) + ' KB';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        btn.textContent = '✓ Tersalin';
        btn.style.background = '#2D7A4F';
        setTimeout(() => { btn.textContent = 'Salin'; btn.style.background = ''; }, 2000);
    });
}
</script>
@endpush
