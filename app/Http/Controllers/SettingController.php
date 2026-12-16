<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function settings()
    {
        return view('admin.settings', ['office' => DB::table('settings')->pluck('value', 'key')]);
    }

    public function saveOffice(Request $r)
    {
        $d = $r->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);
        foreach ($d as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('ok', 'Titik kantor disimpan.');
    }

    public function password(Request $r)
    {
        $d = $r->validate(['password' => 'required|string|min:6'], ['password.min' => 'Password minimal 6 karakter.']);
        $r->user()->update($d);

        return back()->with('ok', 'Password admin diganti.');
    }
}
