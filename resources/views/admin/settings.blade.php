@extends('layout')

@section('content')
<div class="card" style="border-left: 5px solid var(--primary);">
    <h3>Titik kantor (radius absen 50 m)</h3>
    <p class="muted" style="margin-bottom: 14px;">Berdiri di kantor, tekan tombol ambil lokasi, lalu simpan. Atau salin angka dari Google Maps.</p>
    <form method="post" action="{{ route('admin.office') }}">
        @csrf
        <div class="form-grid-2">
            <label>
                Latitude
                <input name="lat" id="lat" value="{{ $office['lat'] ?? '' }}" required>
            </label>
            <label>
                Longitude
                <input name="lng" id="lng" value="{{ $office['lng'] ?? '' }}" required>
            </label>
        </div>
        <div class="row" style="justify-content: flex-start; margin-bottom: 0; margin-top: 4px;">
            <button type="button" class="alt" id="g">Ambil lokasi saya</button>
            <button type="submit">Simpan</button>
        </div>
    </form>
</div>

<div class="card" style="border-left: 5px solid var(--secondary);">
    <h3>Ganti password admin</h3>
    <form method="post" action="{{ route('admin.password') }}">
        @csrf
        <div class="form-grid-2" style="align-items: end;">
            <label style="margin: 0;">
                Password Baru
                <input type="password" name="password" placeholder="Password baru" required>
            </label>
            <button type="submit">Ganti</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('g');
        if (btn) {
            btn.addEventListener('click', function() {
                if (!navigator.geolocation) {
                    alert('Browser tidak mendukung geolokasi.');
                    return;
                }
                const originalText = btn.textContent;
                btn.textContent = 'Mengambil lokasi...';
                navigator.geolocation.getCurrentPosition(
                    pos => {
                        document.getElementById('lat').value = pos.coords.latitude.toFixed(6);
                        document.getElementById('lng').value = pos.coords.longitude.toFixed(6);
                        btn.textContent = originalText;
                    },
                    () => {
                        alert('Gagal mengambil lokasi. Pastikan izin lokasi aktif.');
                        btn.textContent = originalText;
                    }
                );
            });
        }
    });
</script>
@endsection