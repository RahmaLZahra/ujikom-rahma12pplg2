<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan formulir login
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Menangani proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('petugas')->attempt($credentials)) {
            $request->session()->regenerate();
            
            // Simpan user_id ke session
            $request->session()->put('petugas_id', Auth::guard('petugas')->id());
            
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak valid.',
        ])->withInput($request->only('email'));
    }

    // Menangani proses logout
    public function logout(Request $request)
    {
        Auth::guard('petugas')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Menampilkan formulir registrasi

    public function showRegistrationForm()
{
    return view('admin.register');
}

    public function register(Request $request)
    {
        // Lakukan validasi data
        $validated = $request->validate([
            'email' => 'required|string|email|max:255|unique:petugas,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Jika validasi berhasil, buat petugas baru
        Petugas::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Arahkan kembali ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
