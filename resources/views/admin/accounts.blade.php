@extends('layout')

@section('content')
<div class="row">
    <h2>Kelola Akun Terapis</h2>
</div>

<div class="card" style="border-left: 5px solid var(--primary);">
    <h3>👤 Tambah Terapis Baru</h3>
    <form method="post" action="{{ route('admin.accounts.create') }}">
        @csrf
        <div class="form-grid-2">
            <label>
                Nama Login
                <input name="name" placeholder="Nama (dipakai untuk login)" required>
            </label>
            <label>
                Password
                <input type="password" name="password" placeholder="Password, minimal 4 karakter" required>
            </label>
        </div>
        <div class="row" style="justify-content: flex-end; margin-bottom: 0; margin-top: 4px;">
            <button type="submit">Buat Akun</button>
        </div>
    </form>
</div>

<h3 style="margin: 20px 0 10px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">
    Daftar Akun Terapis
</h3>

@foreach($list as $u)
<details class="card">
    <summary>
        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
            <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <div style="min-width: 0;">
                <b style="display: block; overflow-wrap: anywhere;">{{ $u->name }}</b>
                <span class="muted" style="font-size: 0.75rem;">Ketuk untuk edit / hapus</span>
            </div>
        </div>
    </summary>
    <div class="details-content">
        <form method="post" action="{{ route('admin.accounts.update', $u) }}">
            @csrf
            @method('PUT')
            <div class="form-grid-2">
                <label>
                    Nama
                    <input name="name" value="{{ $u->name }}" required>
                </label>
                <label>
                    Password Baru
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">
                </label>
            </div>
            <div class="row" style="justify-content: flex-start; margin-bottom: 0; margin-top: 4px;">
                <button type="submit">Simpan Perubahan</button>
            </div>
        </form>

        <form method="post" action="{{ route('admin.accounts.delete', $u) }}" onsubmit="return confirm('Hapus akun ini?')" style="margin-top: 12px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Hapus Akun</button>
        </form>
    </div>
</details>
@endforeach
@endsection