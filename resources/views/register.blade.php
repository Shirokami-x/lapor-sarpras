<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register - SIPMAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        /* Gaya kecil agar halaman register rapi dan konsisten */
        body { font-family: 'Poppins', sans-serif; background: #f7fafc; color: #111827; }
        .auth-wrapper { min-height: 100vh; display:flex; align-items:center; justify-content:center; padding:48px 16px; }
        .auth-card { width:100%; max-width:920px; display:grid; grid-template-columns:1fr 1fr; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(15,23,42,0.06); overflow:hidden; }
        .auth-left { padding:40px; background: linear-gradient(180deg,#0ea5a4 0%, #06b6d4 100%); color:#fff; display:flex; flex-direction:column; gap:16px; align-items:flex-start; justify-content:center; }
        .auth-left h2 { margin:0; font-size:28px; letter-spacing:-0.5px; }
        .auth-left p { margin:0; opacity:0.95; }
        .auth-right { padding:36px; }
        .form-group { margin-bottom:16px; }
        .form-control { width:100%; padding:10px 12px; border:1px solid #e6e6e6; border-radius:8px; font-size:14px; font-family: 'Poppins', sans-serif; }
        .form-control:focus { outline:none; border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(125,211,252,0.12); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .error-text { color:#dc2626; font-size:12px; margin-top:4px; display:block; }
        .btn { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:8px; border:0; cursor:pointer; }
        .btn-primary { background:var(--primary,#0ea5a4); color:#fff; }
        .small { font-size:13px; color:#6b7280; }
        .text-center { text-align:center; }
        .muted-link { color:var(--primary,#0ea5a4); text-decoration:none; font-weight:500 }
        .success { background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; padding:10px; border-radius:8px; margin-bottom:12px; }
        
        /* Hamburger Menu */
        .mobile-menu-btn { 
            display:none; 
            background:#0ea5a4; 
            border:none; 
            color:white; 
            padding:10px 14px; 
            border-radius:8px; 
            cursor:pointer; 
            font-size:20px;
        }
        
        /* Mobile Menu Overlay */
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 9998;
            backdrop-filter: blur(3px);
        }
        .modal-overlay.active {
            display: block;
        }
        .modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 12px;
            max-width: 800px;
            width: 90%;
            max-height: 85vh;
            z-index: 9999;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .modal.active {
            display: block;
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #0ea5a4 0%, #06b6d4 100%);
            color: white;
            border-radius: 12px 12px 0 0;
        }
        .modal-header h2 {
            margin: 0;
            font-size: 20px;
        }
        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .modal-close:hover {
            background: rgba(255,255,255,0.2);
        }
        .modal-body {
            padding: 24px;
            max-height: calc(85vh - 140px);
            overflow-y: auto;
        }
        .modal-body h3 {
            color: #0ea5a4;
            font-size: 16px;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .modal-body h3:first-child {
            margin-top: 0;
        }
        .modal-body p {
            margin-bottom: 10px;
            line-height: 1.6;
            color: #374151;
            font-size: 14px;
        }
        .modal-body ul {
            margin-left: 20px;
            margin-bottom: 15px;
        }
        .modal-body li {
            margin-bottom: 5px;
            color: #374151;
            font-size: 14px;
        }
        .modal-body strong {
            color: #111827;
        }
        .legal-note {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
            font-size: 13px;
            color: #065f46;
        }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e5e7eb;
            text-align: right;
        }
        
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .mobile-menu-overlay.active {
            display: block;
        }
        
        /* Mobile Menu Panel */
        .mobile-menu-panel {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            max-width: 85%;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: right 0.3s ease;
            overflow-y: auto;
        }
        
        .mobile-menu-panel.active {
            right: 0;
        }
        
        .mobile-menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .mobile-menu-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #6b7280;
            padding: 4px;
        }
        
        .mobile-menu-content {
            padding: 16px;
        }
        
        .mobile-menu-content ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mobile-menu-content ul li {
            margin-bottom: 4px;
        }
        
        .mobile-menu-content ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #374151;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s;
        }
        
        .mobile-menu-content ul li a:hover {
            background: #f3f4f6;
        }
        
        @media (max-width:800px) {
            .auth-card { grid-template-columns: 1fr; }
            .auth-left { padding:24px; text-align:center; align-items:center; }
            .auth-right { padding:20px; }
        }
        @media (max-width:768px) {
            header nav { display:none !important; }
            .mobile-menu-btn { display:block !important; }
        }
        @media (max-width:576px) {
            .auth-wrapper { padding:30px 12px; }
            .auth-card { box-shadow:0 4px 12px rgba(0,0,0,0.08); }
            .auth-left { padding:20px; }
            .auth-right { padding:16px; }
            h2 { font-size:1.4rem; }
            header { padding:10px 16px !important; }
        }
    </style>
</head>
<body>
    <header style="padding:14px 24px">
        <div class="container" style="max-width:1100px;margin:0 auto;display:flex;align-items:center;justify-content:space-between">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:var(--primary,#0ea5a4);color:#fff;padding:8px;border-radius:8px"><i class="fas fa-building"></i></div>
                <div style="font-weight:600">SIPMAS</div>
            </div>
            <nav>
                <a href="/" style="margin-right:12px;text-decoration:none;color:inherit">Beranda</a>
                <a href="/login" style="text-decoration:none;color:inherit">Login</a>
            </nav>
            <button class="mobile-menu-btn" id="mobileMenuToggle" type="button" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="auth-card" role="main" aria-labelledby="register-title">
            <div class="auth-left" aria-hidden="true">
                <h2 id="register-title">Bergabung dengan SIPMAS</h2>
                <p>Daftar untuk membuat laporan dan memantau status pengaduan Anda. Aman, cepat, dan mudah.</p>
                <div style="margin-top:8px; font-size:13px; opacity:0.95">
                    <div><i class="fas fa-check-circle"></i> Notifikasi status laporan</div>
                    <div><i class="fas fa-lock" style="margin-left:6px"></i> Data tersimpan aman</div>
                </div>
            </div>

            <div class="auth-right">
                <h3 style="margin:0 0 10px 0">Buat akun</h3>

                @if(session('success'))
                    <div class="success">{{ session('success') }}</div>
                @endif
                
                @if(session('error'))
                    <div class="error-text" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:15px;border:1px solid #fecaca">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" style="margin-top:12px">
                    @csrf

                    <div class="form-group">
                        <label class="small">Nama Lengkap <span style="color:red">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" 
                               class="form-control" 
                               placeholder="Nama lengkap Anda" required>
                        @error('name')
                            <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="small">Username <span style="color:red">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}" 
                               class="form-control" 
                               placeholder="Contoh: Shiroko" required>
                        @error('username')
                            <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="small">Email <span style="color:red">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="form-control" 
                               placeholder="alamat@contoh.com" required>
                        @error('email')
                            <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="small">Nomor Telepon <span style="color:red">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" 
                               class="form-control" 
                               placeholder="08xxxxxxxxxx" required>
                        @error('phone')
                            <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="small">Alamat Lengkap <span style="color:red">*</span></label>
                        <textarea name="address" class="form-control" 
                                  placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota" 
                                  rows="3" required>{{ old('address') }}</textarea>
                        @error('address')
                            <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="display:flex;gap:8px">
                        <div style="flex:1">
                            <label class="small">Password <span style="color:red">*</span></label>
                            <input id="pw" type="password" name="password" 
                                   class="form-control" 
                                   placeholder="Minimal 6 karakter" required>
                            @error('password')
                                <span class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>
                        <div style="flex:1">
                            <label class="small">Konfirmasi Password <span style="color:red">*</span></label>
                            <input id="pw2" type="password" name="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:10px;margin-top:8px;margin-bottom:12px">
                        <input id="showPw" type="checkbox">
                        <label for="showPw" class="small" style="margin:0">Tampilkan password</label>
                    </div>

                    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                        <div class="small text-center" style="flex:1;margin-left:12px">
                            Sudah punya akun? <a href="{{ route('login') }}" class="muted-link">Login</a>
                        </div>
                    </div>
                </form>

                <p class="small" style="margin-top:14px">Dengan mendaftar Anda menyetujui <a href="#" class="muted-link" id="openTermsModal">Syarat & Ketentuan</a> kami.</p>
            </div>
        </div>
    </main>

    <footer style="padding:18px 24px;background:#fff;margin-top:18px">
        <div class="container" style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center">
            <div style="font-size:14px">© {{ date('Y') }} SIPMAS - Sistem Informasi Pengaduan Masyarakat. Hak Cipta Dilindungi.</div>
            <div style="font-size:13px;color:#6b7280">Butuh bantuan? <a href="mailto:info@sipmas.go.id" class="muted-link">info@sipmas.go.id</a></div>
        </div>
    </footer>

    <script>
        // simple toggle show/hide password (klien-side saja)
        (function(){
            const pw = document.getElementById('pw');
            const pw2 = document.getElementById('pw2');
            const cb = document.getElementById('showPw');
            if (cb) {
                cb.addEventListener('change', function(){
                    const t = this.checked ? 'text' : 'password';
                    if (pw) pw.type = t;
                    if (pw2) pw2.type = t;
                });
            }
        })();
    </script>
    
    <!-- Terms & Conditions Modal -->
    <div class="modal-overlay" id="termsModalOverlay"></div>
    <div class="modal" id="termsModal">
        <div class="modal-header">
            <h2><i class="fas fa-file-contract"></i> Syarat dan Ketentuan</h2>
            <button class="modal-close" id="closeTermsModal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div style="text-align:center;margin-bottom:20px;padding:15px;background:linear-gradient(135deg, #0ea5a4 0%, #06b6d4 100%);color:white;border-radius:8px;">
                <h2 style="margin:0;font-size:18px;font-weight:600;">SYARAT DAN KETENTUAN PENGGUNAAN</h2>
                <p style="margin:5px 0 0 0;font-size:13px;opacity:0.95;">Sistem Pengelolaan Pengaduan Masyarakat</p>
            </div>

            <h3>I. Dasar Hukum</h3>
            <ul>
                <li><strong>Undang-Undang Nomor 25 Tahun 2009</strong> tentang Pelayanan Publik</li>
                <li><strong>Undang-Undang Nomor 11 Tahun 2008</strong> tentang Informasi dan Transaksi Elektronik sebagaimana telah diubah dengan <strong>Undang-Undang Nomor 19 Tahun 2016</strong></li>
                <li><strong>Undang-Undang Nomor 27 Tahun 2022</strong> tentang Perlindungan Data Pribadi</li>
                <li><strong>Peraturan Menteri PANRB Nomor 62 Tahun 2018</strong> tentang Pedoman Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional</li>
                <li>Peraturan perundang-undangan lain yang terkait</li>
            </ul>

            <h3>II. Ketentuan Umum</h3>
            <p><strong>Sistem Pengelolaan Pengaduan Masyarakat</strong> (selanjutnya disebut "Sistem") merupakan platform resmi untuk menerima, menampung, mengelola, memverifikasi, dan menindaklanjuti laporan/pengaduan masyarakat.</p>
            <p><strong>Pengguna</strong> adalah setiap individu yang mengakses, mendaftar, atau menyampaikan laporan melalui Sistem.</p>
            <p><strong>Pengelola Sistem</strong> adalah instansi atau unit yang ditunjuk untuk mengelola layanan pengaduan masyarakat.</p>

            <h3>III. Ruang Lingkup Layanan</h3>
            <p>Sistem ini digunakan untuk:</p>
            <ul>
                <li>Penyampaian pengaduan terkait pelayanan publik</li>
                <li>Penyampaian informasi, aspirasi, dan keluhan masyarakat</li>
                <li>Monitoring dan evaluasi tindak lanjut pengaduan</li>
            </ul>
            <p>Pengaduan yang diterima harus sesuai dengan ketentuan peraturan perundang-undangan.</p>

            <h3>IV. Hak dan Kewajiban Pengguna</h3>
            
            <p style="margin-top:15px;margin-bottom:8px;"><strong>A. Hak Pengguna</strong></p>
            <ul>
                <li>Menyampaikan laporan/pengaduan sebagaimana diatur dalam <strong>Pasal 36 UU Pelayanan Publik</strong></li>
                <li>Mendapatkan informasi mengenai status tindak lanjut laporan</li>
                <li>Mendapatkan perlindungan atas data pribadi dan identitas pelapor sesuai <strong>UU Perlindungan Data Pribadi</strong></li>
            </ul>

            <p style="margin-top:15px;margin-bottom:8px;"><strong>B. Kewajiban Pengguna</strong></p>
            <ul>
                <li>Menyampaikan laporan secara benar, lengkap, objektif, dan dapat dipertanggungjawabkan</li>
                <li>Menghindari laporan yang mengandung unsur:
                    <ul style="margin-top:5px;margin-left:20px;">
                        <li>Fitnah atau pencemaran nama baik (<strong>UU ITE Pasal 27 ayat 3</strong>)</li>
                        <li>Informasi bohong/hoaks yang merugikan publik (<strong>UU ITE Pasal 28 ayat 1</strong>)</li>
                        <li>SARA (<strong>UU ITE Pasal 28 ayat 2</strong>)</li>
                        <li>Pelanggaran kesusilaan (<strong>UU ITE Pasal 27 ayat 1</strong>)</li>
                    </ul>
                </li>
                <li>Menjaga kerahasiaan akun dan kata sandi yang digunakan untuk mengakses Sistem</li>
            </ul>

            <h3>V. Hak dan Kewajiban Pengelola Sistem</h3>
            
            <p style="margin-top:15px;margin-bottom:8px;"><strong>A. Hak Pengelola Sistem</strong></p>
            <ul>
                <li>Melakukan verifikasi, klarifikasi, dan validasi atas laporan yang masuk</li>
                <li>Menolak, menunda, atau menghapus laporan yang tidak memenuhi ketentuan</li>
                <li>Menangguhkan akun pengguna yang terbukti menyalahgunakan Sistem</li>
                <li>Mengolah, menyimpan, dan menggunakan data pelapor sesuai ketentuan perlindungan data pribadi</li>
            </ul>

            <p style="margin-top:15px;margin-bottom:8px;"><strong>B. Kewajiban Pengelola Sistem</strong></p>
            <ul>
                <li>Menyediakan sarana penyampaian pengaduan yang dapat diakses masyarakat</li>
                <li>Melakukan penanganan pengaduan secara objektif, profesional, dan terukur</li>
                <li>Menjaga keamanan dan kerahasiaan data pribadi pelapor</li>
                <li>Menyampaikan tindak lanjut pengaduan sesuai ketentuan peraturan perundang-undangan</li>
            </ul>

            <h3>VI. Prosedur Pengaduan</h3>
            <ol>
                <li>Pengguna mengirim laporan melalui Sistem dengan melampirkan data dan bukti pendukung</li>
                <li>Pengelola Sistem melakukan:
                    <ul style="margin-top:5px;margin-left:20px;">
                        <li>Pemeriksaan awal kelengkapan laporan</li>
                        <li>Verifikasi dan klarifikasi</li>
                        <li>Penentuan kelayakan laporan untuk ditindaklanjuti</li>
                        <li>Penyampaian tindak lanjut atau keputusan akhir</li>
                    </ul>
                </li>
                <li>Proses pengelolaan laporan mengikuti standar yang ditetapkan dalam <strong>PermenPANRB Nomor 62 Tahun 2018</strong></li>
            </ol>

            <h3>VII. Perlindungan Data Pribadi</h3>
            <div class="legal-note">
                <p style="margin:0 0 8px 0;"><strong><i class="fas fa-shield-alt"></i> Jaminan Keamanan Data</strong></p>
                <ul style="margin:0;">
                    <li>Pengelola Sistem menjamin bahwa data pribadi pelapor digunakan hanya untuk kepentingan pengelolaan pengaduan</li>
                    <li>Pengelola dilarang membocorkan identitas pelapor kepada pihak ketiga tanpa persetujuan pelapor, kecuali atas permintaan aparat penegak hukum atau ketentuan peraturan perundang-undangan</li>
                    <li>Pemrosesan data dilakukan berdasarkan asas sebagaimana diatur dalam <strong>UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi</strong></li>
                </ul>
            </div>

            <h3>VIII. Larangan</h3>
            <div style="background:#fef2f2;border-left:4px solid #dc2626;padding:12px;margin:15px 0;border-radius:4px;">
                <p style="margin:0 0 8px 0;color:#991b1b;"><strong><i class="fas fa-exclamation-triangle"></i> Pengguna Dilarang:</strong></p>
                <ul style="margin:0;color:#991b1b;">
                    <li>Mengirimkan laporan palsu atau tidak berdasar</li>
                    <li>Mengirimkan laporan yang berisi provokasi, kebencian, SARA, pornografi, atau konten lain yang dilarang UU ITE</li>
                    <li>Mengunggah dokumen atau file yang berpotensi mengancam keamanan Sistem</li>
                    <li>Menyalahgunakan Sistem untuk kepentingan di luar pengelolaan pengaduan</li>
                </ul>
            </div>

            <h3>IX. Tanggung Jawab</h3>
            <ul>
                <li><strong>Pengguna</strong> bertanggung jawab penuh atas kebenaran dan konsekuensi hukum dari laporan yang disampaikan</li>
                <li><strong>Pengelola Sistem</strong> tidak bertanggung jawab atas isi laporan yang dibuat oleh pengguna</li>
                <li>Pengelola Sistem akan melakukan upaya terbaik dalam menindaklanjuti pengaduan sesuai dengan kewenangan dan sumber daya yang tersedia</li>
            </ul>

            <h3>X. Perubahan Ketentuan</h3>
            <p>Pengelola Sistem berhak melakukan perubahan, penyesuaian, atau pembaruan Syarat dan Ketentuan ini sesuai kebijakan dan peraturan yang berlaku. Perubahan akan diumumkan melalui Sistem dan berlaku sejak tanggal ditetapkan.</p>

            <h3>XI. Persetujuan</h3>
            <div style="background:#eff6ff;border-left:4px solid #2563eb;padding:15px;margin:15px 0;border-radius:4px;">
                <p style="margin:0;color:#1e40af;font-weight:600;font-size:15px;"><i class="fas fa-check-circle"></i> Dengan menggunakan Sistem, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh Syarat dan Ketentuan ini.</p>
            </div>

            <div style="text-align:center;margin-top:25px;padding:15px;background:#f9fafb;border-radius:8px;border:1px solid #e5e7eb;">
                <p style="margin:0;font-size:12px;color:#6b7280;">
                    <i class="fas fa-info-circle"></i> Dokumen ini berlaku sejak tanggal diumumkan dan dapat diperbarui sewaktu-waktu sesuai ketentuan peraturan perundang-undangan yang berlaku.
                </p>
                <p style="margin:8px 0 0 0;font-size:13px;color:#374151;font-weight:600;">
                    © {{ date('Y') }} Sistem Pengelolaan Pengaduan Masyarakat
                </p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" id="acceptTerms">
                <i class="fas fa-check"></i> Saya Mengerti
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    
    <!-- Mobile Menu Panel -->
    <div class="mobile-menu-panel" id="mobileMenuPanel">
        <div class="mobile-menu-header">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="background:#0ea5a4;color:white;padding:8px;border-radius:8px">
                    <i class="fas fa-building"></i>
                </div>
                <span style="font-weight:600;font-size:1.1rem">SIPMAS</span>
            </div>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="mobile-menu-content">
            <ul>
                <li><a href="/"><i class="fas fa-home" style="width:20px"></i> Beranda</a></li>
                <li><a href="/login"><i class="fas fa-sign-in-alt" style="width:20px"></i> Login</a></li>
            </ul>
        </div>
    </div>
    
    <script>
        // Terms & Conditions Modal
        const termsModal = document.getElementById('termsModal');
        const termsModalOverlay = document.getElementById('termsModalOverlay');
        const openTermsModal = document.getElementById('openTermsModal');
        const closeTermsModal = document.getElementById('closeTermsModal');
        const acceptTerms = document.getElementById('acceptTerms');

        function showTermsModal() {
            termsModal.classList.add('active');
            termsModalOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function hideTermsModal() {
            termsModal.classList.remove('active');
            termsModalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (openTermsModal) {
            openTermsModal.addEventListener('click', function(e) {
                e.preventDefault();
                showTermsModal();
            });
        }

        if (closeTermsModal) {
            closeTermsModal.addEventListener('click', hideTermsModal);
        }

        if (acceptTerms) {
            acceptTerms.addEventListener('click', hideTermsModal);
        }

        if (termsModalOverlay) {
            termsModalOverlay.addEventListener('click', hideTermsModal);
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && termsModal.classList.contains('active')) {
                hideTermsModal();
            }
        });
    </script>

    <script>
        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuPanel = document.getElementById('mobileMenuPanel');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        
        function openMobileMenu() {
            mobileMenuPanel.classList.add('active');
            mobileMenuOverlay.classList.add('active');
        }
        
        function closeMobileMenu() {
            mobileMenuPanel.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
        }
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', openMobileMenu);
        }
        
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', closeMobileMenu);
        }
        
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenu);
        }
    </script>
</body>
</html>
