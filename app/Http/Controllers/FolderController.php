<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Format;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function folders()
    {
        return view('admin.folders', ['list' => User::where('role', 'terapis')->orderBy('name')->withCount('treatments')->get()]);
    }

    public function folder(Request $r, User $user)
    {
        $bulan = $this->month($r);

        return view('admin.folder', [
            'user' => $user,
            'bulan' => $bulan,
            'template' => Format::TEMPLATE,
            'list' => $user->treatments()->where('date', 'like', "$bulan-%")->orderByDesc('date')->orderByDesc('id')->get(),
        ]);
    }

    public function pdf(Request $r, User $user)
    {
        $bulan = $this->month($r);
        $treatments = $user->treatments()
            ->where('date', 'like', "$bulan-%")
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $scheme = $r->query('scheme', '30'); // '30' atau '40_custom'
        $customCut = max(0, min(100, (float) $r->query('custom_cut', 0)));
        $mealRate = max(0, (int) $r->query('meal_rate', 19000));
        $liburDates = array_filter(explode(',', (string) $r->query('libur', '')));

        // Hitung rincian per treatment
        $totalHarga = 0;
        $totalShare = 0;
        $totalTransportGross = 0;
        $totalTransportCut = 0;
        $totalTransportNet = 0;
        $activeDates = [];

        foreach ($treatments as $t) {
            $harga = (int) ($t->harga ?? 0);
            $tr = (int) ($t->transport ?? 0);

            if ($scheme === '40_custom') {
                $base40 = $harga * 0.40;
                $share = $base40 - ($base40 * ($customCut / 100));
            } else {
                $share = $harga * 0.30;
            }

            $cut = $tr > 0 ? 5000 : 0;
            $trNet = max(0, $tr - $cut);

            $t->calc_share = round($share);
            $t->calc_tr_cut = $cut;
            $t->calc_tr_net = $trNet;

            $totalHarga += $harga;
            $totalShare += round($share);
            $totalTransportGross += $tr;
            $totalTransportCut += $cut;
            $totalTransportNet += $trNet;

            if ($t->date) {
                $activeDates[$t->date] = true;
            }
        }

        // Hitung hari kerja (hari ada treatment + hari zonk, dikurangi hari libur)
        [$year, $monthNum] = explode('-', $bulan);
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int) $monthNum, (int) $year);
        $today = now()->format('Y-m-d');

        $hariTreatment = count($activeDates);
        $hariZonk = 0;
        $hariLibur = 0;

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%s-%02d', $bulan, $d);
            if ($dateStr > $today) {
                continue; // Hari yang belum lewat tidak dihitung
            }
            if (isset($activeDates[$dateStr])) {
                continue; // Sudah dihitung sebagai hari treatment
            }
            if (in_array($dateStr, $liburDates, true)) {
                $hariLibur++;
            } else {
                $hariZonk++;
            }
        }

        $totalHariMakan = $hariTreatment + $hariZonk;
        $totalUangMakan = $totalHariMakan * $mealRate;
        $grandTotal = $totalShare + $totalTransportNet + $totalUangMakan;

        return view('admin.folder-pdf', compact(
            'user', 'bulan', 'treatments', 'scheme', 'customCut', 'mealRate',
            'totalHarga', 'totalShare', 'totalTransportGross', 'totalTransportCut',
            'totalTransportNet', 'hariTreatment', 'hariZonk', 'hariLibur',
            'totalHariMakan', 'totalUangMakan', 'grandTotal'
        ));
    }

    private function month(Request $r): string
    {
        $m = (string) $r->query('bulan');

        return preg_match('/^\d{4}-\d{2}$/', $m) ? $m : now()->format('Y-m');
    }
}