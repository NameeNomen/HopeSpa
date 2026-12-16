@extends('layout')

@section('content')
@php
  $nama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  $max = max(1, max($chart));
  $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
@endphp

<div class="card" style="padding: 14px 16px;">
    <form class="form-grid-2" id="filter" style="gap: 10px;">
        <select name="tahun" onchange="this.form.submit()" style="background: var(--primary-light); border-color: var(--primary-border); color: var(--primary); font-weight: 600;">
            @foreach(range(now()->year + 1, now()->year - 3) as $y)
                <option value="{{ $y }}" @selected($y === $tahun)>{{ $y }}</option>
            @endforeach
        </select>
        <select name="terapis" onchange="this.form.submit()" style="background: var(--primary-light); border-color: var(--primary-border); color: var(--primary); font-weight: 600;">
            <option value="0">Semua terapis</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" @selected($u->id === $uid)>{{ $u->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card" style="border-top: 4px solid var(--primary);">
    <h3>Penjualan {{ $tahun }}: <span style="color: var(--primary);">{{ $rp(array_sum($chart)) }}</span></h3>
    <div class="scroll">
        <div style="display: flex; align-items: flex-end; gap: 6px; height: 175px; min-width: 420px; padding: 12px 8px 6px; background: #f8fafc; border-radius: var(--radius-md); border: 1px solid var(--border);">
            @foreach($chart as $m => $v)
                <a title="{{ $nama[$m-1] }}: {{ $rp($v) }}" href="?tahun={{ $tahun }}&terapis={{ $uid }}&bulan={{ $m }}" style="flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; text-decoration: none; min-width: 0;">
                    <span style="display: block; width: 100%; height: {{ round($v / $max * 85) }}%; min-height: 4px; border-radius: 6px 6px 0 0; background: {{ $m === $bulan ? 'var(--primary)' : '#93c5fd' }};"></span>
                    <span class="muted" style="font-size: 11px; margin-top: 6px; font-weight: {{ $m === $bulan ? '700' : '500' }}; color: {{ $m === $bulan ? 'var(--primary)' : 'var(--text-muted)' }};">{{ $nama[$m-1] }}</span>
                </a>
            @endforeach
        </div>
    </div>
    <div class="muted" style="margin-top: 10px;">Ketuk batang untuk lihat rincian. Transport tidak dihitung.</div>
</div>

<div class="row" style="margin-top: 18px; margin-bottom: 10px;">
    <h2 style="margin-bottom: 0; font-size: 1.2rem;">{{ $nama[$bulan-1] }} {{ $tahun }}: <span style="color: var(--primary);">{{ $rp($chart[$bulan]) }}</span></h2>
</div>

@forelse($per as $id => $items)
<details class="card">
    <summary>
        <div style="min-width: 0; flex: 1;">
            <div style="overflow-wrap: anywhere;">
                <b>{{ $users->firstWhere('id', $id)?->name }}</b> · {{ $items->count() }} treatment · <span style="color: var(--primary);">{{ $rp($items->sum('harga')) }}</span>
            </div>
            <div class="muted" style="margin-top: 4px; font-weight: 500; font-size: 0.78rem;">
                TF {{ $rp($items->where('payment','TF')->sum('harga')) }} · Cash belum disetor {{ $rp($items->where('cash_status','belum')->sum(fn ($t) => $t->harga + $t->transport)) }}
            </div>
        </div>
    </summary>
    <div class="details-content scroll" style="padding: 12px 0;">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tamu</th>
                    <th>Treatment</th>
                    <th>Harga</th>
                    <th>Bayar</th>
                </tr>
            </thead>
            <tbody>
            @foreach($items as $t)
                <tr>
                    <td style="font-weight: 600; color: var(--primary); white-space: nowrap;">{{ substr($t->date, 8) }}</td>
                    <td>{{ $t->nama }}</td>
                    <td>{{ $t->treatment }}</td>
                    <td style="font-weight: 600; white-space: nowrap;">{{ $rp($t->harga) }}</td>
                    <td style="white-space: nowrap;"><span class="tag">{{ $t->payment }} {{ $t->cash_status }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</details>
@empty
<div class="card muted" style="text-align: center; padding: 28px 16px;">
    Belum ada penjualan di bulan ini.
</div>
@endforelse
@endsection