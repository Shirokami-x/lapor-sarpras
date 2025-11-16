<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\ResetPasswordMail;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan form lupa password
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim kode OTP ke email
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        // Get user
        $user = User::where('email', $request->email)->first();

        // Generate 6 digit OTP
        $otp = rand(100000, 999999);

        // Hapus token lama jika ada
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Simpan OTP baru (hash untuk keamanan)
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($otp),
            'created_at' => now(),
        ]);

        // Kirim email dengan OTP
        try {
            Mail::to($request->email)->send(new ResetPasswordMail(
                $otp,
                $user->name,
                $request->email
            ));

            return redirect()->route('password.verify')
                           ->with('email', $request->email)
                           ->with('success', 'Kode verifikasi telah dikirim ke email Anda!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan form verifikasi OTP
     */
    public function showVerifyForm(Request $request)
    {
        if (!session('email')) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Sesi telah berakhir, silakan ulangi']);
        }

        return view('auth.verify-reset-code', [
            'email' => session('email')
        ]);
    }

    /**
     * Verifikasi kode OTP
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ], [
            'code.required' => 'Kode verifikasi harus diisi',
            'code.digits' => 'Kode verifikasi harus 6 digit'
        ]);

        // Cek token (berlaku 10 menit)
        $resetRecord = DB::table('password_reset_tokens')
                         ->where('email', $request->email)
                         ->first();

        if (!$resetRecord) {
            return back()->withErrors(['code' => 'Kode verifikasi tidak ditemukan atau sudah kedaluwarsa']);
        }

        // Cek apakah sudah lebih dari 10 menit
        if (now()->diffInMinutes($resetRecord->created_at) > 10) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['code' => 'Kode verifikasi sudah kedaluwarsa. Silakan minta kode baru.']);
        }

        // Verifikasi OTP
        if (!Hash::check($request->code, $resetRecord->token)) {
            return back()->withErrors(['code' => 'Kode verifikasi tidak valid']);
        }

        // Jika valid, redirect ke halaman reset password
        return redirect()->route('password.reset')
                         ->with('email', $request->email)
                         ->with('verified', true);
    }

    /**
     * Tampilkan form reset password (setelah OTP terverifikasi)
     */
    public function showResetForm(Request $request)
    {
        if (!session('verified') || !session('email')) {
            return redirect()->route('password.request')
                           ->withErrors(['email' => 'Silakan verifikasi email terlebih dahulu']);
        }

        return view('auth.reset-password', [
            'email' => session('email')
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.exists' => 'Email tidak terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Update password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Clear session
        session()->forget(['email', 'verified']);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }

    /**
     * Kirim ulang OTP
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();
        $otp = rand(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now()
            ]
        );

        try {
            Mail::to($request->email)->send(new ResetPasswordMail(
                $otp,
                $user->name,
                $request->email
            ));

            return back()->with('success', 'Kode verifikasi baru telah dikirim!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }
}

