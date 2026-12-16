<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function attendance(Request $r)
    {
        $bulan = $this->month($r);
        $rows = Attendance::with('user')->where('date', 'like', "$bulan-%")->orderByDesc('date')->orderBy('time')->get();

        return view('admin.attendance', ['bulan' => $bulan, 'rows' => $rows, 'per' => $rows->groupBy('user_id')]);
    }

    private function month(Request $r): string
    {
        $m = (string) $r->query('bulan');

        return preg_match('/^\d{4}-\d{2}$/', $m) ? $m : now()->format('Y-m');
    }
}
