@extends('layout')

@section('content')
<style>
    #format-form input[type="text"],
    #format-form input[type="number"],
    #format-form select,
    #pdf-panel input[type="number"],
    #pdf-panel select {
        padding: 8px 12px !important;
        font-size: 0.88rem !important;
        height: 38px !important;
        background: #f8fafc;
        border-color: #e2e8f0;
    }
    #format-form input:focus,
    #format-form select:focus,
    #format-form textarea:focus,
    #pdf-panel input:focus {
        background: #ffffff !important;
        border-color: var(--primary) !important;
    }
    #format-form label,
    #pdf-panel label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        gap: 4px;
    }
    .sec-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--primary);
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 6px;
        margin-bottom: 12px;
    }
    .day-pill-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(115px, 1fr));
        gap: 8px;
        max-height: 220px;
        overflow-y: auto;
        padding: 4px;
    }
    .day-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #e2e8f0;
        background: #fffbeb;
        color: #b45309;
        user-select: none;
        transition: all 0.15s ease;
    }
    .day-pill.is-libur {
        background: #f1f5f9;
        color: #64748b;
        border-color: #cbd5e1;
        text-decoration: line-through;
    }
</style>

<div class="card">
    <div class="row" style="margin-bottom: 0;">
        <div style="min-width: 0;">
            <h2 style="margin-bottom: 2px;">📁 {{ $user->name }}</h2>
            <p class="muted">Format laporan & riwayat treatment</p>
        </div>
        <form id="filter-bulan" style="margin: 0;">
            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()" style="background: var(--primary-light); border-color: var(--primary-border); font-weight: 600; color: var(--primary);">
        </form>
    </div>
</div>

