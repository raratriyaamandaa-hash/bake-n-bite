@extends('layouts.app')
@section('title', 'Buat Pesanan')

@push('styles')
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
@endpush

@section('content')

<div class="order-form">
    <div class="section-title">Buat Pesanan</div>

    <form method="POST" action="/order" id="orderForm">
        @csrf

        <!-- Pilih Produk -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">1. Pilih Produk</div>
            <div class="product-grid" id="productGrid">
                @foreach($products as $product)
                <div class="product-item" id="product-{{ $product->id }}" onclick="toggleProduct({{ $product->id }})">
                    <div class="product-emoji">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:6px">
                        @else
                            🍞
                        @endif
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:500;font-size:14px;margin-bottom:2px">{{ $product->name }}</div>
                        <div style="font-size:13px;color:var(--brown-light)">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div style="font-size:11px;color:var(--muted)">Stok: {{ $product->stock }}</div>
                    </div>
                    <div class="qty-control" id="qty-ctrl-{{ $product->id }}" style="display:none" onclick="event.stopPropagation()">
                        <button type="button" class="qty-btn" onclick="changeQty({{ $product->id }}, -1)">−</button>
                        <span id="qty-display-{{ $product->id }}" style="font-weight:500;min-width:20px;text-align:center">1</span>
                        <button type="button" class="qty-btn" onclick="changeQty({{ $product->id }}, 1)">+</button>
                    </div>

                    <input type="hidden" name="products[{{ $loop->index }}][id]"
                           id="input-id-{{ $product->id }}" value="{{ $product->id }}" disabled>
                    <input type="hidden" name="products[{{ $loop->index }}][quantity]"
                           id="input-qty-{{ $product->id }}" value="1" disabled>
                </div>
                @endforeach
            </div>
            @error('products') <div class="invalid-feedback">Pilih minimal 1 produk</div> @enderror
        </div>

        <!-- Data Pelanggan -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">2. Data Pemesan</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon / WhatsApp *</label>
                    <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required placeholder="0812xxxxxxxx">
                    @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email (opsional)</label>
                <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
            </div>
        </div>

        <!-- Waktu Pickup -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">3. Jadwal Pickup</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Tanggal Pickup *</label>
                    <input type="date" name="pickup_date" class="form-control" value="{{ old('pickup_date') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    @error('pickup_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Jam Pickup *</label>
                    <select name="pickup_time" class="form-control" required>
                        <option value="">Pilih jam...</option>
                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'] as $time)
                            <option value="{{ $time }}" {{ old('pickup_time')==$time?'selected':'' }}>{{ $time }} WIB</option>
                        @endforeach
                    </select>
                    @error('pickup_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Misalnya: tanpa gula, topping khusus, dll...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="card">
            <div class="form-label" style="font-size:15px;margin-bottom:12px">4. Metode Pembayaran</div>
            <div class="pay-grid">
                @foreach(['cod'=>['label'=>'COD (Bayar di Tempat)','icon'=>'💵'],'transfer'=>['label'=>'Transfer Bank','icon'=>'🏦'],'qris'=>['label'=>'QRIS','icon'=>'📱']] as $val => $opt)
                <label class="pay-option" id="pay-{{ $val }}" onclick="selectPay('{{ $val }}')">
                    <span style="font-size:22px">{{ $opt['icon'] }}</span>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $val === 'cod' ? 'COD' : ($val === 'transfer' ? 'Transfer Bank' : 'QRIS') }}</div>
                        <div style="font-size:11px;color:var(--muted)">{{ $val === 'cod' ? 'Bayar saat pickup' : ($val === 'transfer' ? 'BRI / BCA / Mandiri' : 'Semua e-wallet') }}</div>
                    </div>
                    <input type="radio" name="payment_method" value="{{ $val }}" id="pay-input-{{ $val }}"
                           style="margin-left:auto" {{ old('payment_method')==$val?'checked':'' }}>
                </label>
                @endforeach
            </div>
            @error('payment_method')<div class="invalid-feedback" style="margin-top:6px">Pilih metode pembayaran</div>@enderror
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

@endsection

@push('scripts')
<script>
const products = @json($products->map(fn($p) => ['id'=>$p->id,'name'=>$p->name,'price'=>$p->price]));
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
@endpush
