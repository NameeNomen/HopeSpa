<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsenController extends Controller
{
    private const RADIUS = 50;          // meter
    private const BATAS_JAM = '10:00';  // WIB

    public function home(Request $r)
    {
        if ($r->user()->role === 'admin') {
            return redirect()->route('admin.folders');
        }

        return view('terapis.home', [
            'absen' => $r->user()->attendances()->where('date', now()->toDateString())->first(),
            'tutup' => now()->format('H:i') > self::BATAS_JAM,
            'jumlah' => $r->user()->treatments()->where('date', now()->toDateString())->count(),
        ]);
    }

    public function absen(Request $r)
    {
        $d = $r->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric|min:0',
        ]);
        $now = now(); // jam dari server, bukan dari HP
        $office = DB::table('settings')->pluck('value', 'key');

        if ($now->format('H:i') > self::BATAS_JAM) {
            return back()->withErrors('Sudah lewat jam '.self::BATAS_JAM.', absen masuk ditutup.');
        }
        if (! isset($office['lat'], $office['lng'])) {
            return back()->withErrors('Titik kantor belum diatur admin.');
        }
        if ($d['accuracy'] > 100) {
            return back()->withErrors('Sinyal GPS kurang akurat. Nyalakan lokasi akurat, lalu coba lagi.');
        }
        $jarak = (int) round(Format::distance((float) $office['lat'], (float) $office['lng'], (float) $d['lat'], (float) $d['lng']));
        if ($jarak > self::RADIUS) {
            return back()->withErrors("Kamu {$jarak} m dari kantor. Maksimal ".self::RADIUS.' m.');
        }
        Attendance::firstOrCreate(
            ['user_id' => $r->user()->id, 'date' => $now->toDateString()],
            ['time' => $now->format('H:i:s'), 'lat' => $d['lat'], 'lng' => $d['lng'], 'distance' => $jarak],
        );

        return back()->with('ok', 'Absen masuk berhasil.');
    }
}
