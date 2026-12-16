<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('register');
    }

    // Memproses pendaftaran akun baru
    public function register(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6|confirmed',
            'kode_admin' => 'nullable|string',
        ]);

        // Tentukan role berdasarkan kode rahasia
        $role = 'user';
        $kodeRahasia = 'ADMINCIT2026'; // Bebas kamu ganti sesuai keinginan

        if ($request->filled('kode_admin')) {
            if ($request->kode_admin === $kodeRahasia) {
                $role = 'admin';
            } else {
                return back()->withErrors([
                    'kode_admin' => 'Kode rahasia admin salah! Kosongkan jika mendaftar sebagai siswa.',
                ])->withInput();
            }
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Pendaftaran berhasil! Selamat datang di SMK CIT.');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}