@unless($user->trashed())
<details class="card" open style="border-left: 4px solid var(--secondary);">
    <summary style="font-weight: 700; font-size: 1rem; cursor: pointer;">
        <span style="color: var(--primary);">+ Buat Laporan Baru</span>
    </summary>
    
    <div class="details-content" style="margin-top: 14px;">
        <form method="post" action="{{ route('admin.store', $user) }}" id="format-form" style="display: flex; flex-direction: column; gap: 18px;">
            @csrf

            <!-- STEP 1: PASTE WA -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 14px; border-radius: var(--radius-md);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="font-weight: 700; font-size: 0.82rem; color: var(--primary);">1. Tempel Format WA</span>
                    <button type="button" class="alt" id="btn-parse" style="padding: 4px 10px; font-size: 0.75rem;">⚡ Ekstrak ke Form</button>
                </div>
                <textarea id="wa-paste" rows="3" style="background: #ffffff; font-size: 0.85rem; padding: 8px 10px;" placeholder="Paste chat reservasi dari WhatsApp di sini...">{{ old('wa_raw') }}</textarea>
            </div>

            <!-- STEP 2: RINGKASAN INTI -->
            <div>
                <div class="sec-title">2. Ringkasan Transaksi</div>
                <div class="form-grid-2" style="margin-bottom: 10px;">
                    <label>
                        Nama Klien
                        <input type="text" name="nama" id="f-nama" value="{{ old('nama') }}" placeholder="Nama lengkap">
                    </label>
                    <label>
                        Jadwal Treatment
                        <input type="text" name="tgl_jam" id="f-tgljam" value="{{ old('tgl_jam') }}" placeholder="Tgl & jam">
                    </label>
                </div>

                <div class="form-grid-3" style="margin-bottom: 0;">
                    <label>
                        Treatment
                        <input type="text" name="treatment" id="f-treatment" value="{{ old('treatment') }}" placeholder="Jenis paket">
                    </label>
                    <label>
                        Harga (Rp)
                        <input type="number" name="harga" id="f-harga" value="{{ old('harga') }}" placeholder="189000">
                    </label>
                    <label>
                        Transport (Rp)
                        <input type="number" name="transport" id="f-transport" value="{{ old('transport') }}" placeholder="25000">
                    </label>
                </div>
            </div>

            <!-- STEP 3: DETAIL TAMBAHAN -->
            <details style="border: 1px solid #f1f5f9; border-radius: var(--radius-sm); padding: 10px 12px; background: #ffffff;">
                <summary style="font-size: 0.8rem; font-weight: 600; color: #64748b; cursor: pointer;">
                    ⚙️ Rincian Klien & Terapis (Klik untuk edit manual)
                </summary>
                <div style="margin-top: 12px; display: flex; flex-direction: column; gap: 10px;">
                    <div class="form-grid-3" style="margin-bottom: 0;">
                        <label>
                            Instagram / Kontak
                            <input type="text" name="instagram" id="f-ig" value="{{ old('instagram') }}" placeholder="@username">
                        </label>
                        <label>
                            Gender Klien
                            <select name="gender" id="f-gender">
                                <option value="wanita" @selected(old('gender', 'wanita') === 'wanita')>wanita</option>
                                <option value="pria" @selected(old('gender') === 'pria')>pria</option>
                            </select>
                        </label>
                        <label>
                            Usia & Jml Orang
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="usia" id="f-usia" value="{{ old('usia') }}" placeholder="Usia" style="width: 50%;">
                                <input type="number" name="jumlah_orang" id="f-qty" min="1" value="{{ old('jumlah_orang', '1') }}" title="Jumlah Orang" style="width: 50%;">
                            </div>
                        </label>
                    </div>

                    <label style="margin: 0;">
                        Alamat Lengkap
                        <input type="text" name="alamat" id="f-alamat" value="{{ old('alamat') }}" placeholder="Alamat lengkap klien">
                    </label>

                    <div class="form-grid-2" style="margin-bottom: 0;">
                        <label>
                            Keluhan
                            <input type="text" name="keluhan" id="f-keluhan" value="{{ old('keluhan') }}" placeholder="Keluhan">
                        </label>
                        <label>
                            Tekanan
                            <input type="text" name="tekanan" id="f-tekanan" value="{{ old('tekanan', 'soft ke medium') }}" placeholder="soft / medium / strong">
                        </label>
                    </div>

                    <div class="form-grid-2" style="margin-bottom: 0;">
                        <label>
                            Preferensi Terapis
                            <input type="text" name="pref_terapis" id="f-pref" value="{{ old('pref_terapis', 'wanita') }}">
                        </label>
                        <label>
                            Request Nama Terapis
                            <input type="text" name="req_terapis" id="f-req" value="{{ old('req_terapis', 'belum tau') }}">
                        </label>
                    </div>
                </div>
            </details>

            <!-- STEP 4: PREVIEW & SIMPAN -->
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span class="sec-title" style="border: none; margin: 0; padding: 0;">3. Teks Akhir Tersimpan</span>
                    <button type="button" class="alt" id="btn-sync-text" style="padding: 3px 8px; font-size: 0.72rem;">↻ Update Teks</button>
                </div>
                <textarea name="text" id="f-text" rows="7" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.8rem; line-height: 1.45; background: #f8fafc; padding: 10px;">{{ old('text', $template) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; align-items: flex-end; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                <label style="margin: 0; flex: 1;">
                    Pembayaran
                    <select name="payment" id="f-payment">
                        <option value="CASH" @selected(old('payment') === 'CASH')>Cash</option>
                        <option value="TF" @selected(old('payment') === 'TF')>TF</option>
                    </select>
                </label>
                <button type="submit" style="flex: 2; height: 38px; font-weight: 700;">Simpan Laporan</button>
            </div>
        </form>
    </div>
</details>
@endunless

