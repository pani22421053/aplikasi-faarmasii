<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * 1. Menampilkan halaman login (View)
     */
    public function index()
    {
        return view('login');
    }

    /**
     * 2. Menangani proses login (Post)
     */
    public function authenticate(Request $request)
    {
        // Validasi input dari form
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Cek apakah username & password cocok di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // AMBIL ROLE USER UNTUK PENENTUAN HALAMAN
            $user = Auth::user();

            if ($user->role == 'pemilik') {
                return redirect()->intended('/pemilik/dashboard');
            } else {
                return redirect()->intended('/kasir/dashboard');
            }
        }

        // Jika GAGAL (username/password salah), balik ke login dengan pesan error
        return back()->with('loginError', 'Username atau Password salah ya Pani!');
    }

    /**
     * 3. Fungsi Logout (Sudah diperbaiki biar langsung ke halaman login)
     */
    /**
     * 3. Fungsi Logout (Pakai URL langsung biar anti-gagal!)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kita tembak langsung ke URL '/login'
       
        return redirect()->route('login');
    }
}