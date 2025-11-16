<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Email Verifikasi Terkirim - SIPMAS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 550px;
            width: 100%;
            padding: 50px 40px;
            text-align: center;
        }
        .icon-wrapper {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            position: relative;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .icon-wrapper i {
            font-size: 50px;
            color: #059669;
        }
        .checkmark {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 35px;
            height: 35px;
            background: #059669;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .checkmark i {
            font-size: 18px;
            color: white;
        }
        h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        .email-box {
            background: #f0f9f9;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 25px 0;
            border-left: 4px solid #0ea5a4;
        }
        .email-box strong {
            color: #0ea5a4;
            font-size: 16px;
        }
        .steps {
            text-align: left;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
        }
        .steps h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
            gap: 12px;
        }
        .step-number {
            min-width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .step-text {
            flex: 1;
            font-size: 14px;
            color: #555;
            line-height: 1.5;
            padding-top: 3px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
        }
        .warning p {
            font-size: 13px;
            color: #856404;
            margin: 0;
        }
        .warning strong {
            color: #b8860b;
        }
        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14,165,164,0.3);
        }
        .help-text {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
            color: #666;
        }
        .help-text a {
            color: #0ea5a4;
            text-decoration: none;
            font-weight: 600;
        }
        .help-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon-wrapper">
            <i class="fas fa-envelope-open-text"></i>
            <div class="checkmark">
                <i class="fas fa-check"></i>
            </div>
        </div>
        
        <h1>📧 Email Verifikasi Terkirim!</h1>
        <p class="subtitle">
            Terima kasih telah mendaftar. Kami telah mengirimkan email verifikasi untuk mengaktifkan akun Anda.
        </p>
        
        @if(session('register_data'))
        <div class="email-box">
            <i class="fas fa-envelope"></i> Email dikirim ke: 
            <strong>{{ session('register_data')['email'] }}</strong>
        </div>
        @endif
        
        <div class="steps">
            <h3><i class="fas fa-list-check"></i> Langkah Selanjutnya:</h3>
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-text">
                    <strong>Buka email Anda</strong> (cek folder Inbox atau Spam/Junk)
                </div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-text">
                    <strong>Cari email dari "SIPMAS"</strong> dengan subjek "Verifikasi Email Registrasi"
                </div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-text">
                    <strong>Klik tombol "Verifikasi Email Saya"</strong> atau copy link verifikasi ke browser
                </div>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-text">
                    <strong>Akun Anda akan aktif</strong> dan siap digunakan untuk login
                </div>
            </div>
        </div>
        
        <div class="warning">
            <p><strong>⚠️ Penting:</strong></p>
            <p>• Link verifikasi berlaku selama <strong>8 menit</strong></p>
            <p>• Jika tidak menemukan email, cek folder Spam/Junk</p>
            <p>• Jika email tidak kunjung datang, silakan daftar ulang</p>
        </div>
        
        <a href="{{ route('login') }}" class="btn">
            <i class="fas fa-arrow-right"></i> Lanjut ke Login
        </a>
        
        <div class="help-text">
            <p>Tidak menerima email?</p>
            <a href="{{ route('register') }}">Daftar Ulang</a> atau 
            <a href="{{ route('landing') }}">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
