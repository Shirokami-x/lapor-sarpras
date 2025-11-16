<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPMAS - Sistem Informasi Pengaduan Masyarakat</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    @vite(['resources/css/app.css'])
    <style>
        /* Prevent horizontal scroll */
        * {
            box-sizing: border-box;
        }
        
        html, body {
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
            margin: 0;
            padding: 0;
        }
        
        /* Ensure all containers respect max-width */
        .container,
        .hero-content {
            max-width: 1200px !important;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 20px;
            padding-right: 20px;
        }
        
        /* Lock scroll when mobile menu is open */
        body.menu-open {
            overflow: hidden !important;
            position: fixed !important;
            width: 100% !important;
            height: 100vh !important;
        }
        
        /* Prevent text overflow - lebih natural */
        h1, h2, h3, h4, h5, h6, p, div, label {
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
        
        /* Keep text in buttons and links intact */
        a, button, span {
            word-break: keep-all;
        }
        
        /* Form responsive fixes */
        .form-control {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }
        
        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }
        
        label {
            display: block;
            max-width: 100%;
            word-wrap: normal;
            overflow-wrap: normal;
            margin-bottom: 6px;
        }
        
        .small {
            max-width: 100%;
        }
        
        .form-row {
            display: flex;
            gap: 12px;
            width: 100%;
            max-width: 100%;
        }
        
        .form-row > div {
            flex: 1;
            min-width: 0;
            max-width: 100%;
        }
        
        /* Ensure all containers don't overflow */
        .container,
        section,
        .card,
        form,
        .form-card {
            max-width: 100%;
            overflow-x: hidden;
        }
        
        /* Hero section responsive */
        .hero {
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
        }
        
        .hero-content {
            max-width: 1200px !important;
            overflow-x: hidden;
        }
        
        .hero-text {
            max-width: 100%;
        }
        
        .hero-text h1,
        .hero-text p {
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
        
        .report-card {
            max-width: 100%;
            width: 100%;
            overflow-x: hidden;
        }
        
        .report-title h3 {
            max-width: 100%;
        }
        
        .report-sub {
            max-width: 100%;
        }
        
        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            max-width: 100%;
        }
        
        /* Sedikit gaya untuk preview agar rapi (tidak mengganggu gaya utama) */
        .uploaded-list img{ max-width:80px; max-height:60px; object-fit:cover; border-radius:6px; margin-right:8px; }
        .uploaded-list li{ display:flex; align-items:center; gap:12px; padding:8px 0; border-top:1px dashed #eee; }
        .preview-badge{ font-size:.85rem; color:#666; margin-left:6px }
        .debug-note{ margin-top:10px;color:#8a2a2a;background:#fff6f6;border:1px solid #f3c6c6;padding:10px;border-radius:8px }

        /* Gaya tombol hapus kecil di preview */
        .btn-remove{
            border:0;
            background:transparent;
            cursor:pointer;
            padding:6px;
            border-radius:6px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .btn-remove:hover{ background:#f3f4f6; color:#b91c1c; }
        .client-preview-box .uploaded-list li { justify-content:space-between; }
        .client-preview-box .uploaded-list .meta-wrap { display:flex; align-items:center; gap:12px; min-width:0; overflow:hidden; flex:1; }

        /* Simple nav tweaks so items align nicely */
        .header-content nav ul { display:flex; align-items:center; gap:12px; list-style:none; padding:0; margin:0; }
        .header-content nav a { text-decoration:none; color:inherit; }
        .header-content .btn { background:transparent; border:0; cursor:pointer; padding:6px; }
        
        /* Header tidak boleh clip dropdown */
        header {
            overflow: visible !important;
        }
        
        header .container,
        header .header-content {
            overflow: visible !important;
        }
        
        /* Dropdown styles - pastikan muncul di luar navbar */
        .dropdown-menu {
            position: fixed;
            width: 12rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
            z-index: 10000;
            margin-top: 8px;
        }
        
        .profile-button {
            position: relative;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: all 0.2s ease-in-out;
        }
        
        .profile-button:hover .dropdown-menu,
        .dropdown-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-menu a,
        .dropdown-menu button {
            display: block;
            width: 100%;
            padding: 0.5rem 1rem;
            text-align: left;
            transition: all 0.2s ease-in-out;
        }
        
        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: #f3f4f6;
        }
        
        .dropdown-divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 0.25rem 0;
        }
        
        /* Mobile Menu Overlay */
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .mobile-menu-overlay.active {
            display: block;
            opacity: 1;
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
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .mobile-menu-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            padding: 4px;
            color: #6b7280;
        }
        
        .mobile-menu-content {
            padding: 20px;
        }
        
        .mobile-menu-content ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mobile-menu-content ul li {
            margin-bottom: 8px;
        }
        
        .mobile-menu-content ul li a {
            display: block;
            padding: 12px 16px;
            color: #1f2937;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s;
        }
        
        .mobile-menu-content ul li a:hover {
            background: #f3f4f6;
        }
        
        .mobile-menu-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 16px 0;
        }
        
        .mobile-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #f9fafb;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        
        /* FORCE HAMBURGER VISIBILITY */
        .mobile-menu-btn {
            display: none !important;
            background: #2563eb !important;
            border: none !important;
            font-size: 24px !important;
            color: white !important;
            cursor: pointer !important;
            padding: 10px 14px !important;
            border-radius: 8px !important;
        }
        
        @media (max-width: 768px) {
            header nav {
                display: none !important;
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
            
            /* Hero & Container tidak terpotong */
            .container {
                padding: 0 16px !important;
                width: 100% !important;
                max-width: 1200px !important;
            }
            
            .hero-content {
                flex-direction: column !important;
                gap: 20px !important;
            }
            
            .hero-text {
                padding-right: 0 !important;
            }
            
            .report-card {
                padding: 16px !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            /* Form responsive di tablet/mobile */
            .form-row {
                flex-direction: column !important;
                gap: 10px !important;
            }
            
            .form-row > div {
                width: 100% !important;
                flex: none !important;
            }
            
            .actions {
                flex-direction: column !important;
                align-items: stretch !important;
            }
            
            .actions label,
            .actions .checkbox,
            .actions button {
                margin: 0 !important;
                width: 100%;
            }
            
            .actions button {
                margin-left: 0 !important;
            }
            
            .upload-label {
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 0 12px !important;
                max-width: 1200px !important;
            }
            
            header {
                padding: 8px 0;
            }
            
            .logo-text {
                font-size: 1.2rem;
            }
            
            .logo-icon {
                width: 36px;
            }
            
            .report-card {
                padding: 14px !important;
            }
            
            /* Form lebih compact di mobile kecil */
            .form-control {
                font-size: 0.9rem;
                padding: 8px 10px;
            }
            
            textarea.form-control {
                min-height: 100px;
            }
            
            .small {
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 10px 14px;
                font-size: 0.9rem;
            }
            
            .actions {
                gap: 8px !important;
            }
            
            .hero-text h1 {
                font-size: 1.5rem !important;
            }
            
            .hero-text p {
                font-size: 0.95rem !important;
            }
            
            .report-title h3 {
                font-size: 1.1rem !important;
            }
            
            .report-sub {
                font-size: 0.85rem !important;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 10px !important;
                max-width: 1200px !important;
            }
            
            section {
                padding: 30px 0 !important;
            }
            
            .report-card {
                padding: 12px !important;
            }
            
            .form-control {
                font-size: 0.85rem;
            }
            
            .hero-text h1 {
                font-size: 1.3rem !important;
                line-height: 1.3 !important;
            }
            
            .hero-text p {
                font-size: 0.9rem !important;
                line-height: 1.5 !important;
            }
            
            .report-title h3 {
                font-size: 1rem !important;
            }
            
            .btn {
                font-size: 0.85rem;
                padding: 9px 12px;
            }
            
            .uploaded-list img {
                max-width: 60px;
                max-height: 45px;
                height: 36px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon"><i class="fas fa-building"></i></div>
                    <div class="logo-text">SIPMAS</div>
                </div>

                {{-- NAV: menampilkan Register/Login untuk guest, username + Logout untuk user --}}
                <nav>
                    <ul style="display:flex;align-items:center;gap:12px;list-style:none;padding:0;margin:0">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                        
                        @auth
                            <li><a href="{{ route('public.reports.index') }}">Semua Laporan</a></li>
                        @endauth

                        @guest
                            <li><a href="{{ route('public.reports.index') }}">Semua Laporan</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                            <li><a href="{{ route('login') }}">Login</a></li>
                        @endguest

                        @auth
                            {{-- tampilkan username (fallback ke name/email bila belum ada username) --}}
                            <li>
                                <div class="profile-button">
                                    <div style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                        <span style="font-weight:600">Halo, {{ optional(auth()->user())->username
                                            ?? optional(auth()->user())->name
                                            ?? optional(auth()->user())->email }}</span>
                                        <div style="width:36px;height:36px;overflow:hidden;border-radius:50%;border:2px solid #e5e7eb">
                                            <x-avatar :model="auth()->user()" size="36" />
                                        </div>
                                    </div>
                                    
                                    <!-- Dropdown menu -->
                                    <div class="dropdown-menu">
                                        <a href="{{ route('my.reports.index') }}" style="color:inherit;text-decoration:none">
                                            <i class="fas fa-list mr-2"></i> Laporan Saya
                                        </a>
                                        <a href="{{ route('profile.show') }}" style="color:inherit;text-decoration:none">
                                            <i class="fas fa-clock-rotate-left mr-2"></i> Riwayat Laporan
                                        </a>
                                        <a href="{{ route('profile.edit') }}" style="color:inherit;text-decoration:none">
                                            <i class="fas fa-user-edit mr-2"></i> Edit Profil
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form id="logoutFormLandingDropdown" action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button id="logoutBtnLandingDropdown" type="button" style="color:inherit;background:none;border:none;width:100%;cursor:pointer">
                                                <i class="fas fa-right-from-bracket mr-2"></i> Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <form id="logoutFormLanding" action="{{ route('logout') }}" method="POST" style="display:inline">
                                    @csrf
                                    <button id="logoutBtnLanding" type="button" class="btn" style="background:transparent;border:0;cursor:pointer;padding:6px;border-radius:6px">
                                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                        <span style="margin-left:6px">Logout</span>
                                    </button>
                                    <noscript>
                                        <button type="submit" class="btn" style="background:transparent;border:0;cursor:pointer;padding:6px;border-radius:6px">
                                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                            <span style="margin-left:6px">Logout</span>
                                        </button>
                                    </noscript>
                                </form>
                            </li>
                        @endauth
                    </ul>
                </nav>

                <!-- Hamburger Button for Mobile -->
                <button type="button" id="mobileMenuToggle" class="mobile-menu-btn" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Mobile Menu Panel -->
    <div class="mobile-menu-panel" id="mobileMenuPanel">
        <div class="mobile-menu-header">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="background:var(--primary,#0ea5a4);color:white;padding:8px;border-radius:8px">
                    <i class="fas fa-building"></i>
                </div>
                <span style="font-weight:600;font-size:1.1rem">SIPMAS</span>
            </div>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="mobile-menu-content">
            @auth
                <div class="mobile-user-info">
                    <div style="width:40px;height:40px;overflow:hidden;border-radius:50%;border:2px solid #e5e7eb">
                        <x-avatar :model="auth()->user()" size="40" />
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:600;color:#1f2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ auth()->user()->name ?? auth()->user()->username }}
                        </div>
                        <div style="font-size:0.85rem;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ auth()->user()->email }}
                        </div>
                    </div>
                </div>
            @endauth
            
            <ul>
                <li><a href="#beranda"><i class="fas fa-home" style="width:20px"></i> Beranda</a></li>
                <li><a href="#kontak"><i class="fas fa-envelope" style="width:20px"></i> Kontak</a></li>
                
                @auth
                    <li><a href="{{ route('public.reports.index') }}"><i class="fas fa-globe" style="width:20px"></i> Semua Laporan</a></li>
                    
                    <div class="mobile-menu-divider"></div>
                    
                    <li><a href="{{ route('my.reports.index') }}"><i class="fas fa-list-ul" style="width:20px"></i> Laporan Saya</a></li>
                    <li><a href="{{ route('profile.show') }}"><i class="fas fa-history" style="width:20px"></i> Riwayat Laporan</a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user-edit" style="width:20px"></i> Edit Profil</a></li>
                    
                    <div class="mobile-menu-divider"></div>
                    
                    <li>
                        <form id="logoutFormMobileMenu" action="{{ route('logout') }}" method="POST" style="margin:0">
                            @csrf
                            <button id="logoutBtnMobileMenu" type="button" style="width:100%;text-align:left;background:none;border:none;padding:12px 16px;color:#dc2626;cursor:pointer;border-radius:8px;transition:background 0.2s;font-family:inherit;font-size:inherit">
                                <i class="fas fa-sign-out-alt" style="width:20px"></i> Keluar
                            </button>
                        </form>
                    </li>
                @else
                    <div class="mobile-menu-divider"></div>
                    <li><a href="{{ route('public.reports.index') }}"><i class="fas fa-globe" style="width:20px"></i> Semua Laporan</a></li>
                    <li><a href="{{ route('register') }}"><i class="fas fa-user-plus" style="width:20px"></i> Register</a></li>
                    <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt" style="width:20px"></i> Login</a></li>
                @endauth
            </ul>
        </div>
    </div>

    <!-- Hero + Form -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Sampaikan Pengaduan dan Aspirasi Masyarakat</h1>
                    <p>Isi formulir di samping untuk mengajukan laporan. Laporan akan diproses oleh petugas terkait dan Anda akan menerima notifikasi status.</p>

                    <div class="meta-row" aria-hidden="true">
                        <div class="meta-chip"><i class="fas fa-clock"></i>&nbsp; Tanggap Cepat</div>
                        <div class="meta-chip"><i class="fas fa-shield-alt"></i>&nbsp; Keamanan Data</div>
                        <div class="meta-chip"><i class="fas fa-users"></i>&nbsp; Dukungan 24/7</div>
                    </div>
                    
                    @guest
                        <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
                            <a href="{{ route('public.reports.index') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none">
                                <i class="fas fa-list"></i> Lihat Semua Laporan
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-secondary" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none">
                                <i class="fas fa-sign-in-alt"></i> Login untuk Melapor
                            </a>
                        </div>
                    @endguest
                </div>

                {{-- Form pengaduan: gunakan Blade + route yang sudah ada --}}
                <div class="report-card" id="form-laporan" role="region" aria-label="Form Pengaduan">
                    <div class="report-title">
                        <i class="fas fa-file-alt" style="color:var(--primary);font-size:1.25rem"></i>
                        <h3>Formulir Pengaduan</h3>
                    </div>

                    <p class="report-sub">Isi data secara jelas. Anda dapat memilih untuk anonim jika tidak ingin dihubungi.</p>

                    {{-- Blade: success & errors --}}
                    @if(session('success'))
                        <div style="background:#ecfdf5;border:1px solid #bbf7d0;padding:10px;border-radius:8px;margin-bottom:10px;color:#065f46">
                            {{ session('success') }}
                        </div>
                    @endif

                    @php
                        $errorList = [];
                        if (isset($errors)) {
                            if (is_object($errors) && method_exists($errors, 'all')) {
                                $errorList = $errors->all();
                            } elseif (is_array($errors)) {
                                $errorList = $errors;
                            }
                        }
                    @endphp

                    @if(!empty($errorList))
                        <div style="background:#fff1f2;border:1px solid #fecaca;padding:10px;border-radius:8px;margin-bottom:10px;color:#7f1d1d">
                            <ul style="margin-left:18px">
                                @foreach($errorList as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- START: proteksi form agar hanya user terautentikasi yang bisa kirim --}}
                    @auth
                        <form id="reportForm" action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" style="margin-top:6px">
                            @csrf

                            {{-- Kategori --}}
                            <div style="margin-bottom:10px">
                                <label class="small">Kategori<span style="color:red">*</span></label>
                                <select id="categorySelect" name="report_category_id" class="form-control" required>
                                    <option value="">Pilih kategori laporan</option>
                                    @if(isset($categories) && count($categories) > 0)
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" data-name="{{ $cat->name }}" {{ old('report_category_id') == $cat->id ? 'selected':'' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>Tidak ada kategori tersedia</option>
                                    @endif
                                </select>
                            </div>

                            {{-- Field kategori custom (muncul ketika memilih "Lainnya") --}}
                            <div id="customCategoryField" style="margin-bottom:10px;display:none;">
                                <label class="small">Sebutkan Kategori<span style="color:red">*</span></label>
                                <input type="text" id="customCategoryInput" name="custom_category" class="form-control" placeholder="Contoh: Jalan Rusak, Fasilitas Umum, Kebersihan Lingkungan, dll" value="{{ old('custom_category') }}">
                                <small style="color:#666;font-size:0.85rem;margin-top:4px;display:block;">
                                    <i class="fas fa-info-circle"></i> Mohon sebutkan kategori laporan Anda
                                </small>
                            </div>

                            {{-- Judul --}}
                            <div style="margin-bottom:10px">
                                <label class="small">Judul Laporan<span style="color:red">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Lampu jalan mati, Trotoar rusak, Sampah menumpuk" value="{{ old('title') }}" required>
                            </div>

                            {{-- Deskripsi --}}
                            <div style="margin-bottom:10px">
                                <label class="small">Deskripsi<span style="color:red">*</span></label>
                                <textarea name="description" class="form-control" placeholder="Jelaskan kronologi, lokasi, dan bukti (jika ada)">{{ old('description') }}</textarea>
                            </div>

                            <div class="form-row" style="margin-bottom:10px">
                                <div style="flex:1">
                                    <label class="small">Tanggal Kejadian (Opsional)</label>
                                    <input type="date" name="occurred_at" class="form-control" value="{{ old('occurred_at') }}">
                                </div>
                            </div>

                            {{-- Lokasi via Google Maps --}}
                            <div style="margin-bottom:15px">
                                <label class="small">
                                    <i class="fas fa-map-marker-alt" style="color:#0ea5a4"></i> Lokasi Kejadian <span style="color:red">*</span>
                                    <span style="font-size:11px;color:#666;font-weight:normal"> - Klik pada peta untuk menandai lokasi</span>
                                </label>
                                <div style="margin-top:8px;position:relative">
                                    <button type="button" id="getMyLocationBtn" class="btn" style="background:#0ea5a4;color:white;padding:8px 16px;border:none;border-radius:8px;font-size:13px;margin-bottom:8px;cursor:pointer">
                                        <i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya
                                    </button>
                                    <div id="map" style="height:350px;border-radius:8px;border:2px solid #e5e7eb;z-index:1"></div>
                                    <div style="font-size:12px;color:#374151;margin-top:8px;padding:10px;background:#f9fafb;border-radius:6px">
                                        <div style="margin-bottom:4px">
                                            <strong><i class="fas fa-map-pin"></i> Koordinat:</strong> 
                                            <span id="coordinatesDisplay">Belum dipilih - Klik peta atau tombol "Gunakan Lokasi Saya"</span>
                                        </div>
                                        <div id="addressDisplay" style="display:none">
                                            <strong><i class="fas fa-map-marker-alt"></i> Alamat:</strong> 
                                            <span id="addressText">-</span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="latitudeInput" name="latitude" value="{{ old('latitude') }}" required>
                                <input type="hidden" id="longitudeInput" name="longitude" value="{{ old('longitude') }}" required>
                                <input type="hidden" id="addressInput" name="address" value="{{ old('address') }}">
                            </div>

                            <div style="margin-bottom:10px">
                                <label class="small">Instansi / Unit Tujuan (opsional)</label>
                                <input type="text" name="institution_target" class="form-control" placeholder="Contoh: Dinas Pekerjaan Umum, Kelurahan, RT/RW" value="{{ old('institution_target') }}">
                            </div>

                            {{-- Upload + Anonim + Submit --}}
                            <div class="actions" style="display:flex;align-items:center;gap:12px">
                                <label class="upload-label" title="Tambahkan foto atau bukti" style="display:flex;align-items:center;gap:8px">
                                    <input id="imageInput" type="file" name="image" accept="image/*" style="display:inline-block">
                                    <i class="fas fa-paperclip"></i> Upload Lampiran (opsional)
                                </label>

                                <label class="checkbox" style="margin-left:6px">
                                    <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked':'' }}>
                                    <span>Anonim (sembunyikan identitas)</span>
                                </label>

                                <button type="submit" class="btn btn-primary" style="margin-left:auto">KIRIM LAPORAN</button>
                            </div>

                            {{-- Hidden fields for optional geo/address (controller will handle if empty) --}}
                            {{--<input type="hidden" name="address" value="{{ old('address','') }}">
                            <input type="hidden" name="latitude" value="{{ old('latitude','') }}">
                            <input type="hidden" name="longitude" value="{{ old('longitude','') }}"> --}}

                        </form>
                    @else
                        <div style="background:#f8fafc;border:1px solid #e6eef0;padding:12px;border-radius:8px;margin-top:8px">
                            <p class="small" style="margin:0 0 8px 0">Anda harus <a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('register') }}">Daftar</a> untuk mengirim laporan.</p>
                            <a href="{{ route('login') }}" class="btn" style="background:var(--primary,#0ea5a4);color:#fff;border-radius:8px;padding:8px 10px;text-decoration:none">Masuk Sekarang</a>
                        </div>
                    @endauth
                    {{-- END: proteksi form --}}

                    {{-- ===== Mulai: Daftar lampiran (server-side) ===== --}}
                    @php
                        // pilih session per-user bila ada, fallback ke 'uploaded_files' untuk guest
                        $filesList = null;
                        $sessionUploaded = null;
                        if (auth()->check()) {
                            $sessionKey = 'uploaded_files_user_' . auth()->id();
                            $sessionUploaded = session($sessionKey, null);
                        } else {
                            $sessionUploaded = session('uploaded_files', null);
                        }

                        if (!empty($uploadedFiles ?? null)) {
                            $filesList = $uploadedFiles;
                        } elseif (!empty($files ?? null)) {
                            $filesList = $files;
                        } elseif (!empty($attachments ?? null)) {
                            $filesList = $attachments;
                        } elseif ($sessionUploaded) {
                            $filesList = $sessionUploaded;
                        } elseif (!empty($report->attachments ?? null)) {
                            $filesList = $report->attachments;
                        }
                    @endphp

                    @if(!empty($filesList))
                        <div style="margin-top:14px;padding:12px;border-radius:8px;border:1px solid #e6e6e6;background:#fafafa">
                            <h4 style="margin:0 0 8px 0;display:flex;align-items:center;">
                                <i class="fas fa-paperclip" style="margin-right:8px"></i> Lampiran Ter-upload
                            </h4>

                            <ul class="uploaded-list" style="list-style:none;padding:0;margin:0;">
                                @foreach($filesList as $f)
                                    @php
                                        // dukung berbagai bentuk item: string (path/url), array, atau object
                                        $name = null;
                                        $url = null;
                                        $sizeText = null;

                                        if (is_string($f)) {
                                            $url = $f;
                                            // tampilkan nama file dari path/url
                                            $name = basename(parse_url($f, PHP_URL_PATH) ?: $f);
                                        } elseif (is_array($f)) {
                                            $name = $f['name'] ?? ($f['filename'] ?? basename($f['path'] ?? 'file'));
                                            $url  = $f['url'] ?? ($f['path'] ?? null);
                                            if (isset($f['size'])) {
                                                $sizeText = human_readable_bytes($f['size']);
                                            }
                                        } elseif (is_object($f)) {
                                            $name = $f->name ?? ($f->filename ?? basename($f->path ?? 'file'));
                                            $url  = $f->url ?? ($f->path ?? null);
                                            if (isset($f->size)) {
                                                $sizeText = human_readable_bytes($f->size);
                                            }
                                        }

                                        // Jika url adalah storage path (mis. 'uploads/..'), coba buat URL Storage
                                        if ($url && !preg_match('/^https?:\/\//', $url) && class_exists(\Illuminate\Support\Facades\Storage::class)) {
                                            try {
                                                $maybeUrl = \Illuminate\Support\Facades\Storage::url($url);
                                                if ($maybeUrl) $url = $maybeUrl;
                                            } catch (\Throwable $e) {
                                                // jangan ganggu tampilan bila gagal; tetap gunakan $url apa adanya
                                            }
                                        }

                                        // fallback nama
                                        if (!$name && $url) {
                                            $name = basename(parse_url($url, PHP_URL_PATH) ?: $url);
                                        }
                                        if (!$name) $name = 'Lampiran';
                                    @endphp

                                    <li>
                                        <div style="display:flex;align-items:center;min-width:0;flex:1">
                                            @if($url && preg_match('/\.(jpe?g|png|gif|webp|bmp)$/i', $url))
                                                <img src="{{ $url }}" alt="{{ $name }}">
                                            @else
                                                <i class="fas fa-file" style="font-size:1.1rem"></i>
                                            @endif

                                            <div style="min-width:0;overflow:hidden">
                                                @if($url)
                                                    <a href="{{ $url }}" target="_blank" rel="noopener" style="text-decoration:none;color:var(--primary);font-weight:500;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                                        {{ $name }}
                                                    </a>
                                                @else
                                                    <span style="color:#333;display:block">{{ $name }}</span>
                                                @endif
                                                @if($sizeText)
                                                    <span class="small preview-badge">({{ $sizeText }})</span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- tombol download kecil (hanya tampil jika ada url) --}}
                                        @if($url)
                                            <div style="margin-left:12px">
                                                <a href="{{ $url }}" download class="small" title="Download" style="text-decoration:none">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    @endif
                    {{-- ===== Selesai: Daftar lampiran ===== --}}

                    {{-- ===== helper kecil untuk ukuran file ===== --}}
                    @php
                    if (!function_exists('human_readable_bytes')) {
                        function human_readable_bytes($bytes, $decimals = 2) {
                            $sz = ['B','KB','MB','GB','TB'];
                            $factor = $bytes > 0 ? floor((strlen((string)$bytes) - 1) / 3) : 0;
                            return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . ' ' . $sz[$factor];
                        }
                    }
                    @endphp

                    <p class="small" style="margin-top:12px;color:var(--secondary)">Setelah dikirim, Anda akan menerima kode laporan untuk memantau status. Mohon cantumkan informasi selengkap mungkin.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col"><h3>SIPMAS</h3><p>Sistem Informasi Pengaduan Masyarakat - Platform terpadu untuk menyampaikan aspirasi, keluhan, dan pengaduan kepada pihak berwenang.</p>
                    <div class="social-links"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin-in"></i></a></div>
                </div>

                <div class="footer-col"><h3>Tautan Cepat</h3><ul><li><a href="#beranda">Beranda</a><li><a href="#kontak">Kontak</a></li></ul></div>

                <div class="footer-col"><h3>Kontak</h3><ul><li><i class="fas fa-map-marker-alt"></i> Jl. Merak No. 123, Jakarta</li><li><i class="fas fa-phone"></i> +62 21 1234 5678</li><li><i class="fas fa-envelope"></i> info@sipmas.go.id</li></ul></div>
            </div>

            <div class="copyright"><p>© 2025 SIPMAS - Sistem Informasi Pengaduan Masyarakat. Hak Cipta Dilindungi.</p></div>
        </div>
    </footer>

    {{-- Preview script: menampilkan preview dari file yang dipilih pada input sebelum submit.
        Ini murni client-side; tidak mengubah perilaku sekarang --}}
    <script>
        (function(){
            const input = document.getElementById('imageInput');

            // buat container preview dinamis (jika user memilih file)
            function createPreviewContainer() {
                let container = document.querySelector('.client-preview-box');
                if (!container) {
                    container = document.createElement('div');
                    container.className = 'client-preview-box';
                    container.style.marginTop = '12px';
                    container.innerHTML = '<h4 style="margin:0 0 8px 0;display:flex;align-items:center;"><i class="fas fa-image" style="margin-right:8px"></i> Preview Lampiran (Client)</h4><ul class="uploaded-list" style="list-style:none;padding:0;margin:0"></ul>';
                    const refNode = document.querySelector('.report-card form');
                    if (refNode) refNode.parentNode.insertBefore(container, refNode.nextSibling);
                    else document.querySelector('.report-card').appendChild(container);
                }
                return container.querySelector('ul.uploaded-list');
            }

            // render preview dari FileList (input.files)
            function renderPreviewFromFiles(fileList) {
                const list = createPreviewContainer();
                list.innerHTML = ''; // reset
                const files = Array.from(fileList || []);
                if (files.length === 0) {
                    // kalau tidak ada file, hapus container agar tidak menumpuk
                    const container = document.querySelector('.client-preview-box');
                    if (container) container.remove();
                    return;
                }

                files.forEach((file, index) => {
                    const li = document.createElement('li');

                    // kiri: thumbnail / icon + meta (nama, ukuran)
                    const metaWrap = document.createElement('div');
                    metaWrap.className = 'meta-wrap';

                    const img = document.createElement('img');
                    img.alt = file.name;
                    img.style.borderRadius = '6px';

                    const reader = new FileReader();
                    reader.onload = function(evt){
                        if (file.type && file.type.startsWith('image/')) {
                            img.src = evt.target.result;
                            img.style.display = 'block';
                        } else {
                            img.style.display = 'none';
                        }
                    };

                    if (file.type && file.type.startsWith('image/')) {
                        reader.readAsDataURL(file);
                    } else {
                        img.style.display = 'none';
                    }

                    const meta = document.createElement('div');
                    meta.style.minWidth = '0';
                    meta.style.overflow = 'hidden';
                    meta.innerHTML = '<strong style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">'+file.name+'</strong><span class="preview-badge">'+Math.round(file.size/1024)+' KB</span>';

                    metaWrap.appendChild(img);
                    metaWrap.appendChild(meta);

                    // kanan: tombol hapus (untuk menghapus file dari FileList)
                    const rightActions = document.createElement('div');
                    rightActions.style.marginLeft = '12px';
                    rightActions.style.display = 'flex';
                    rightActions.style.alignItems = 'center';
                    rightActions.style.gap = '6px';

                    // Tombol hapus
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn-remove';
                    removeBtn.title = 'Hapus file';
                    removeBtn.innerHTML = '<i class="fas fa-trash"></i>';
                    removeBtn.setAttribute('aria-label', 'Hapus ' + file.name);

                    removeBtn.addEventListener('click', function(e){
                        e.preventDefault();
                        removeFileAtIndex(index);
                    });

                    rightActions.appendChild(removeBtn);

                    // susun node
                    li.appendChild(metaWrap);
                    li.appendChild(rightActions);
                    list.appendChild(li);
                });
            }

            // Hapus file pada index tertentu dari input.files (mendukung single & multiple)
            function removeFileAtIndex(removeIndex) {
                if (!input) return;
                const currentFiles = Array.from(input.files || []);
                if (currentFiles.length === 0) return;

                // Jika browser mendukung DataTransfer (umumnya ya)
                try {
                    const dt = new DataTransfer();
                    currentFiles.forEach((f, idx) => {
                        if (idx !== removeIndex) dt.items.add(f);
                    });
                    // Jika semua terhapus -> kosongkan value (bukan hanya assign empty FileList)
                    if (dt.files.length === 0) {
                        // reset input dengan cara aman
                        input.value = '';
                    } else {
                        input.files = dt.files;
                    }
                    // re-render preview dari files terbaru
                    renderPreviewFromFiles(input.files);
                } catch (err) {
                    // fallback: jika DataTransfer tidak tersedia (sangat jarang), jika hapus index terakhir maka clear, else beri peringatan
                    if (currentFiles.length === 1 && removeIndex === 0) {
                        input.value = '';
                        const container = document.querySelector('.client-preview-box');
                        if (container) container.remove();
                    } else {
                        // fallback: rebuild hidden input + keep others (lebih rumit) -> untuk kesederhanaan: clear semua
                        input.value = '';
                        renderPreviewFromFiles([]);
                        console.warn('Browser tidak mendukung DataTransfer API; preview dikosongkan sebagai fallback.');
                    }
                }
            }

            if (input) {
                // pertama: jika user memilih file lewat dialog
                input.addEventListener('change', function(e){
                    const files = Array.from(input.files || []);
                    renderPreviewFromFiles(files);
                });

                // juga support drag & drop jika Anda menambahkan fitur di masa depan:
                // (tidak mengubah perilaku sekarang)
            }
        })();
    </script>
    
    <!-- Logout Confirmation Modal untuk Landing Page -->
    <div id="logoutModalLanding" class="modal-overlay-landing" style="display:none">
        <div class="modal-dialog-landing">
            <div class="modal-content-landing">
                <div class="modal-header-landing">
                    <h3 style="margin:0;display:flex;align-items:center;gap:10px">
                        <i class="fas fa-sign-out-alt" style="color:#ef4444"></i>
                        Konfirmasi Logout
                    </h3>
                    <button type="button" class="modal-close-btn-landing" onclick="closeLogoutModalLanding()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body-landing">
                    <p style="margin:0;font-size:15px;color:#374151">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>
                    <p style="margin:10px 0 0 0;font-size:13px;color:#6b7280">
                        Anda perlu login kembali untuk mengakses sistem.
                    </p>
                </div>
                <div class="modal-footer-landing">
                    <button type="button" class="btn-secondary-landing" onclick="closeLogoutModalLanding()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" id="confirmLogoutBtnLanding" class="btn-danger-landing">
                        <i class="fas fa-sign-out-alt"></i> Ya, Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal-overlay-landing {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeInLanding 0.2s ease;
        }
        
        @keyframes fadeInLanding {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-dialog-landing {
            width: 90%;
            max-width: 450px;
            animation: slideInLanding 0.3s ease;
        }
        
        @keyframes slideInLanding {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-content-landing {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .modal-header-landing {
            padding: 20px 24px;
            border-bottom: 1px solid #e6e6e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .modal-close-btn-landing {
            background: none;
            border: 0;
            cursor: pointer;
            color: #6b7280;
            font-size: 20px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .modal-close-btn-landing:hover {
            background: #f3f4f6;
            color: #111;
        }
        
        .modal-body-landing {
            padding: 24px;
        }
        
        .modal-footer-landing {
            padding: 16px 24px;
            background: #f8fafa;
            border-top: 1px solid #e6e6e6;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-secondary-landing {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 0;
            cursor: pointer;
            background: #e5e7eb;
            color: #111;
            font-family: inherit;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .btn-secondary-landing:hover {
            background: #d1d5db;
        }
        
        .btn-danger-landing {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 0;
            cursor: pointer;
            background: #ef4444;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .btn-danger-landing:hover {
            background: #dc2626;
        }
    </style>
    
    <script>
        // Logout Modal Functions for Landing Page
        function openLogoutModalLanding() {
            const modal = document.getElementById('logoutModalLanding');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                console.log('Landing logout modal opened');
            }
        }
        
        function closeLogoutModalLanding() {
            const modal = document.getElementById('logoutModalLanding');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
                console.log('Landing logout modal closed');
            }
        }
        
        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('logoutModalLanding');
            if (modal && e.target === modal) {
                closeLogoutModalLanding();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('logoutModalLanding');
                if (modal && modal.style.display === 'flex') {
                    closeLogoutModalLanding();
                }
            }
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Position dropdown menu using JavaScript for fixed positioning
            const profileButton = document.querySelector('.profile-button');
            const dropdownMenu = document.querySelector('.dropdown-menu');
            
            if (profileButton && dropdownMenu) {
                function positionDropdown() {
                    const rect = profileButton.getBoundingClientRect();
                    dropdownMenu.style.top = (rect.bottom) + 'px';
                    dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                }
                
                // Position on hover
                profileButton.addEventListener('mouseenter', positionDropdown);
                window.addEventListener('scroll', positionDropdown);
                window.addEventListener('resize', positionDropdown);
            }
            
            // Logout button - navbar
            const btn = document.getElementById('logoutBtnLanding');
            if (btn) {
                // Remove any existing listeners
                const newBtn = btn.cloneNode(true);
                btn.parentNode.replaceChild(newBtn, btn);
                
                newBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Landing logout button clicked (navbar)');
                    openLogoutModalLanding();
                    return false;
                });
            }
            
            // Logout button - dropdown
            const btnDropdown = document.getElementById('logoutBtnLandingDropdown');
            if (btnDropdown) {
                // Remove any existing listeners
                const newBtnDropdown = btnDropdown.cloneNode(true);
                btnDropdown.parentNode.replaceChild(newBtnDropdown, btnDropdown);
                
                newBtnDropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Landing logout button clicked (dropdown)');
                    openLogoutModalLanding();
                    return false;
                });
            }
            
            // Confirm logout button
            const confirmBtn = document.getElementById('confirmLogoutBtnLanding');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function() {
                    console.log('Confirm logout clicked (landing)');
                    // Try all forms (regular, dropdown, mobile menu)
                    const form = document.getElementById('logoutFormLanding') 
                              || document.getElementById('logoutFormLandingDropdown')
                              || document.getElementById('logoutFormMobileMenu');
                    if (form) {
                        // Refresh CSRF token before submit
                        const csrfInput = form.querySelector('input[name="_token"]');
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        
                        if (csrfInput && csrfMeta) {
                            csrfInput.value = csrfMeta.getAttribute('content');
                            console.log('CSRF token refreshed');
                        }
                        
                        form.submit();
                    } else {
                        console.log('No logout form found!');
                    }
                });
            }
            
            // Mobile menu logout button
            const btnMobileMenu = document.getElementById('logoutBtnMobileMenu');
            if (btnMobileMenu) {
                btnMobileMenu.addEventListener('click', function(e) {
                    e.preventDefault();
                    const modal = document.getElementById('logoutModalLanding');
                    if (modal) {
                        modal.style.display = 'flex';
                        setTimeout(() => {
                            modal.classList.add('active');
                        }, 10);
                    }
                });
            }

            // Reset form jika ada pesan sukses
            @if(session('success'))
                const reportForm = document.getElementById('reportForm');
                if (reportForm) {
                    reportForm.reset();
                    // Hapus preview gambar jika ada
                    const previewBox = document.querySelector('.client-preview-box');
                    if (previewBox) {
                        previewBox.remove();
                    }
                }
            @endif
        });
    </script>

    <!-- Mobile Menu Script -->
    <script>
        (function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenuPanel = document.getElementById('mobileMenuPanel');
            const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
            const mobileMenuClose = document.getElementById('mobileMenuClose');
            
            // Debug log
            console.log('Mobile Menu Toggle Button:', mobileMenuToggle);
            console.log('Button visible?', mobileMenuToggle ? window.getComputedStyle(mobileMenuToggle).display : 'not found');
            
            if (!mobileMenuToggle) {
                console.error('Mobile menu toggle button not found!');
                return;
            }
            
            function openMobileMenu() {
                console.log('Opening mobile menu');
                mobileMenuPanel.classList.add('active');
                mobileMenuOverlay.classList.add('active');
                document.body.classList.add('menu-open'); // Lock body scroll
            }
            
            function closeMobileMenu() {
                mobileMenuPanel.classList.remove('active');
                mobileMenuOverlay.classList.remove('active');
                document.body.classList.remove('menu-open'); // Restore body scroll
            }
            
            // Toggle menu
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', openMobileMenu);
            }
            
            // Close menu
            if (mobileMenuClose) {
                mobileMenuClose.addEventListener('click', closeMobileMenu);
            }
            
            // Close when clicking overlay
            if (mobileMenuOverlay) {
                mobileMenuOverlay.addEventListener('click', closeMobileMenu);
            }
            
            // Close when clicking menu links
            const mobileMenuLinks = mobileMenuPanel.querySelectorAll('a');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });
            
            // Close on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileMenuPanel.classList.contains('active')) {
                    closeMobileMenu();
                }
            });
        })();
    </script>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Map Initialization Script -->
    <script>
        // Initialize map only if the map div exists
        if (document.getElementById('map')) {
            // Default center: Indonesia (Jakarta)
            let defaultLat = -6.200000;
            let defaultLng = 106.816666;
            
            // Initialize map
            const map = L.map('map').setView([defaultLat, defaultLng], 13);
            
            // Add Google Maps tiles (Roadmap style)
            L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: '© Google Maps'
            }).addTo(map);
            
            // Marker variable
            let marker = null;
            
            // Function to get address from coordinates (Reverse Geocoding)
            async function getAddressFromCoords(lat, lng) {
                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                    const data = await response.json();
                    
                    if (data && data.display_name) {
                        return data.display_name;
                    }
                    return null;
                } catch (error) {
                    console.error('Error getting address:', error);
                    return null;
                }
            }
            
            // Function to update marker and coordinates
            async function updateLocation(lat, lng) {
                // Remove old marker if exists
                if (marker) {
                    map.removeLayer(marker);
                }
                
                // Add new marker
                marker = L.marker([lat, lng], {
                    draggable: true
                }).addTo(map);
                
                // Update hidden inputs
                document.getElementById('latitudeInput').value = lat.toFixed(8);
                document.getElementById('longitudeInput').value = lng.toFixed(8);
                
                // Update coordinate display
                document.getElementById('coordinatesDisplay').innerHTML = 
                    lat.toFixed(6) + ', ' + lng.toFixed(6) + 
                    ' <span style="color:#16a34a"><i class="fas fa-check-circle"></i> Lokasi dipilih</span>';
                
                // Get and display address
                const addressDisplay = document.getElementById('addressDisplay');
                const addressText = document.getElementById('addressText');
                const addressInput = document.getElementById('addressInput');
                
                addressText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari alamat...';
                addressDisplay.style.display = 'block';
                
                const address = await getAddressFromCoords(lat, lng);
                if (address) {
                    addressText.textContent = address;
                    addressInput.value = address;
                } else {
                    addressText.textContent = 'Alamat tidak ditemukan';
                    addressInput.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }
                
                // Make marker draggable to adjust position
                marker.on('dragend', function(e) {
                    const position = marker.getLatLng();
                    updateLocation(position.lat, position.lng);
                });
            }
            
            // Click on map to set location
            map.on('click', function(e) {
                updateLocation(e.latlng.lat, e.latlng.lng);
            });
            
            // Get My Location button
            document.getElementById('getMyLocationBtn').addEventListener('click', function() {
                const btn = this;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil lokasi...';
                btn.disabled = true;
                
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            
                            // Center map to user location
                            map.setView([lat, lng], 16);
                            
                            // Update marker
                            updateLocation(lat, lng);
                            
                            // Reset button
                            btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                            btn.disabled = false;
                            
                            // Show success notification
                            alert('Lokasi Anda berhasil ditemukan!');
                        },
                        function(error) {
                            alert('Gagal mengambil lokasi. Pastikan GPS aktif dan izin lokasi diberikan.');
                            btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                            btn.disabled = false;
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 5000,
                            maximumAge: 0
                        }
                    );
                } else {
                    alert('Browser Anda tidak mendukung geolokasi.');
                    btn.innerHTML = '<i class="fas fa-crosshairs"></i> Gunakan Lokasi Saya';
                    btn.disabled = false;
                }
            });
        }
    </script>

    <!-- Custom Category Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('categorySelect');
            const customCategoryField = document.getElementById('customCategoryField');
            const customCategoryInput = document.getElementById('customCategoryInput');
            
            if (categorySelect && customCategoryField && customCategoryInput) {
                // Function to toggle custom category field
                function toggleCustomCategoryField() {
                    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                    const categoryName = selectedOption.getAttribute('data-name');
                    
                    // Show field if "Lainnya" is selected (case insensitive)
                    if (categoryName && categoryName.toLowerCase() === 'lainnya') {
                        customCategoryField.style.display = 'block';
                        customCategoryInput.required = true;
                        
                        // Add smooth animation
                        customCategoryField.style.animation = 'fadeIn 0.3s ease';
                    } else {
                        customCategoryField.style.display = 'none';
                        customCategoryInput.required = false;
                        customCategoryInput.value = ''; // Clear value when hidden
                    }
                }
                
                // Listen for category changes
                categorySelect.addEventListener('change', toggleCustomCategoryField);
                
                // Check on page load (for old values)
                toggleCustomCategoryField();
            }
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        #customCategoryField {
            transition: all 0.3s ease;
        }
    </style>
</body>
</html>
