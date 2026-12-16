@extends('layout')

@section('content')
<style>
    .blue-theme-wrap {
        --b-bg: #f4f7fe;
        --b-card: #ffffff;
        --b-soft: #eef4ff;
        --b-soft-hover: #e0ebff;
        --b-primary: #2563eb;
        --b-primary-dark: #1d4ed8;
        --b-text: #0f172a;
        --b-muted: #64748b;
        --b-border: #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .bento-card {
        background: var(--b-card);
        border: 1px solid var(--b-border);
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 4px 20px -4px rgba(37, 99, 235, 0.06);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--b-soft);
        color: var(--b-primary);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 16px;
    }

    .absen-hero {
        text-align: center;
        padding: 28px 20px;
        background: linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
    }

    .btn-absen-modern {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 148px;
        height: 148px;
        border-radius: 36px; /* Squircle modern ala iOS/UI referensi, bukan bulat jadul */
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 1rem;
        gap: 8px;
        cursor: pointer;
        margin: 12px auto 16px;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.4);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-absen-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 28px -6px rgba(37, 99, 235, 0.5);
    }

    .btn-absen-modern:active {
        transform: scale(0.97);
    }

    .done-badge {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: #dbeafe;
        color: var(--b-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .shortcut-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--b-soft);
        border: 1px solid #dbeafe;
        border-radius: 18px;
        padding: 16px 20px;
        text-decoration: none;
        color: var(--b-text);
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .shortcut-card:hover {
        background: var(--b-soft-hover);
        transform: translateY(-1px);
    }

    .shortcut-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #ffffff;
        color: var(--b-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.08);
    }

    .count-pill {
        background: var(--b-primary);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 4px 12px;
        border-radius: 999px;
    }
</style>

<div class="blue-theme-wrap">
    <!-- KARTU UTAMA ABSENSI -->
    <div class="bento-card absen-hero">
        <div class="status-pill">
            <span>📅 {{ now()->format('d/m/Y') }}</span>
            <span>·</span>
            <span>Batas 10.00 WIB</span>
        </div>

        @if($absen)
            <div>
                <div class="done-badge">
                    <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h2 style="margin: 0 0 6px; font-size: 1.25rem; color: var(--b-text);">Sudah Absen Masuk</h2>
                <p style="margin: 0 0 12px; color: var(--b-muted); font-size: 0.9rem;">
                    Tercatat pukul <strong style="color: var(--b-primary);">{{ substr($absen->time, 0, 5) }} WIB</strong>
                </p>
                <span style="display: inline-block; background: #eff6ff; color: #1e40af; font-size: 0.8rem; font-weight: 600; padding: 5px 12px; border-radius: 10px;">
                    📍 {{ $absen->distance }} m dari titik kantor
                </span>
            </div>

        @elseif($tutup)
            <div style="padding: 12px 0;">
                <div class="done-badge" style="background: #f1f5f9; color: #64748b;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 style="margin: 0 0 4px; font-size: 1.15rem; color: var(--b-text);">Absen Hari Ini Ditutup</h2>
                <p style="margin: 0; font-size: 0.85rem; color: var(--b-muted);">Batas waktu absensi masuk telah berakhir.</p>
            </div>

        @else
            <form id="f" method="post" action="{{ route('absen') }}" style="margin: 0;">
                @csrf
                <input type="hidden" name="lat">
                <input type="hidden" name="lng">
                <input type="hidden" name="accuracy">
                
                <button type="button" id="b" class="btn-absen-modern">
                    <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Absen Masuk</span>
                </button>
            </form>
            <div id="s" style="font-size: 0.82rem; color: var(--b-muted);">
                Tekan sekali, lokasi GPS terbaca otomatis.
            </div>
        @endif
    </div>

    <!-- KARTU PINTASAN TREATMENT (ALA KARTU LIST DI REFERENSI) -->
    <a class="shortcut-card" href="{{ route('treatments') }}">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="shortcut-icon">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--b-text);">Jadwal Treatment Hari Ini</div>
                <div style="font-size: 0.78rem; color: var(--b-muted);">Ketuk untuk melihat detail format</div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <span class="count-pill">{{ $jumlah }}</span>
            <svg width="18" height="18" fill="none" stroke="#2563eb" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </div>
    </a>
</div>
@endsection