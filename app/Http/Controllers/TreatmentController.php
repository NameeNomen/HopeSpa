<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index(Request $r)
    {
        $tanggal = $r->query('tanggal', now()->toDateString());

        return view('terapis.treatments', [
            'tanggal' => $tanggal,
            'list' => $r->user()->treatments()->where('date', $tanggal)->orderBy('id')->get(),
        ]);
    }
}