<!-- PANEL BARU: OPSI BAGI HASIL, UANG MAKAN, ZONK/LIBUR & CETAK PDF -->
<details class="card" id="pdf-panel" style="border-left: 4px solid var(--primary);">
    <summary style="font-weight: 700; font-size: 0.98rem; cursor: pointer;">
        <span style="color: var(--primary);">🖨️ Rekap Gaji & Cetak PDF ({{ $bulan }})</span>
    </summary>
    <div class="details-content" style="display: flex; flex-direction: column; gap: 16px;">
        <div class="form-grid-3" style="margin-bottom: 0;">
            <label>
                Skema Bagi Hasil Treatment
                <select id="pdf-scheme">
                    <option value="30">30% Langsung dari Treatment</option>
                    <option value="40_custom">40% lalu Potong Custom (%)</option>
                </select>
            </label>

            <label id="wrap-custom-cut" style="display: none;">
                Potongan Lanjutan (%)
                <input type="number" id="pdf-custom-cut" min="0" max="100" step="0.5" value="0" placeholder="Misal: 10">
            </label>

            <label>
                Uang Makan / Hari (Rp)
                <div style="display: flex; gap: 6px;">
                    <input type="number" id="pdf-meal-rate" value="19000" placeholder="19000">
                    <button type="button" class="alt" id="btn-save-meal" title="Simpan sebagai nominal default" style="padding: 0 10px; font-size: 0.75rem; height: 38px;">Set Default</button>
                </div>
            </label>
        </div>

        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 12px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-main);">
                    Status Hari Tanpa Treatment (Klik untuk ubah Zonk ↔ Libur)
                </span>
                <span class="muted" style="font-size: 0.74rem;">
                    🟡 Zonk = dapat uang makan · ⚪ Libur = tanpa uang makan
                </span>
            </div>

            @php
                $activeDates = $list->pluck('date')->filter()->unique()->flip()->toArray();
                [$y, $m] = explode('-', $bulan);
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$m, (int)$y);
                $todayStr = now()->format('Y-m-d');
                $emptyDates = [];
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $ds = sprintf('%s-%02d', $bulan, $d);
                    if ($ds <= $todayStr && !isset($activeDates[$ds])) {
                        $emptyDates[] = $ds;
                    }
                }
            @endphp

            @if(count($emptyDates) > 0)
                <div class="day-pill-grid" id="empty-days-grid">
                    @foreach($emptyDates as $ed)
                        <div class="day-pill" data-date="{{ $ed }}" data-status="zonk">
                            <span>{{ \Carbon\Carbon::parse($ed)->format('d M') }}</span>
                            <span class="pill-state">Zonk</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="muted" style="font-size: 0.8rem;">Semua hari berjalan di bulan ini terisi treatment.</div>
            @endif
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 12px;">
            <span class="muted" style="font-size: 0.78rem;">*Transport otomatis dipotong Rp 5.000 per kali jalan.</span>
            <button type="button" id="btn-open-pdf" style="font-weight: 700;">🖨️ Buka & Cetak PDF</button>
        </div>
    </div>
</details>

@if($list->isNotEmpty())
<div class="card" style="padding: 14px 18px; background: #f8fafc;">
    <div class="row" style="margin-bottom: 0;">
        <label style="flex-direction: row; align-items: center; gap: 8px; font-weight: 600; cursor: pointer; margin: 0;">
            <input type="checkbox" id="all" style="width: 18px; height: 18px; flex-shrink: 0; accent-color: var(--primary);">
            <span>Pilih semua</span>
        </label>
        <button type="button" id="copy" class="alt">Salin yang dipilih</button>
    </div>
</div>
@endif

