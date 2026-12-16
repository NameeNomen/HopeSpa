<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\User;
use App\Support\Format;
use Illuminate\Http\Request;

class FormatController extends Controller
{
    public function store(Request $r, User $user)
    {
        $d = $r->validate(['text' => 'required|string|max:20000', 'payment' => 'required|in:TF,CASH']);
        $blocks = Format::split($d['text']);
        $saved = 0;
        foreach ($blocks as $block) {
            $data = Format::toData($block, config('packages'), now()->toDateString());
            if ($data['nama'] === '' && $data['treatment'] === '') {
                continue;
            }
            $user->treatments()->create($data + [
                'payment' => $d['payment'],
                'cash_status' => $d['payment'] === 'CASH' ? 'belum' : null,
            ]);
            $saved++;
        }
        if (! $saved) {
            return back()->withErrors('Format belum terbaca. Isi minimal Nama Lengkap atau Jenis Treatment.')->withInput();
        }

        return back()->with('ok', "$saved format disimpan. Cek harga dan tanggalnya di daftar.");
    }

    public function edit(Treatment $treatment)
    {
        return view('admin.edit', ['t' => $treatment]);
    }

    public function update(Request $r, Treatment $treatment)
    {
        $d = $r->validate([
            'text' => 'required|string|max:5000',
            'date' => 'required|date_format:Y-m-d',
            'harga' => 'required|integer|min:0',
            'transport' => 'required|integer|min:0',
            'payment' => 'required|in:TF,CASH',
            'cash_status' => 'nullable|in:belum,transfer,langsung',
        ]);
        $parsed = Format::parse($d['text']);
        $d['nama'] = $parsed['nama'];
        $d['treatment'] = $parsed['treatment'];
        $d['jam'] = Format::jam($parsed['tgl']);
        $d['cash_status'] = $d['payment'] === 'CASH' ? ($d['cash_status'] ?? 'belum') : null;
        $treatment->update($d);

        return redirect()->route('admin.folder', [$treatment->user_id, 'bulan' => substr($d['date'], 0, 7)])->with('ok', 'Perubahan disimpan.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();

        return redirect()->route('admin.folder', $treatment->user_id)->with('ok', 'Format dihapus.');
    }
}
