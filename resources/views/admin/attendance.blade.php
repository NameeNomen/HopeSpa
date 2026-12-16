@extends('layout')

@section('content')
<div class="card">
    <div class="row" style="margin-bottom: 0;">
        <div>
            <h2 style="margin-bottom: 2px;">📅 Rekap Absensi</h2>
            <p class="muted">Data kehadiran harian terapis</p>
        </div>
        <form id="form-bulan" style="margin: 0;">
            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()" style="background: var(--primary-light); border-color: var(--primary-border); font-weight: 600; color: var(--primary);">
        </form>
    </div>
</div>

<div class="grid">
@foreach($per as $items)
    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--secondary);">
        <div class="row" style="margin-bottom: 4px; align-items: flex-start;">
            <b style="font-size: 1rem; overflow-wrap: anywhere;">{{ $items->first()->user->name }}</b>
        </div>
        <div class="muted" style="margin-bottom: 10px;">Terapis</div>
        <span class="tag success">{{ $items->count() }} Hari Masuk</span>
    </div>
@endforeach
</div>

<div class="card" style="padding: 16px 0;">
    <div style="padding: 0 16px 12px;">
        <h3 style="margin-bottom: 0;">Detail Log Absen</h3>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Terapis</th>
                    <th>Jam</th>
                    <th style="text-align: right;">Jarak</th>
                </tr>
            </thead>
            <tbody>
            @forelse($rows as $a)
                <tr>
                    <td style="font-weight: 600; color: var(--primary); white-space: nowrap;">{{ $a->date }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td style="white-space: nowrap;">
                        <span style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 0.82rem;">
                            {{ substr($a->time, 0, 5) }}
                        </span>
                    </td>
                    <td style="text-align: right; font-weight: 600; color: var(--text-muted); white-space: nowrap;">{{ $a->distance }} m</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="muted" style="text-align: center; padding: 28px 16px;">
                        Belum ada absen di bulan ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection