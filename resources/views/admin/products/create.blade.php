@extends('layouts.admin')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', isset($product) ? 'Edit Produk' : 'Tambah Produk Baru')

@section('content')

<div style="max-width:640px">
    <a href="/admin/products" class="btn btn-sm" style="margin-bottom:1.25rem">
        <i class="ti ti-arrow-left"></i> Kembali
    </a>

    <div class="card">
        <form method="POST" action="{{ isset($product) ? '/admin/products/'.$product->id : '/admin/products' }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Nama Produk <span style="color:var(--accent)">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi <span style="color:var(--accent)">*</span></label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) <span style="color:var(--accent)">*</span></label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required min="0">
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Stok <span style="color:var(--accent)">*</span></label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? '') }}" required min="0">
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Foto Produk</label>
                @if(isset($product) && $product->image)
                    <div style="margin-bottom:8px">
                        <img src="{{ asset('storage/'.$product->image) }}" alt="Foto"
                             style="height:100px;border-radius:8px;object-fit:cover">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg">
                <div class="form-hint">Format: JPG, PNG. Maks 2MB.</div>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:1.25rem">
                <label class="form-check">
                    <input type="checkbox" name="is_ready_now" value="1" {{ old('is_ready_now', $product->is_ready_now ?? false) ? 'checked' : '' }}>
                    Tersedia langsung (Ready Now)
                </label>
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                    Aktif (tampil di toko)
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%">
                <i class="ti ti-check"></i> {{ isset($product) ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
        </form>
    </div>
</div>

@endsection
