<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Verifikasi Email - SIPMAS</title>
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
            max-width: 500px;
            width: 100%;
            padding: 40px 30px;
            text-align: center;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        .icon-box i {
            font-size: 36px;
            color: white;
        }
        h1 {
            font-size: 26px;
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .email-display {
            background: #f0f9f9;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #0ea5a4;
            font-weight: 500;
            font-size: 15px;
        }
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #bbf7d0;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 25px 0;
        }
        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s;
        }
        .otp-input:focus {
            border-color: #0ea5a4;
            box-shadow: 0 0 0 3px rgba(14,165,164,0.1);
        }
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 12px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0ea5a4 0%, #0c8483 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14,165,164,0.3);
        }
        .btn-secondary {
            background: #f3f4f6;
            color: #666;
        }
        .btn-secondary:hover {
            background: #e5e7eb;
        }
        .timer {
            color: #e74c3c;
            font-weight: 600;
            font-size: 14px;
            margin: 15px 0;
        }
        .resend-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
            color: #666;
        }
        .resend-link {
            color: #0ea5a4;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        .resend-link:hover {
            text-decoration: underline;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            color: #0ea5a4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon-box">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        
        <h1>Verifikasi Email Anda</h1>
        <p class="subtitle">
            Kami telah mengirim kode verifikasi 6 digit ke email Anda. 
            Silakan masukkan kode tersebut di bawah ini.
        </p>
        
        @if(session('register_data') || session('verification_email'))
        <div class="email-display">
            <i class="fas fa-envelope"></i> {{ session('register_data')['email'] ?? session('verification_email') }}
        </div>
        @endif
        
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        
        @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif
        
        @if(config('mail.default') === 'log')
        <div class="alert" style="background:#e0f2fe;color:#075985;border:1px solid #7dd3fc;margin-bottom:20px">
            <i class="fas fa-info-circle"></i> 
            <strong>Mode Development:</strong> Email tidak terkirim ke inbox. 
            Cek kode OTP di file <code>storage/logs/laravel.log</code> 
            atau cari di log console.
        </div>
        @endif
        
        <form method="POST" action="{{ route('register.verify') }}" id="otpForm" onsubmit="console.log('Form submitting to:', '{{ route('register.verify') }}')">
            @csrf
            
            <div class="otp-inputs" id="otpInputs">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
            </div>
            
            <input type="hidden" name="otp" id="otpValue">
            
            <div class="timer" id="timer">
                ⏱️ Kode berlaku: <span id="countdown">8:00</span>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check"></i> Verifikasi
            </button>
        </form>
        
        <div class="resend-section">
            <p>Tidak menerima kode?</p>
            <form method="POST" action="{{ route('register.resend-otp') }}" style="display:inline">
                @csrf
                <button type="submit" class="resend-link" style="background:none;border:none;padding:0">
                    <i class="fas fa-redo"></i> Kirim Ulang Kode
                </button>
            </form>
        </div>
        
        <a href="{{ route('register') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Registrasi
        </a>
    </div>
    
    <script>
        // OTP Input Handler
        const inputs = document.querySelectorAll('.otp-input');
        const otpForm = document.getElementById('otpForm');
        const otpValue = document.getElementById('otpValue');
        
        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                // Only allow numbers
                if (!/^\d$/.test(value)) {
                    e.target.value = '';
                    return;
                }
                
                // Move to next input
                if (value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                
                // Update hidden input
                updateOtpValue();
                
                // Auto submit when all filled
                if (index === inputs.length - 1 && value) {
                    updateOtpValue();
                    setTimeout(() => otpForm.submit(), 300);
                }
            });
            
            input.addEventListener('keydown', (e) => {
                // Move to previous input on backspace
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });
            
            // Paste handler
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').trim();
                
                if (/^\d{6}$/.test(pastedData)) {
                    pastedData.split('').forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                        }
                    });
                    updateOtpValue();
                    inputs[5].focus();
                }
            });
        });
        
        function updateOtpValue() {
            const otp = Array.from(inputs).map(input => input.value).join('');
            otpValue.value = otp;
        }
        
        // Focus first input on load
        inputs[0].focus();
        
        // Countdown Timer (8 minutes)
        let timeLeft = 8 * 60; // 8 minutes in seconds
        const countdownElement = document.getElementById('countdown');
        
        function updateCountdown() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            countdownElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                countdownElement.textContent = 'Kadaluarsa';
                countdownElement.parentElement.style.color = '#dc2626';
            } else {
                timeLeft--;
                setTimeout(updateCountdown, 1000);
            }
        }
        
        updateCountdown();
    </script>
</body>
</html>
