<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        // JIKA USER SUDAH LOGIN TAPI ISENG AKSES /LOGIN, REDIRECT BALIK KE DASHBOARD
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // PROSES PENCOCOKAN DATA & REDIRECT INTENDED KE DASHBOARD UTAMA
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Selamat datang kembali!');
        }

        // JIKA SALAH, LEMPAR BALIK KE LOGIN DENGAN NOTIFIKASI ERROR
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // SETELAH KELUAR, REDIRECT KEMBALI KE GERBANG LOGIN
        return redirect('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}