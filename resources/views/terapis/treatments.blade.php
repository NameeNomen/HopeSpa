@extends('layout')

@section('content')
<style>
    .tr-wrap {
        --t-primary: #2563eb;
        --t-soft: #eff6ff;
        --t-border: #e2e8f0;
        --t-text: #0f172a;
        --t-muted: #64748b;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .tr-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        background: #ffffff;
        padding: 12px 16px;
        border-radius: 16px;
        border: 1px solid var(--t-border);
    }

    .btn-back-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--t-soft);
        color: var(--t-primary);
        font-weight: 600;
        font-size: 0.85rem;
        padding: 8px 14px;
        border-radius: 12px;
        text-decoration: none;
        transition: background 0.2s ease;
    }

    .btn-back-pill:hover {
        background: #dbeafe;
    }

    .date-picker-clean {
        border: 1px solid #bfdbfe;
        background: #f8faff;
        color: var(--t-primary);
        font-weight: 600;
        font-size: 0.85rem;
        padding: 7px 12px;
        border-radius: 12px;
        outline: none;
        cursor: pointer;
    }

    /* KARTU ITEM ALA REFERENSI SOFT BLUE */
    .tr-item-card {
        background: #ffffff;
        border: 1px solid var(--t-border);
        border-radius: 18px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .tr-item-card.is-open {
        border-color: #93c5fd;
        box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.12);
    }

    .tr-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        background: transparent;
        border: none;
        text-align: left;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .tr-trigger:hover {
        background: #f8faff;
    }

    .tr-avatar-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: var(--t-soft);
        color: var(--t-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .tr-jam-badge {
        display: inline-block;
        background: #dbeafe;
        color: #1e40af;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
        margin-left: 6px;
    }

    .tr-chevron {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #f1f5f9;
        color: var(--t-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s ease, color 0.2s ease;
    }

    .tr-item-card.is-open .tr-chevron {
        transform: rotate(180deg);
        background: var(--t-primary);
        color: #ffffff;
    }

    /* SMOOTH DROPDOWN CONTENT (ANTI KAKU) */
    .tr-collapse {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.28s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .tr-item-card.is-open .tr-collapse {
        grid-template-rows: 1fr;
    }

    .tr-collapse-inner {
        overflow: hidden;
    }

    .tr-body {
        padding: 0 18px 18px;
        border-top: 1px dashed #e2e8f0;
        margin-top: 2px;
        padding-top: 14px;
    }

    .tr-pre {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.82rem;
        line-height: 1.5;
        color: #1e293b;
        white-space: pre-wrap;
        word-break: break-word;
        margin: 0 0 10px;
    }

    .btn-copy-mini {
        background: var(--t-soft);
        color: var(--t-primary);
        border: 1px solid #bfdbfe;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-copy-mini:hover {
        background: var(--t-primary);
        color: #ffffff;
    }
</style>

<div class="tr-wrap">
    <!-- TOP BAR NAVIGASI & FILTER TANGGAL -->
    <div class="tr-topbar">
        <a class="btn-back-pill" href="{{ route('home') }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali</span>
        </a>
        <form style="margin: 0;">
            <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="date-picker-clean">
        </form>
    </div>

    <div style="padding: 0 4px;">
        <h2 style="margin: 0; font-size: 1.15rem; color: var(--t-text);">Jadwal Treatment</h2>
        <p style="margin: 2px 0 0; font-size: 0.82rem; color: var(--t-muted);">Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</p>
    </div>

    <!-- LIST TREATMENT DENGAN SMOOTH ACCORDION -->
    @forelse($list as $t)
        <div class="tr-item-card">
            <button type="button" class="tr-trigger" aria-expanded="false">
                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <div class="tr-avatar-icon">
                        {{ strtoupper(substr($t->nama ?: 'T', 0, 1)) }}
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--t-text); display: flex; align-items: center; flex-wrap: wrap; gap: 4px;">
                            <span>{{ $t->nama ?: 'Tanpa nama' }}</span>
                            <span class="tr-jam-badge">{{ $t->jam }}</span>
                        </div>
                        <div style="font-size: 0.8rem; color: var(--t-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;">
                            {{ $t->treatment }}
                        </div>
                    </div>
                </div>

                <div class="tr-chevron">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </button>

            <div class="tr-collapse">
                <div class="tr-collapse-inner">
                    <div class="tr-body">
                        <pre class="tr-pre">{{ $t->text }}</pre>
                        <div style="display: flex; justify-content: flex-end;">
                            <button type="button" class="btn-copy-mini" onclick="copyFormat(this)">📋 Salin Format</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 18px; padding: 36px 20px; text-align: center; color: var(--t-muted); font-size: 0.9rem;">
            Belum ada jadwal treatment di tanggal ini.
        </div>
    @endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Smooth toggle accordion (anti kaku)
    document.querySelectorAll('.tr-trigger').forEach(btn => {
        btn.addEventListener('click', function () {
            const card = this.closest('.tr-item-card');
            const isOpen = card.classList.toggle('is-open');
            this.setAttribute('aria-expanded', isOpen);
        });
    });
});

function copyFormat(btn) {
    const pre = btn.closest('.tr-body').querySelector('.tr-pre');
    if (!pre) return;
    navigator.clipboard.writeText(pre.textContent.trim()).then(() => {
        const ori = btn.textContent;
        btn.textContent = '✅ Tersalin!';
        setTimeout(() => btn.textContent = ori, 1500);
    });
}
</script>
@endsection