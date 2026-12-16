@extends('layout')

@section('content')
<div style="margin-bottom: 14px;">
    <a class="chip" href="{{ route('admin.folder', $t->user_id) }}">← Kembali ke Folder</a>
</div>

<div class="card" style="border-top: 5px solid var(--primary);">
    <h2 style="margin-bottom: 4px;">✏️ Edit Format Treatment</h2>
    <p class="muted" style="margin-bottom: 16px;">Perbarui detail format laporan treatment terapis</p>

    <form method="post" action="{{ route('admin.update', $t) }}">
        @csrf
        @method('PUT')

        <label>
            Format Teks
            <textarea name="text" placeholder="Masukkan format teks..." style="min-height: 130px;">{{ old('text', $t->text) }}</textarea>
        </label>

        <div class="form-grid-3">
            <label>
                Tanggal
                <input type="date" name="date" value="{{ old('date', $t->date) }}">
            </label>
            <label>
                Harga Treatment (Rp)
                <input type="number" name="harga" value="{{ old('harga', $t->harga) }}">
            </label>
            <label>
                Transport (Rp)
                <input type="number" name="transport" value="{{ old('transport', $t->transport) }}">
            </label>
        </div>

        <div class="form-grid-2">
            <label>
                Metode Pembayaran
                <select name="payment" id="p" onchange="toggleCashStatus()">
                    <option value="CASH" @selected($t->payment === 'CASH')>Cash</option>
                    <option value="TF" @selected($t->payment === 'TF')>Transfer (TF)</option>
                </select>
            </label>
            <label id="c">
                Status Cash
                <select name="cash_status">
                    @foreach(['belum'=>'Belum disetor','transfer'=>'Sudah ditransfer','langsung'=>'Bayar langsung'] as $k=>$v)
                        <option value="{{ $k }}" @selected($t->cash_status === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="row" style="justify-content: flex-end; margin-bottom: 0; margin-top: 4px;">
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

<div class="card" style="border: 1px solid rgba(220, 38, 38, 0.22); background: var(--danger-light);">
    <div class="row" style="margin-bottom: 0;">
        <div>
            <b style="color: #991b1b; display: block; font-size: 0.95rem;">Hapus Format Ini?</b>
            <span class="muted" style="color: #b91c1c; font-size: 0.8rem;">Tindakan ini tidak dapat dibatalkan.</span>
        </div>
        <form method="post" action="{{ route('admin.destroy', $t) }}" onsubmit="return confirm('Hapus format ini?')" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Hapus Format</button>
        </form>
    </div>
</div>

<script>
    function toggleCashStatus() {
        const payment = document.getElementById('p');
        const cashStatusDiv = document.getElementById('c');
        if (!payment || !cashStatusDiv) return;
        if (payment.value === 'TF') {
            cashStatusDiv.style.opacity = '0.5';
            cashStatusDiv.style.pointerEvents = 'none';
        } else {
            cashStatusDiv.style.opacity = '1';
            cashStatusDiv.style.pointerEvents = 'auto';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleCashStatus);
</script>
@endsection