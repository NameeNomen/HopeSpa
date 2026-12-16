<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan {{ $user->name }} - {{ $bulan }}</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #0f172a;
        background: #f1f5f9;
        padding: 20px;
        font-size: 13px;
        line-height: 1.45;
    }
    .sheet {
        max-width: 800px;
        margin: 0 auto;
        background: #ffffff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }
    .no-print {
        max-width: 800px;
        margin: 0 auto 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .btn {
        background: #1d4ed8;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #1d4ed8;
        padding-bottom: 14px;
        margin-bottom: 20px;
    }
    .header h1 { font-size: 20px; color: #1d4ed8; }
    .meta { text-align: right; font-size: 12px; color: #475569; }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 12px;
    }
    th {
        background: #eff6ff;
        color: #1e3a8a;
        text-align: left;
        padding: 9px 10px;
        border-bottom: 1.5px solid #bfdbfe;
        font-weight: 700;
    }
    td {
        padding: 8px 10px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: top;
    }
    .num { text-align: right; white-space: nowrap; }
    .summary-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 16px 20px;
        margin-left: auto;
        width: 100%;
        max-width: 400px;
    }
    .sum-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 7px;
        font-size: 12.5px;
    }
    .sum-row.total {
        border-top: 1.5px solid #94a3b8;
        padding-top: 10px;
        margin-top: 10px;
        margin-bottom: 0;
        font-size: 15px;
        font-weight: 800;
        color: #1d4ed8;
    }
    @media print {
        body { background: #fff; padding: 0; }
        .sheet { box-shadow: none; padding: 0; max-width: 100%; }
        .no-print { display: none; }
    }
</style>
</head>
<body>
    <div class="no-print">
        <span style="color: #475569; font-weight: 600;">Pratinjau Cetak Laporan PDF</span>
        <button class="btn" onclick="window.print()">🖨️ Simpan / Cetak PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>Hope Home Spa</h1>
                <div style="font-weight: 700; font-size: 15px; margin-top: 4px;">Laporan Treatment & Pendapatan Terapis</div>
                <div style="color: #475569; margin-top: 2px;">Terapis: <strong>{{ $user->name }}</strong></div>
            </div>
            <div class="meta">
                <div>Periode: <strong>{{ \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y') }}</strong></div>
                <div>Skema: <strong>{{ $scheme === '40_custom' ? "40% - Potongan {$customCut}%" : '30% Langsung' }}</strong></div>
                <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    <th>Tanggal</th>
                    <th>Klien & Treatment</th>
                    <th class="num">Harga</th>
                    <th class="num">Bagi Hasil</th>
                    <th class="num">Transport (-5rb)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($treatments as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="white-space: nowrap;">{{ $t->date }}<br><span style="color:#64748b;font-size:11px;">{{ $t->jam }}</span></td>
                    <td>
                        <strong>{{ $t->nama ?: 'Tanpa nama' }}</strong><br>
                        <span style="color:#475569;">{{ $t->treatment }}</span>
                    </td>
                    <td class="num">Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format($t->calc_share, 0, ',', '.') }}</td>
                    <td class="num">
                        Rp {{ number_format($t->calc_tr_net, 0, ',', '.') }}
                        @if($t->calc_tr_cut > 0)
                            <div style="font-size:10px; color:#dc2626;">(asal {{ number_format($t->transport, 0, ',', '.') }})</div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px; color:#64748b;">Tidak ada data treatment pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <div class="sum-row">
                <span>Total Omzet Treatment</span>
                <span>Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
            </div>
            <div class="sum-row">
                <span>Bagi Hasil ({{ $scheme === '40_custom' ? "40% - {$customCut}%" : '30%' }})</span>
                <strong>Rp {{ number_format($totalShare, 0, ',', '.') }}</strong>
            </div>
            <div class="sum-row">
                <span>Transport Bersih (Potong 5rb/jalan)</span>
                <strong>Rp {{ number_format($totalTransportNet, 0, ',', '.') }}</strong>
            </div>
            <div class="sum-row">
                <span>Uang Makan ({{ $totalHariMakan }} hari × Rp {{ number_format($mealRate, 0, ',', '.') }})</span>
                <strong>Rp {{ number_format($totalUangMakan, 0, ',', '.') }}</strong>
            </div>
            <div style="font-size: 11px; color: #64748b; margin-bottom: 6px; padding-left: 4px;">
                Rincian hari: {{ $hariTreatment }} treatment, {{ $hariZonk }} zonk (dihitung), {{ $hariLibur }} libur (tidak dihitung).
            </div>
            <div class="sum-row total">
                <span>Total Diterima Terapis</span>
                <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(() => window.print(), 300);
        });
    </script>
</body>
</html>