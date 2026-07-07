<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login asli bawaan project kamu
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    // Memproses login dan mengecek kecocokan akun serta hak aksesnya
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Mengarahkan ke dashboard dengan membawa pesan sukses sesuai role
            $roleMessage = Auth::user()->role === 'admin' ? 'Selamat datang Admin!' : 'Selamat datang Staff!';
            return redirect()->intended('dashboard')->with('success', $roleMessage);
        }

        // Jika salah email atau password, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // Memproses keluar akun (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}