<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Tampilkan form login
    public function show()
    {
        return view('login');
    }

    // Proses autentikasi dan redirect berdasarkan role
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session untuk keamanan (prevent session fixation)
            $request->session()->regenerate();

            // cek role user yang login
            $user = auth()->user();

            // Log untuk debugging
            \Log::info("User login: ID={$user->id}, Email={$user->email}, Username={$user->username}");

            // Jika user model belum punya HasRoles trait, method ini akan error.
            // Pastikan App\Models\User menggunakan Spatie HasRoles.
            if (method_exists($user, 'hasRole')) {
                if ($user->hasRole('admin')) {
                    return redirect()->intended(route('dashboard.admin'));
                } elseif ($user->hasRole('petugas')) {
                    return redirect()->intended(route('dashboard.petugas'));
                }
            }
            
            // default: user biasa ke dashboard user
            return redirect()->intended(route('dashboard.user'));
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        // ambil id user saat ini (sebelum logout)
        $userId = auth()->id();
        $userEmail = auth()->user()->email ?? 'unknown';

        // Log untuk debugging
        \Log::info("User logout: ID={$userId}, Email={$userEmail}");

        Auth::logout();
        
        // Invalidate session (hapus semua data session)
        $request->session()->invalidate();
        
        // Regenerate CSRF token untuk keamanan
        $request->session()->regenerateToken();

        // Hapus semua session data terkait user
        $request->session()->flush();

        // hapus session preview user jika ada
        try {
            if ($userId) {
                $sessionKey = "uploaded_files_user_{$userId}";
                session()->forget($sessionKey);
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed to forget uploaded_files_user session on logout: '.$e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
