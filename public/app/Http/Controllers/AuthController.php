<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $r->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // ambil data user beserta role dari view
        $rows = DB::select(
            "SELECT * FROM view_user_role WHERE username = ? LIMIT 1",
            [$r->username]
        );
        $u = $rows[0] ?? null;

        // validasi user dan password sesuai skema saat ini
        if (!$u || $r->password !== $u->password) {
            return back()->withErrors(['login' => 'Username atau password tidak valid.'])->withInput();
        }

        // perbarui session id dan simpan data user aktif
        $r->session()->regenerate();
        $r->session()->put('user', [
            'iduser'    => $u->iduser,
            'username'  => $u->username,
            'nama_role' => $u->nama_role,
            'idrole'    => $u->idrole,
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r)
    {
        // hapus session user dan amankan token session
        $r->session()->forget('user');
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