@forelse($list as $t)
<div class="card">
    <div class="row" style="margin-bottom: 8px; align-items: flex-start;">
        <label style="flex-direction: row; align-items: flex-start; gap: 8px; margin: 0; font-size: 1rem; font-weight: 700; cursor: pointer; flex: 1;">
            <input type="checkbox" class="pick" style="width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0; accent-color: var(--primary);">
            <span>{{ $t->nama ?: 'Tanpa nama' }}</span>
        </label>
        <a class="chip" href="{{ route('admin.edit', $t) }}">Edit</a>
    </div>

    <div class="muted" style="margin-bottom: 12px; font-size: 0.8rem;">
        {{ $t->date }} {{ $t->jam }} · {{ $t->treatment }}
    </div>

    <div class="row" style="background: var(--primary-light); padding: 12px 14px; border-radius: var(--radius-md); margin-bottom: 12px;">
        <div style="min-width: 0;">
            <b style="color: var(--primary); font-size: 0.98rem;">Rp {{ number_format($t->harga, 0, ',', '.') }}</b>
            @if($t->transport)
                <span class="muted" style="font-size: 0.78rem; margin-left: 4px;">+ transport {{ number_format($t->transport, 0, ',', '.') }}</span>
            @endif
        </div>
        <span class="tag {{ $t->cash_status === 'belum' || !$t->harga ? 'warn' : 'success' }}">
            @if(!$t->harga) Harga belum terisi · @endif
            {{ $t->payment === 'TF' ? 'TF' : 'Cash · '.['belum'=>'belum disetor','transfer'=>'sudah ditransfer','langsung'=>'bayar langsung'][$t->cash_status ?? 'belum'] }}
        </span>
    </div>

    <details style="border: 1px solid var(--border); border-radius: var(--radius-sm); overflow: hidden;">
        <summary style="padding: 10px 14px; font-size: 0.82rem; background: #f8fafc; color: var(--primary);">
            Lihat format
        </summary>
        <div class="details-content" style="padding: 12px; background: #ffffff;">
            <pre class="isi pre-box">{{ $t->text }}</pre>
        </div>
    </details>
</div>
@empty
<div class="card muted" style="text-align: center; padding: 32px 16px;">
    Belum ada format di bulan ini.
