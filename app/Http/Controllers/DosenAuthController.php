<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenAuthController extends Controller
{
    public function showLogin()
    {
        return view('dosen.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 'role' => 'dosen' membuat akun non-dosen otomatis ditolak.
        if (Auth::attempt($credentials + ['role' => 'dosen'])) {
            $request->session()->regenerate();
            return redirect()->route('dosen.documents.index');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dosen.login');
    }
}