<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserOtp;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class RegisterController extends Controller
{
    // Tampilkan form register
    public function show()
    {
        return view('register');
    }

    // Proses registrasi (simpan temporary dan kirim OTP)
    public function store(Request $request)
    {
        Log::info('Registering user...');
        
        // Custom validation messages
        $messages = [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login jika Anda sudah memiliki akun.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_num' => 'Username hanya boleh berisi huruf dan angka.',
            'username.min' => 'Username minimal 3 karakter.',
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid. Gunakan format: 08xxxxxxxxxx',
            'phone.min' => 'Nomor telepon minimal 10 digit.',
            'phone.max' => 'Nomor telepon maksimal 15 digit.',
            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
        
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_num', 'min:3', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['required', 'string', 'min:10'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $messages);

        try {
            // Double check: Pastikan email benar-benar belum terdaftar
            $existingUser = User::where('email', $data['email'])->first();
            if ($existingUser) {
                Log::warning('Attempt to register with existing email: ' . $data['email']);
                return back()->withInput()->with('error', 'Email ini sudah terdaftar. Silakan gunakan email lain atau login jika Anda sudah memiliki akun.');
            }
            
            // Generate OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Simpan OTP ke database
            $otpRecord = UserOtp::create([
                'email' => $data['email'],
                'otp' => $otp,
                'type' => 'register',
                'expires_at' => Carbon::now()->addMinutes(8),
                'is_used' => false
            ]);
            
            // Simpan data registrasi ke session untuk digunakan setelah verifikasi
            session()->put('register_data', $data);
            
            // Kirim email OTP
            try {
                Mail::to($data['email'])->send(new OtpMail($otp, 'register', $data['name'], $data['email']));
                Log::info('OTP email sent to: ' . $data['email'] . ' - OTP: ' . $otp);
            } catch (\Exception $e) {
                Log::error('Failed to send OTP email: ' . $e->getMessage());
                // Lanjutkan proses meskipun email gagal (untuk development)
            }
            
            return redirect()->route('register.verify.show')->with('success', 'Kode verifikasi telah dikirim ke email Anda. Silakan cek inbox/spam dan masukkan kode 6 digit.');
            
        } catch (\Throwable $e) {
            Log::error('Error in registration: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat registrasi.');
        }
    }
    
    // Tampilkan halaman verifikasi OTP
    public function showVerify()
    {
        // Jika tidak ada data registrasi, redirect ke register (bukan login)
        if (!session()->has('register_data')) {
            return redirect()->route('register')->with('error', 'Sesi registrasi telah habis. Silakan daftar ulang.');
        }
        
        return view('register-verify');
    }
    
    // Tampilkan halaman verifikasi dari email link
    public function verifyEmail(Request $request)
    {
        $emailParam = $request->query('email');
        
        // Decode email jika di-encode
        $email = $emailParam ? base64_decode($emailParam) : null;
        
        // Jika ada email di query parameter, simpan ke session
        if ($email) {
            // Cek apakah ada OTP yang masih valid untuk email ini
            $hasValidOtp = UserOtp::where('email', $email)
                ->where('type', 'register')
                ->where('is_used', false)
                ->where('expires_at', '>', Carbon::now())
                ->exists();
            
            if (!$hasValidOtp) {
                return redirect()->route('register')->with('error', 'Kode verifikasi sudah kadaluarsa. Silakan daftar ulang.');
            }
            
            // Simpan email ke session
            session()->put('verification_email', $email);
        }
        
        // Jika tidak ada data registrasi DAN tidak ada email dari parameter
        if (!session()->has('register_data') && !session()->has('verification_email')) {
            return redirect()->route('register')->with('error', 'Silakan isi form registrasi terlebih dahulu.');
        }
        
        return view('register-verify');
    }
    
    // Proses verifikasi OTP dan simpan user
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6'
        ]);
        
        // Dapatkan email dari session register_data atau verification_email
        $email = null;
        $registerData = null;
        
        if (session()->has('register_data')) {
            $registerData = session('register_data');
            $email = $registerData['email'];
        } elseif (session()->has('verification_email')) {
            $email = session('verification_email');
        } else {
            return redirect()->route('register')->with('error', 'Sesi registrasi telah habis. Silakan daftar ulang.');
        }
        
        // Cari OTP yang valid
        $otpRecord = UserOtp::where('email', $email)
            ->where('otp', $request->otp)
            ->where('type', 'register')
            ->where('is_used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();
        
        if (!$otpRecord) {
            return back()->with('error', 'Kode OTP tidak valid atau sudah kadaluarsa.');
        }
        
        // Jika tidak ada registerData, berarti user verifikasi dari email link
        // Kita perlu redirect mereka untuk isi form registrasi ulang atau cek database
        if (!$registerData) {
            // Cek apakah user sudah terdaftar tapi belum terverifikasi
            $existingUser = User::where('email', $email)->first();
            
            if ($existingUser) {
                // User sudah ada, mark sebagai verified
                $existingUser->update(['email_verified_at' => Carbon::now()]);
                $otpRecord->update(['is_used' => true]);
                
                // Auto login user
                Auth::login($existingUser);
                
                session()->forget(['verification_email']);
                Log::info('✅ User ' . $existingUser->username . ' verified and auto-logged in.');
                
                // Redirect ke dashboard sesuai role
                return redirect()->route('dashboard.user')->with('success', '✅ Email berhasil diverifikasi! Selamat datang, ' . $existingUser->name . '!');
            } else {
                // User belum ada, minta mereka daftar ulang
                session()->forget(['verification_email']);
                return redirect()->route('register')->with('error', 'Sesi registrasi telah habis. Silakan isi form registrasi ulang.');
            }
        }
        
        try {
            // Cek lagi apakah email sudah terdaftar (safety check)
            $existingUser = User::where('email', $registerData['email'])->first();
            if ($existingUser) {
                Log::warning('Email already exists during verification: ' . $registerData['email']);
                
                // Hapus session dan OTP
                session()->forget(['register_data', 'email', 'verification_email']);
                $otpRecord->update(['is_used' => true]);
                
                return redirect()->route('login')->with('error', 'Email ini sudah terdaftar. Silakan login dengan akun Anda.');
            }
            
            // Buat user baru
            $user = User::create([
                'name' => $registerData['name'],
                'username' => $registerData['username'],
                'email' => $registerData['email'],
                'phone' => $registerData['phone'],
                'address' => $registerData['address'],
                'password' => Hash::make($registerData['password']),
                'email_verified_at' => Carbon::now() // Mark email as verified
            ]);

            // Assign role
            $role = Role::firstOrCreate(['name' => 'warga', 'guard_name' => 'web']);
            $user->assignRole($role);
            
            // Mark OTP as used
            $otpRecord->update(['is_used' => true]);
            
            Log::info('✅ User ' . $user->username . ' registered and verified successfully. Auto-login...');
            
            // Hapus session data registrasi
            session()->forget(['register_data', 'email', 'verification_email']);
            
            // Auto login user yang baru dibuat
            Auth::login($user);
            
            // Redirect ke dashboard dengan pesan selamat datang
            return redirect()->route('dashboard.user')->with('success', '✅ Registrasi berhasil! Selamat datang, ' . $user->name . '!');
            
        } catch (\Throwable $e) {
            Log::error('❌ Error creating user after OTP verification: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
        }
    }
    
    // Kirim ulang OTP
    public function resendOtp()
    {
        // Dapatkan email dan data dari session
        $email = null;
        $name = 'Pengguna';
        
        if (session()->has('register_data')) {
            $registerData = session('register_data');
            $email = $registerData['email'];
            $name = $registerData['name'];
        } elseif (session()->has('verification_email')) {
            $email = session('verification_email');
            // Coba ambil nama dari user yang sudah ada
            $user = User::where('email', $email)->first();
            if ($user) {
                $name = $user->name;
            }
        } else {
            return redirect()->route('register')->with('error', 'Silakan isi form registrasi terlebih dahulu.');
        }
        
        // Generate OTP baru
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Simpan OTP baru
        UserOtp::create([
            'email' => $email,
            'otp' => $otp,
            'type' => 'register',
            'expires_at' => Carbon::now()->addMinutes(8),
            'is_used' => false
        ]);
        
        // Kirim email
        try {
            Mail::to($email)->send(new OtpMail($otp, 'register', $name, $email));
            Log::info('OTP resent to: ' . $email . ' - OTP: ' . $otp);
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            Log::error('Failed to resend OTP: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim ulang kode OTP.');
        }
    }
}
