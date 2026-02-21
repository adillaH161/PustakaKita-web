<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle login request (USER)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Try login dengan credentials
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            \Log::info('✅ LOGIN SUKSES', ['email' => $user->email, 'role' => $user->role]);
            
            // Jika admin, redirect ke admin dashboard
            if (trim($user->role) === 'admin') {
                \Log::info('🔴 Admin terdeteksi - redirect ke admin dashboard');
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin!');
            }
            
            // User biasa ke user dashboard
            return redirect('/index');
        }

        \Log::info('❌ LOGIN GAGAL', ['email' => $request->email]);
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    /**
     * Handle petugas login request
     */
    public function loginPetugas(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        \Log::info('🔐 PETUGAS LOGIN ATTEMPT', ['email' => $request->email]);

        // Logout any existing user first
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Try login dengan credentials
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            \Log::info('✅ PETUGAS LOGIN SUKSES', ['email' => $user->email, 'role' => $user->role, 'id' => $user->id]);
            
            // Check apakah petugas
            if (trim($user->role) === 'petugas') {
                \Log::info('✅ ROLE ADALAH PETUGAS - REDIRECT /petugas');
                return redirect()->route('petugas.dashboard')->with('success', 'Selamat datang Petugas!');
            }
            
            // Jika bukan petugas, logout dan return error
            Auth::logout();
            \Log::info('❌ LOGIN ATTEMPT TAPI ROLE BUKAN PETUGAS', ['email' => $user->email, 'role' => $user->role]);
            return back()->withErrors(['email' => 'Hanya petugas yang bisa login di halaman ini']);
        }

        \Log::info('❌ PETUGAS LOGIN GAGAL', ['email' => $request->email]);
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    /**
     * Handle admin login request
     */
    public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        \Log::info('🔐 ADMIN LOGIN ATTEMPT', ['email' => $request->email]);

        // Try login dengan credentials
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            \Log::info('✅ ADMIN LOGIN SUKSES', ['email' => $user->email, 'role' => $user->role, 'id' => $user->id]);
            
            // Check apakah admin
            if (trim($user->role) === 'admin') {
                \Log::info('🔴🔴🔴 ROLE ADALAH ADMIN - REDIRECT /admin');
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin!');
            }
            
            // Jika bukan admin, logout dan return error
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            \Log::info('❌ LOGIN ATTEMPT TAPI ROLE BUKAN ADMIN', ['email' => $user->email, 'role' => $user->role]);
            return back()->withErrors(['email' => 'Hanya admin yang bisa login di halaman ini']);
        }

        \Log::info('❌ ADMIN LOGIN GAGAL', ['email' => $request->email]);
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    /**
     * Handle register request
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Password tidak cocok'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('index')->with('success', 'Pendaftaran berhasil! Selamat datang di PustakaKita!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah logout');
    }
}