</div>
@endforelse

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pasteEl = document.getElementById('wa-paste');
    const parseBtn = document.getElementById('btn-parse');
    const syncBtn = document.getElementById('btn-sync-text');
    const textEl = document.getElementById('f-text');

    const fields = {
        nama: document.getElementById('f-nama'),
        ig: document.getElementById('f-ig'),
        gender: document.getElementById('f-gender'),
        usia: document.getElementById('f-usia'),
        tgljam: document.getElementById('f-tgljam'),
        alamat: document.getElementById('f-alamat'),
        qty: document.getElementById('f-qty'),
        treatment: document.getElementById('f-treatment'),
        harga: document.getElementById('f-harga'),
        transport: document.getElementById('f-transport'),
        keluhan: document.getElementById('f-keluhan'),
        tekanan: document.getElementById('f-tekanan'),
        pref: document.getElementById('f-pref'),
        req: document.getElementById('f-req'),
    };

    function parseMoneyNum(val) {
        const m = String(val || '').match(/\d[\d.,]*/);
        if (!m) return '';
        let n = parseInt(m[0].replace(/,(\d{1,2})?$/, '').replace(/[.,]/g, ''), 10) || 0;
        if (n > 0 && n < 1000) n *= 1000;
        return n ? String(Math.round(n / 1000) * 1000) : '';
    }

    function fmtRp(n) {
        return 'Rp ' + Math.round(n || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function rebuildFormatText() {
        if (!textEl) return;
        const qty = Math.max(1, parseInt(fields.qty?.value || '1', 10) || 1);
        const unit = parseMoneyNum(fields.harga?.value) ? Number(parseMoneyNum(fields.harga?.value)) : 0;
        const tr = parseMoneyNum(fields.transport?.value) ? Number(parseMoneyNum(fields.transport?.value)) : 0;
        const total = unit * qty + tr;

        textEl.value = [
            'Boleh di bantu isi reservasi @hopehomespa akan segera siapkan terapis',
            '',
            `Nama Lengkap: ${fields.nama?.value.trim() || ''}`,
            `Nama/Intagram: ${fields.ig?.value.trim() || ''}`,
            `Wanita/Pria): ${fields.gender?.value || 'wanita'}`,
            `Usia: ${fields.usia?.value.trim() || ''}`,
            `Tgl & jam treatment: ${fields.tgljam?.value.trim() || ''}`,
            `Alamat  : ${fields.alamat?.value.trim() || ''}`,
            `Jumlah Orang: ${qty}`,
            `Jenis Treatment Pilihan: ${fields.treatment?.value.trim() || ''}`,
            `Keluhan: ${fields.keluhan?.value.trim() || ''}`,
            `Preverensi tekanan : ${fields.tekanan?.value.trim() || ''} (soft,medium,strong)`,
            `Preferensi &jumlah Terapis (Wanita/Pria): ${fields.pref?.value.trim() || ''}`,
            `Request Nama Terapis: ${fields.req?.value.trim() || ''}`,
            `Fee transport: ${tr ? fmtRp(tr) : ''}`,
            `Total harga: ${total ? fmtRp(total) : ''}`,
        ].join('\n');
    }

    function parseWaFormat(raw) {
        const map = [
            ['nama', /^nama\s*lengkap\b/i],
            ['ig', /^nama\s*[\/&]\s*\w+|^(?:instagram|intagram|ig)\b/i],
            ['gender', /^\(?\s*wanita\s*\/\s*pria\s*\)?|^(?:gender|jenis\s*kelamin)\b/i],
            ['usia', /^(?:usia|umur)\b/i],
            ['tgljam', /^(?:tgl|tanggal)\b/i],
            ['alamat', /^(?:alamat|lokasi|domisili)\b/i],
            ['qty', /^jumlah\s*(?:orang|pax)\b/i],
            ['treatment', /^(?:jenis\s*)?treatment\b/i],
            ['keluhan', /^keluhan\b/i],
            ['tekanan', /^pre\w*\s*tekanan\b|^tekanan\b/i],
            ['pref', /^pre\w*\s*&?\s*jumlah\s*terapis/i],
            ['req', /^request\b/i],
            ['transport', /^(?:fee\s*)?trans\w*|^ongkos\b/i],
            ['total', /^total\b/i],
        ];
        const out = {};
        const seen = new Set();
        for (const rawLine of String(raw || '').replace(/[*_~]/g, '').split(/\r?\n/)) {
            const line = rawLine.replace(/^\s*(?:[-•▪●>]|\d+\s*[.)])\s*/, '').trim();
            if (!line) continue;
            const found = map.find(([k, re]) => !seen.has(k) && re.test(line));
            if (!found) continue;
            const [k, re] = found;
            seen.add(k);
            const m = line.match(re);
            const after = m ? m[0].length : 0;
            const colon = line.search(/[:：]/);
            let val = colon >= 0 && colon >= Math.max(0, after - 2) ? line.slice(colon + 1) : line.slice(after);
            if (k === 'gender') val = val.replace(/^\s*\)?\s*[:：]?/, '');
            out[k] = val.trim();
        }
        if (out.tekanan) out.tekanan = out.tekanan.replace(/\(\s*soft\s*,\s*medium\s*,\s*strong\s*\)/i, '').trim();
        return out;
    }

    function applyAutoFill() {
        const src = pasteEl?.value.trim() ? pasteEl.value : (textEl?.value || '');
        const p = parseWaFormat(src);
        if (p.nama && fields.nama) fields.nama.value = p.nama;
        if (p.ig && fields.ig) fields.ig.value = p.ig;
        if (p.gender && fields.gender) {
            const gVal = /pria|laki/i.test(p.gender) ? 'pria' : 'wanita';
            fields.gender.value = gVal;
            fields.gender.dispatchEvent(new Event('change'));
        }
        if (p.usia && fields.usia) fields.usia.value = p.usia.replace(/[^0-9]/g, '') || p.usia;
        if (p.tgljam && fields.tgljam) fields.tgljam.value = p.tgljam;
        if (p.alamat && fields.alamat) fields.alamat.value = p.alamat;
        if (p.qty && fields.qty) fields.qty.value = String(Math.max(1, parseInt(p.qty, 10) || 1));
        if (p.treatment && fields.treatment) fields.treatment.value = p.treatment;
        if (p.keluhan && fields.keluhan) fields.keluhan.value = p.keluhan;
        if (p.tekanan && fields.tekanan) fields.tekanan.value = p.tekanan;
        if (p.pref && fields.pref) fields.pref.value = p.pref;
        if (p.req && fields.req) fields.req.value = p.req;

        const trNum = p.transport ? parseMoneyNum(p.transport) : '';
        if (trNum && fields.transport) fields.transport.value = trNum;

        const qtyNum = Math.max(1, parseInt(fields.qty?.value || '1', 10) || 1);
        const totalNum = p.total ? Number(parseMoneyNum(p.total) || 0) : 0;
        const trVal = trNum ? Number(trNum) : 0;
        if (totalNum > trVal && fields.harga) {
            fields.harga.value = String(Math.round((totalNum - trVal) / qtyNum));
        }

        rebuildFormatText();
    }

    if (parseBtn) parseBtn.addEventListener('click', applyAutoFill);
    if (syncBtn) syncBtn.addEventListener('click', rebuildFormatText);
    if (pasteEl) {
        pasteEl.addEventListener('paste', function () {
            setTimeout(applyAutoFill, 30);
        });
    }

    // === LOGIKA PANEL PDF & REKAP GAJI ===
    const schemeEl = document.getElementById('pdf-scheme');
    const wrapCustom = document.getElementById('wrap-custom-cut');
    const customCutEl = document.getElementById('pdf-custom-cut');
    const mealRateEl = document.getElementById('pdf-meal-rate');
    const saveMealBtn = document.getElementById('btn-save-meal');
    const openPdfBtn = document.getElementById('btn-open-pdf');

    // Load default uang makan dari localStorage
    const savedMeal = localStorage.getItem('hopehomespa_default_meal');
    if (savedMeal && mealRateEl) {
        mealRateEl.value = savedMeal;
    }

    if (saveMealBtn && mealRateEl) {
        saveMealBtn.addEventListener('click', function () {
            localStorage.setItem('hopehomespa_default_meal', mealRateEl.value || '0');
            const ori = saveMealBtn.textContent;
            saveMealBtn.textContent = '✓ Tersimpan';
            setTimeout(() => saveMealBtn.textContent = ori, 1500);
        });
    }

    if (schemeEl && wrapCustom) {
        schemeEl.addEventListener('change', function () {
            wrapCustom.style.display = schemeEl.value === '40_custom' ? 'flex' : 'none';
        });
    }

    // Toggle Zonk <-> Libur per tanggal
    document.querySelectorAll('.day-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            const isLibur = pill.classList.toggle('is-libur');
            pill.dataset.status = isLibur ? 'libur' : 'zonk';
            pill.querySelector('.pill-state').textContent = isLibur ? 'Libur' : 'Zonk';
        });
    });

    if (openPdfBtn) {
        openPdfBtn.addEventListener('click', function () {
            const liburDates = [];
            document.querySelectorAll('.day-pill[data-status="libur"]').forEach(p => {
                liburDates.push(p.dataset.date);
            });

            const params = new URLSearchParams({
                bulan: '{{ $bulan }}',
                scheme: schemeEl ? schemeEl.value : '30',
                custom_cut: customCutEl ? customCutEl.value : '0',
                meal_rate: mealRateEl ? mealRateEl.value : '19000',
                libur: liburDates.join(',')
            });

            window.open(`{{ route('admin.folder.pdf', $user) }}?` + params.toString(), '_blank');
        });
    }

    // === CHECKBOX COPY ===
    const checkAll = document.getElementById('all');
    const checkboxes = document.querySelectorAll('.pick');
    const copyBtn = document.getElementById('copy');

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = checkAll.checked);
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const texts = [];
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    const card = cb.closest('.card');
                    const pre = card ? card.querySelector('.isi') : null;
                    if (pre) texts.push(pre.textContent.trim());
                }
            });
            if (texts.length === 0) {
                alert('Pilih minimal satu format.');
                return;
            }
            navigator.clipboard.writeText(texts.join('\n\n')).then(() => {
                alert('Format berhasil disalin.');
            });
        });
    }
});
</script>
@endsection