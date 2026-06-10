@extends('layouts.app')
@section('title', 'Profil Saya')

@push('styles')
<style>
    .profile-wrap { max-width: 600px; margin: 0 auto; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 500; color: var(--brown); margin-bottom: 2rem; }
    .card { background: var(--card); border: 0.5px solid var(--border); border-radius: 14px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 17px; font-weight: 500; color: var(--brown); margin-bottom: 1.25rem; }
    .form-group { margin-bottom: 1.1rem; }
    .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 10px 14px; font-family: 'DM Sans', sans-serif; font-size: 14px; border: 0.5px solid var(--border); border-radius: 9px; background: var(--card); color: var(--text); outline: none; transition: border-color 0.15s; }
    .form-control:focus { border-color: var(--brown-light); }
    .invalid-feedback { font-size: 11px; color: var(--accent); margin-top: 4px; display: block; }
    .btn-save { padding: 10px 22px; background: var(--brown); color: #FDF6EC; border: none; border-radius: 9px; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; }
    .btn-save:hover { background: var(--brown-light); }
    .btn-danger { padding: 10px 22px; background: #FEE2E2; color: #991B1B; border: 0.5px solid #FECACA; border-radius: 9px; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s; }
    .btn-danger:hover { background: #FECACA; }
    .alert-success { background: #D1FAE5; border: 0.5px solid #A7F3D0; border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #065F46; margin-bottom: 1rem; }
</style>
@endpush

@section('content')

<div class="profile-wrap">
    <h1 class="page-title">Profil Saya</h1>

    {{-- Profile Info --}}
    <div class="card">
        <div class="card-title">Informasi Profil</div>

        @if(session('status') === 'profile-updated')
            <div class="alert-success"><i class="ti ti-circle-check" style="vertical-align:-2px;margin-right:4px"></i> Profil berhasil diperbarui.</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name', 'updateProfileInformation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email', 'updateProfileInformation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <button type="submit" class="btn-save"><i class="ti ti-check"></i> Simpan</button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="card">
        <div class="card-title">Ubah Password</div>

        @if(session('status') === 'password-updated')
            <div class="alert-success"><i class="ti ti-circle-check" style="vertical-align:-2px;margin-right:4px"></i> Password berhasil diperbarui.</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="form-group">
                <label class="form-label">Password Saat Ini</label>
                <input type="password" name="current_password" class="form-control" autocomplete="current-password">
                @error('current_password', 'updatePassword')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" autocomplete="new-password">
                @error('password', 'updatePassword')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
            </div>

            <button type="submit" class="btn-save"><i class="ti ti-lock-check"></i> Update Password</button>
        </form>
    </div>

    {{-- Delete Account --}}
    <div class="card" style="border-color:#FECACA">
        <div class="card-title" style="color:#991B1B">Hapus Akun</div>
        <p style="font-size:14px;color:var(--muted);margin-bottom:1.25rem">
            Setelah akun dihapus, semua data dan riwayat pesanan akan dihapus secara permanen. Tindakan ini tidak bisa dibatalkan.
        </p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini permanen.')">
            @csrf
            @method('delete')
            <div class="form-group">
                <label class="form-label">Konfirmasi dengan password kamu</label>
                <input type="password" name="password" class="form-control" style="border-color:#FECACA" required>
                @error('password', 'userDeletion')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn-danger"><i class="ti ti-trash"></i> Hapus Akun Saya</button>
        </form>
    </div>
</div>

@endsection
