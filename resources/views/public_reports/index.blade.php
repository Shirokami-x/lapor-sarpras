<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Semua Laporan - SIPMAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css'])
    
    <style>
        * {
            box-sizing: border-box;
        }
        
        html, body {
            overflow-x: hidden;
            width: 100%;
            max-width: 100%;
            padding-top: 0;
            margin: 0;
        }
        
        body {
            padding-top: 70px; /* Space for fixed header */
        }
        
        .header-content nav ul { display:flex; align-items:center; gap:12px; list-style:none; padding:0; margin:0; }
        .header-content nav a { text-decoration:none; color:inherit; }
        .header-content .btn { background:transparent; border:0; cursor:pointer; padding:6px; }
        
        /* Ensure header has proper z-index stacking */
        header { 
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; 
            z-index: 50; 
            background: white; 
            box-shadow: 0 2px 10px rgba(0,0,0,.1); 
        }
        
        /* Make sure navbar doesn't clip dropdown */
        header .container,
        .header-content,
        .header-content nav,
        .header-content nav ul {
            overflow: visible !important;
        }
        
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
        
        /* Mobile Menu Styles */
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
        
        .mobile-menu-content ul li a,
        .mobile-menu-content ul li button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #374151;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: inherit;
        }
        
        .mobile-menu-content ul li a:hover,
        .mobile-menu-content ul li button:hover {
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
        
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            margin-top: 0;
            width: 12rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
            z-index: 9999;
            overflow: visible;
        }

        .profile-button {
            position: relative;
            z-index: 100;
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
            color: #374151;
            transition: background-color 0.15s;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: #f3f4f6;
        }

        .dropdown-divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 0.5rem 0;
        }
        
        .reports-section {
            padding: 60px 0;
            background: #f9fafb;
            min-height: calc(100vh - 80px);
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            width: 100%;
            overflow-x: hidden;
        }
        
        .report-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        
        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .filter-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow-x: hidden;
            max-width: 100%;
        }
        
        .form-control {
            width: 100%;
            max-width: 100%;
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        
        .btn-primary {
            background: var(--primary, #0ea5a4);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
        }
        
        .btn-primary:hover {
            background: #0d9594;
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* Responsive Mobile */
        @media (max-width: 768px) {
            header .container {
                padding: 0 12px;
            }
            
            .header-content {
                flex-wrap: wrap;
            }
            
            .header-content nav {
                display: none !important;
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
            
            .reports-section {
                padding: 20px 0;
            }
            
            .filter-card {
                padding: 16px;
            }
            
            .filter-card > form > div {
                grid-template-columns: 1fr !important;
            }
            
            .filter-card form > div:last-child {
                flex-direction: column;
            }
            
            .filter-card form > div:last-child button,
            .filter-card form > div:last-child a {
                width: 100%;
                justify-content: center;
            }
            
            .report-card {
                padding: 16px;
            }
            
            h1 {
                font-size: 1.5rem !important;
                margin-bottom: 8px !important;
            }
            
            h1 i {
                display: block;
                margin-bottom: 8px !important;
                margin-right: 0 !important;
            }
            
            section > div > div:nth-child(1) p {
                font-size: 0.95rem !important;
            }
            
            .container {
                padding: 0 12px;
            }
            
            /* Grid responsive untuk report cards */
            [style*="grid-template-columns:repeat(auto-fill,minmax(320px,1fr))"] {
                grid-template-columns: 1fr !important;
            }
        }
        
        @media (max-width: 576px) {
            h1 {
                font-size: 1.3rem !important;
            }
            
            .badge {
                font-size: 0.75rem;
                padding: 3px 8px;
            }
            
            .btn-primary, .btn-secondary {
                padding: 8px 14px;
                font-size: 0.9rem;
            }
            
            .report-card h3 {
                font-size: 1rem !important;
            }
            
            .report-card p {
                font-size: 0.9rem !important;
            }
            
            .filter-card label {
                font-size: 0.85rem !important;
            }
            
            .form-control {
                font-size: 0.9rem;
                padding: 8px 10px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 8px;
            }
            
            .reports-section {
                padding: 16px 0;
            }
            
            .filter-card,
            .report-card {
                padding: 12px;
            }
            
            h1 {
                font-size: 1.2rem !important;
            }
            
            .mobile-user-info {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Header sama seperti landing -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon"><i class="fas fa-building"></i></div>
                    <div class="logo-text">SIPMAS</div>
                </div>

                <nav>
                    <ul>
                        <li><a href="{{ route('dashboard.user') }}">Beranda</a></li>
                        <li><a href="{{ route('dashboard.user') }}#kontak">Kontak</a></li>
                        <li><a href="{{ route('public.reports.index') }}" style="font-weight:600;color:var(--primary)">Semua Laporan</a></li>

                        @auth
                            <li>
                                <div class="profile-button">
                                    <div style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                        <span style="font-weight:600">{{ auth()->user()->username ?? auth()->user()->name }}</span>
                                        <div style="width:36px;height:36px;overflow:hidden;border-radius:50%;border:2px solid #e5e7eb">
                                            <x-avatar :model="auth()->user()" size="36" />
                                        </div>
                                    </div>
                                    
                                    <div class="dropdown-menu">
                                        <a href="{{ route('my.reports.index') }}">
                                            <i class="fas fa-list mr-2"></i> Laporan Saya
                                        </a>
                                        <a href="{{ route('profile.show') }}">
                                            <i class="fas fa-history mr-2"></i> Riwayat Laporan
                                        </a>
                                        <a href="{{ route('profile.edit') }}">
                                            <i class="fas fa-user-edit mr-2"></i> Edit Profil
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form id="logoutFormPublicReports" action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button id="logoutBtnTriggerPublicReports" type="button" style="color:inherit;background:none;border:none;width:100%;cursor:pointer;text-align:left">
                                                <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endauth
                    </ul>
                </nav>
                
                <button class="mobile-menu-btn" id="mobileMenuToggle" type="button" aria-label="Menu">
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
                        <div style="font-weight:600;color:#1f2937">{{ auth()->user()->name ?? auth()->user()->username }}</div>
                        <div style="font-size:0.85rem;color:#6b7280">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            @endauth
            
            <ul>
                <li><a href="{{ route('dashboard.user') }}"><i class="fas fa-home" style="width:20px"></i> Beranda</a></li>
                <li><a href="{{ route('dashboard.user') }}#kontak"><i class="fas fa-envelope" style="width:20px"></i> Kontak</a></li>
                <li><a href="{{ route('public.reports.index') }}" style="color:var(--primary);font-weight:600"><i class="fas fa-globe" style="width:20px"></i> Semua Laporan</a></li>
                
                @auth
                    <div class="mobile-menu-divider"></div>
                    <li><a href="{{ route('my.reports.index') }}"><i class="fas fa-list-ul" style="width:20px"></i> Laporan Saya</a></li>
                    <li><a href="{{ route('profile.show') }}"><i class="fas fa-history" style="width:20px"></i> Riwayat Laporan</a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user-edit" style="width:20px"></i> Edit Profil</a></li>
                    
                    <div class="mobile-menu-divider"></div>
                    <li>
                        <form id="logoutFormMobilePublicReports" action="{{ route('logout') }}" method="POST" style="margin:0">
                            @csrf
                            <button id="logoutBtnTriggerMobilePublicReports" type="button" style="color:#dc2626">
                                <i class="fas fa-sign-out-alt" style="width:20px"></i> Keluar
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <section class="reports-section">
        <div class="container">
            <div style="text-align:center;margin-bottom:40px">
                <h1 style="font-size:2.5rem;font-weight:700;color:#1f2937;margin-bottom:12px">
                    <i class="fas fa-list-alt" style="color:var(--primary);margin-right:12px"></i>
                    Semua Laporan Publik
                </h1>
                <p style="color:#6b7280;font-size:1.1rem">Lihat dan pantau semua laporan dari pengguna lain</p>
            </div>

            <!-- Filter -->
            <div class="filter-card">
                <form method="GET" action="{{ route('public.reports.index') }}" id="filterForm">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:16px">
                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">Cari</label>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Judul atau kode..." class="form-control">
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">Kategori</label>
                            <select name="category" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">Status</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                @foreach($statuses as $value => $label)
                                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">Dari Tanggal</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                        </div>
                        
                        <div>
                            <label style="display:block;margin-bottom:6px;font-size:0.9rem;color:#374151">
                                <i class="fas fa-list"></i> Tampilkan Per Halaman
                            </label>
                            <select name="per_page" class="form-control" onchange="document.getElementById('filterForm').submit()">
                                <option value="9" {{ $perPage == 9 ? 'selected' : '' }}>9 Laporan</option>
                                <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15 Laporan</option>
                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 Laporan</option>
                                <option value="35" {{ $perPage == 35 ? 'selected' : '' }}>35 Laporan</option>
                                <option value="45" {{ $perPage == 45 ? 'selected' : '' }}>45 Laporan</option>
                            </select>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;flex-wrap:wrap">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-filter"></i> Terapkan Filter
                        </button>
                        <a href="{{ route('public.reports.index') }}" class="btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                        <div style="flex:1"></div>
                        <div style="display:flex;align-items:center;gap:8px;color:#6b7280;font-size:0.9rem">
                            <i class="fas fa-info-circle"></i>
                            <span>Menampilkan {{ $reports->firstItem() ?? 0 }} - {{ $reports->lastItem() ?? 0 }} dari {{ $reports->total() }} laporan</span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Reports Grid -->
            @if($reports->count())
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px;margin-bottom:32px">
                    @foreach($reports as $report)
                        <div class="report-card">
                            <div style="margin-bottom:16px">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px">
                                    <span class="badge" style="background:#f3f4f6;color:#374151">
                                        {{ $report->code ?? '#'.$report->id }}
                                    </span>
                                    @if($report->category)
                                        <span class="badge" style="background:#e0f2fe;color:#0369a1">
                                            {{ $report->category->name }}
                                        </span>
                                    @endif
                                </div>
                                
                                <h3 style="font-size:1.15rem;font-weight:600;color:#1f2937;margin:12px 0 8px 0">
                                    {{ $report->title }}
                                </h3>
                                
                                <p style="color:#6b7280;font-size:0.95rem;line-height:1.5;margin-bottom:16px">
                                    {{ Str::limit($report->description, 120) }}
                                </p>
                            </div>

                            <div style="border-top:1px solid #e5e7eb;padding-top:16px">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                                    <div style="display:flex;align-items:center;gap:8px;color:#9ca3af;font-size:0.9rem">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>{{ $report->created_at->format('d M Y') }}</span>
                                    </div>
                                    
                                    @php
                                        $lastStatus = $report->statuses->last();
                                        $statusText = $lastStatus ? $lastStatus->status : 'Menunggu';
                                        $statusBg = match($statusText) {
                                            'Selesai' => 'background:#d1fae5;color:#065f46',
                                            'Proses' => 'background:#dbeafe;color:#1e40af',
                                            'Ditolak' => 'background:#fee2e2;color:#991b1b',
                                            default => 'background:#fef3c7;color:#92400e',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $statusBg }}">
                                        {{ $statusText }}
                                    </span>
                                </div>
                                
                                <a href="{{ route('public.reports.show', $report->id) }}" 
                                   style="display:block;text-align:center;padding:10px;background:var(--primary);color:white;border-radius:8px;text-decoration:none;font-weight:500;transition:background 0.2s">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                {{ $reports->withQueryString()->links('vendor.pagination.custom') }}
            @else
                <div style="text-align:center;padding:80px 20px;background:white;border-radius:12px">
                    <i class="fas fa-inbox" style="font-size:5rem;color:#d1d5db;margin-bottom:20px"></i>
                    <h3 style="color:#6b7280;font-size:1.3rem;margin:0">Tidak ada laporan ditemukan</h3>
                    <p style="color:#9ca3af;margin-top:8px">Coba ubah filter pencarian Anda</p>
                </div>
            @endif
        </div>
    </section>

    <footer id="kontak" style="background:#1f2937;color:white;padding:40px 0 20px">
        <div class="container">
            <div style="text-align:center">
                <p style="margin:0;color:#9ca3af">© 2025 SIPMAS - Sistem Informasi Pengaduan Masyarakat. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="modal-overlay-logout" style="display:none">
        <div class="modal-dialog-logout">
            <div class="modal-content-logout">
                <div class="modal-header-logout">
                    <h3 style="margin:0;display:flex;align-items:center;gap:10px">
                        <i class="fas fa-sign-out-alt" style="color:#ef4444"></i>
                        Konfirmasi Logout
                    </h3>
                    <button type="button" class="modal-close-btn-logout" onclick="closeLogoutModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body-logout">
                    <p style="margin:0;font-size:15px;color:#374151">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>
                    <p style="margin:10px 0 0 0;font-size:13px;color:#6b7280">
                        Anda perlu login kembali untuk mengakses sistem.
                    </p>
                </div>
                <div class="modal-footer-logout">
                    <button type="button" class="btn-modal-secondary" onclick="closeLogoutModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" id="confirmLogoutBtn" class="btn-modal-danger">
                        <i class="fas fa-sign-out-alt"></i> Ya, Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal-overlay-logout {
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
            animation: fadeInModal 0.2s ease;
        }
        
        @keyframes fadeInModal {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-dialog-logout {
            width: 90%;
            max-width: 450px;
            animation: slideInModal 0.3s ease;
        }
        
        @keyframes slideInModal {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-content-logout {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .modal-header-logout {
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .modal-close-btn-logout {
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
        
        .modal-close-btn-logout:hover {
            background: #f3f4f6;
            color: #111;
        }
        
        .modal-body-logout {
            padding: 24px;
        }
        
        .modal-footer-logout {
            padding: 16px 24px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-modal-secondary {
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-modal-secondary:hover {
            background: #4b5563;
        }
        
        .btn-modal-danger {
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-modal-danger:hover {
            background: #b91c1c;
        }
    </style>

    <script>
        // Logout Modal Functions
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }
        
        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }
        
        // Logout Confirmation
        document.addEventListener('DOMContentLoaded', function() {
            // Desktop logout button
            const logoutBtnTrigger = document.getElementById('logoutBtnTriggerPublicReports');
            const logoutForm = document.getElementById('logoutFormPublicReports');
            
            if (logoutBtnTrigger) {
                logoutBtnTrigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    openLogoutModal();
                });
            }
            
            // Mobile logout button
            const logoutBtnTriggerMobile = document.getElementById('logoutBtnTriggerMobilePublicReports');
            const logoutFormMobile = document.getElementById('logoutFormMobilePublicReports');
            
            if (logoutBtnTriggerMobile) {
                logoutBtnTriggerMobile.addEventListener('click', function(e) {
                    e.preventDefault();
                    openLogoutModal();
                });
            }
            
            // Confirm logout button
            const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
            
            if (confirmLogoutBtn) {
                confirmLogoutBtn.addEventListener('click', function() {
                    // Refresh CSRF token before submit
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    
                    // Try desktop form first
                    if (logoutForm) {
                        const csrfInput = logoutForm.querySelector('input[name="_token"]');
                        if (csrfInput && csrfMeta) {
                            csrfInput.value = csrfMeta.getAttribute('content');
                        }
                        logoutForm.submit();
                    } 
                    // Fallback to mobile form
                    else if (logoutFormMobile) {
                        const csrfInput = logoutFormMobile.querySelector('input[name="_token"]');
                        if (csrfInput && csrfMeta) {
                            csrfInput.value = csrfMeta.getAttribute('content');
                        }
                        logoutFormMobile.submit();
                    }
                });
            }
            
            // Close modal when clicking outside
            const logoutModal = document.getElementById('logoutModal');
            if (logoutModal) {
                logoutModal.addEventListener('click', function(e) {
                    if (e.target === logoutModal) {
                        closeLogoutModal();
                    }
                });
            }
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('logoutModal');
                    if (modal && modal.style.display === 'flex') {
                        closeLogoutModal();
                    }
                }
            });
        });
        
        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuPanel = document.getElementById('mobileMenuPanel');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        
        function openMobileMenu() {
            if (mobileMenuPanel && mobileMenuOverlay) {
                mobileMenuPanel.classList.add('active');
                mobileMenuOverlay.classList.add('active');
            }
        }
        
        function closeMobileMenu() {
            if (mobileMenuPanel && mobileMenuOverlay) {
                mobileMenuPanel.classList.remove('active');
                mobileMenuOverlay.classList.remove('active');
            }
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