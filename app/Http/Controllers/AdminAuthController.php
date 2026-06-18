<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Login gagal. Email atau password salah.'])->withInput();
        }

        $user = Auth::user();
        if (!$user || ($user->role ?? 'user') !== 'admin') {
            Auth::logout();
            return back()->withErrors(['email' => 'Login gagal. Anda tidak memiliki akses admin.'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('admin.login')->with('success', 'Login admin berhasil.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}

