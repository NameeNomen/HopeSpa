<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\User;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function sales(Request $r)
    {
        $tahun = (int) $r->query('tahun', now()->year);
        $bulan = max(1, min(12, (int) $r->query('bulan', now()->month)));
        $users = User::withTrashed()->where('role', 'terapis')->orderBy('name')->get();
        $uid = (int) $r->query('terapis');

        $year = Treatment::where('date', 'like', "$tahun-%")->when($uid, fn ($q) => $q->where('user_id', $uid))->get();
        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[$m] = $year->filter(fn ($t) => (int) substr($t->date, 5, 2) === $m)->sum('harga');
        }
        $month = $year->filter(fn ($t) => (int) substr($t->date, 5, 2) === $bulan)->sortBy('date');

        return view('admin.sales', [
            'tahun' => $tahun, 'bulan' => $bulan, 'uid' => $uid, 'users' => $users,
            'chart' => $chart, 'per' => $month->groupBy('user_id'),
        ]);
    }
}
