<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $type === 'register' ? 'Verifikasi Email' : 'Kode OTP Login' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 8px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 16px;
            color: #333;
            margin-bottom: 20px;
        }
        .otp-box {
            background: linear-gradient(135deg, #f8fafa 0%, #e8f5f5 100%);
            border: 2px dashed #0ea5a4;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .otp-code {
            font-size: 42px;
            font-weight: bold;
            color: #0ea5a4;
            letter-spacing: 8px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        .otp-validity {
            font-size: 13px;
            color: #e74c3c;
            margin-top: 10px;
            font-weight: 500;
        }
        .message {
            font-size: 15px;
            color: #555;
            line-height: 1.6;
            margin: 20px 0;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning p {
            margin: 0;
            font-size: 14px;
            color: #856404;
        }
        .footer {
            background-color: #f8fafa;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
            font-size: 13px;
            color: #666;
        }
        .footer strong {
            color: #0ea5a4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 {{ $type === 'register' ? 'Verifikasi Email' : 'Kode OTP Login' }}</h1>
            <p>Sistem Informasi Pengaduan Masyarakat</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $userName }}</strong>,
            </div>
            
            <div class="message">
                @if($type === 'register')
                <p>Terima kasih telah mendaftar! Untuk menyelesaikan proses registrasi Anda, silakan gunakan kode verifikasi di bawah ini:</p>
                @else
                <p>Kami menerima permintaan login ke akun Anda. Silakan gunakan kode OTP di bawah ini untuk melanjutkan:</p>
                @endif
            </div>
            
            <div class="otp-box">
                <div class="otp-label">Kode {{ $type === 'register' ? 'Verifikasi' : 'OTP' }}</div>
                <div class="otp-code">{{ $otp }}</div>
                <div class="otp-validity">⏱️ Berlaku selama <strong>8 menit</strong></div>
            </div>
            
            <div class="message">
                <p>Masukkan kode ini pada halaman {{ $type === 'register' ? 'verifikasi' : 'login' }} untuk melanjutkan.</p>
                <p style="margin-top:10px;font-weight:600">Jangan bagikan kode ini kepada siapapun!</p>
            </div>
            
            @if($type === 'register')
            <div style="text-align:center;margin:25px 0">
                <a href="{{ route('register.verify.email', ['email' => base64_encode($userEmail)]) }}" 
                   style="display:inline-block;background:linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);color:white;padding:14px 30px;text-decoration:none;border-radius:8px;font-weight:600;font-size:15px">
                    🔗 Buka Halaman Verifikasi
                </a>
                <p style="margin-top:12px;font-size:13px;color:#666">
                    Klik tombol di atas untuk membuka halaman verifikasi
                </p>
            </div>
            @endif
            
            <div class="warning">
                <p><strong>⚠️ Peringatan Keamanan:</strong></p>
                <p>• Jangan bagikan kode ini kepada siapapun</p>
                <p>• Kode hanya berlaku sekali pakai</p>
                <p>• Jika Anda tidak melakukan {{ $type === 'register' ? 'registrasi' : 'login' }} ini, abaikan email ini</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas.</p>
            <p><strong>SIPMAS - Sistem Informasi Pengaduan Masyarakat</strong></p>
            <p style="color:#999;font-size:12px">© {{ date('Y') }} - All Rights Reserved</p>
        </div>
    </div>
</body>
</html>
