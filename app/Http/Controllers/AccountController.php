<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function accounts()
    {
        return view('admin.accounts', ['list' => User::where('role', 'terapis')->orderBy('name')->get()]);
    }

    public function saveAccount(Request $r, ?User $user = null)
    {
        abort_if($user && $user->role !== 'terapis', 403);
        $r->merge(['username' => strtolower(trim((string) $r->input('name')))]);
        $d = $r->validate([
            'name' => 'required|string|max:60',
            'username' => ['required', Rule::unique('users')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:4'],
        ], ['username.unique' => 'Nama itu sudah dipakai.', 'password.min' => 'Password minimal 4 karakter.']);

        if (empty($d['password'])) {
            unset($d['password']);
        }
        if ($user) {
            $user->update($d);
        } else {
            User::create($d + ['role' => 'terapis', 'email' => uniqid('t').'@hopespa.local']);
        }

        return back()->with('ok', 'Akun disimpan.');
    }

    public function deleteAccount(User $user)
    {
        abort_unless($user->role === 'terapis', 403);
        // rekap lama tetap tersimpan, nama bisa dipakai lagi
        $user->update(['username' => 'hapus'.$user->id.'-'.$user->username]);
        $user->delete();

        return back()->with('ok', 'Akun dihapus. Data rekapnya tetap tersimpan.');
    }
}
