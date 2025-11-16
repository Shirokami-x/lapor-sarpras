<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIPMAS' }}</title>

    @yield('head')

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Bootstrap (digunakan oleh view admin users) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- Vite asset project (opsional) --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        /* Global: Hilangkan horizontal scroll HANYA di html/body */
        * {
            box-sizing: border-box;
        }
        
        html {
            overflow-x: hidden;
            overflow-y: scroll;
            width: 100%;
        }
        
        body {
            overflow-x: hidden;
            overflow-y: auto;
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
        }
        
        /* Semua container dibatasi width, tidak overflow horizontal */
        .container-app, main, .layout-grid, .card-app {
            max-width: 100%;
        }
        
        body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial}
        
        /* Container dibatasi width tapi tidak overflow hidden */
        .container-app{
            max-width: 1140px;
            margin: 0 auto;
            padding: 32px 24px;
            width: 100%;
        }
        
        header .header-row{
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 0;
            max-width: 100%;
            padding: 0;
        }
        .brand{
            display: flex;
            gap: 12px;
            align-items: center;
            flex: 1;
            min-width: 0;
        }
        .brand .logo-icon{
            background: var(--primary,#0ea5a4);
            color: #fff;
            padding: 10px;
            border-radius: 8px;
            font-size: 1.1rem;
        }
        .brand .page-title {
            font-size: 1.2rem;
            margin: 0;
        }
        .brand .muted {
            font-size: 0.85rem;
            margin-top: 2px;
        }
        .card-app{
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            max-width: 100%;
        }
        table.table-app{
            width: 100%;
            border-collapse: collapse;
        }
        table.table-app th, table.table-app td{
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
            vertical-align: middle;
        }
        table.table-app th{
            background: #fafafa;
            font-weight: 600;
            font-size: 0.9rem;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.table-app tbody tr:hover{
            background: #f8fafc;
        }
        .btn{
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn:hover{
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .btn-primary{
            background: var(--primary,#0ea5a4)!important;
            color: #fff;
        }
        .btn-primary:hover{
            background: #0d9594!important;
        }
        .btn-danger{
            background: #ef4444!important;
            color: #fff;
        }
        .btn-warning{
            background: #f59e0b!important;
            color: #111;
        }
        .btn-secondary{
            background: #e5e7eb!important;
            color: #111;
        }
        .btn-info{
            background: #22c1d6!important;
            color: #111;
        }
        .muted{color:#6b7280;font-size:.95rem}
        .small-muted{font-size:.85rem;color:#6b7280}
        .actions a{margin-left:6px;text-decoration:none}
        .badge{display:inline-block;padding:4px 8px;border-radius:999px;font-size:.8rem;background:#f1f5f9;color:#374151}
        .page-title{margin:0}
        /* Sidebar layout - tidak overflow - DIPERLEBAR */
        .layout-grid{
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 28px;
            align-items: start;
            max-width: 100%;
            width: 100%;
        }
        .sidebar{
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 12px;
            padding: 16px;
            height: auto;
            position: sticky;
            top: 20px;
            align-self: start;
            min-width: 0;
            max-width: 100%;
        }
        .sidebar .nav{
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .sidebar .nav li{
            margin: 4px 0;
        }
        .sidebar .nav a{
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #111;
            text-decoration: none;
            border: 1px solid transparent;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .sidebar .nav a:hover{
            background: #f8fafc;
            border-color: #eef2f7;
            transform: translateX(2px);
        }
        .sidebar .nav a.active{
            background: var(--primary,#0ea5a4);
            color: #fff;
            box-shadow: 0 2px 6px rgba(14,165,164,0.3);
        }
        .sidebar .nav a i {
            width: 20px;
            text-align: center;
        }
        
        /* Mobile Sidebar Toggle */
        .mobile-sidebar-toggle{
            display:none;
            position:fixed;
            bottom:20px;
            right:20px;
            width:56px;
            height:56px;
            border-radius:50%;
            background:#0ea5a4 !important;
            color:white !important;
            border:none !important;
            box-shadow:0 4px 12px rgba(0,0,0,0.15) !important;
            cursor:pointer;
            z-index:1001 !important;
            font-size:20px;
            transition:transform 0.2s;
        }
        .mobile-sidebar-toggle:hover{transform:scale(1.1)}
        .mobile-sidebar-toggle:active{transform:scale(0.95)}
        
        /* Mobile Hamburger in Header */
        .mobile-sidebar-toggle-header {
            display: none;
            background: var(--primary, #0ea5a4);
            border: none;
            font-size: 20px;
            color: white;
            cursor: pointer;
            padding: 10px 12px;
            border-radius: 8px;
            transition: all 0.2s;
            margin-right: 12px;
        }
        .mobile-sidebar-toggle-header:hover {
            background: #0d9594;
            transform: scale(1.05);
        }
        .mobile-sidebar-toggle-header:active {
            background: #0c8483;
            transform: scale(0.98);
        }
        
        /* Mobile Sidebar Overlay */
        .mobile-sidebar-overlay{
            display:none;
            position:fixed;
            top:0;
            left:0;
            right:0;
            bottom:0;
            background:rgba(0,0,0,0.5);
            z-index:998;
            opacity:0;
            transition:opacity 0.3s;
        }
        .mobile-sidebar-overlay.active{
            display:block;
            opacity:1;
        }
        
        /* Mobile Sidebar Panel */
        .sidebar.mobile-active{
            display:block !important;
            left:0 !important;
        }
        
        .sidebar-mobile-header{
            display:none;
            padding:16px;
            border-bottom:1px solid #e6e6e6;
            margin:-12px -12px 12px -12px;
        }
        .sidebar-mobile-close{
            background:none;
            border:none;
            font-size:24px;
            cursor:pointer;
            color:#6b7280;
            padding:4px;
        }
        
        /* Prevent main content from shifting */
        .layout-grid {
            position: relative;
        }
        
        /* Main content area - tidak ada scroll horizontal */
        main{
            min-width:0;
            width:100%;
            max-width:100%;
            position:relative;
            z-index:1;
        }
        main > *{max-width:100%}
        
        /* Tabel responsive - bungkus tabel dengan div scroll */
        .table-responsive, div[style*="overflow-x:auto"]{overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:100%}
        table.table-app{min-width:800px}
        
        /* Profile avatar & dropdown - UKURAN NORMAL */
        .profile-avatar{
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            position: relative;
            z-index: 999999 !important;
        }
        .profile-avatar:hover{
            transform: scale(1.05);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .profile-dropdown{
            position: relative;
            display: inline-block;
            z-index: 999999 !important;
        }
        .profile-dropdown-content{
            display: none;
            position: fixed !important;
            right: 24px !important;
            top: 62px !important;
            background: #fff !important;
            min-width: 260px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2) !important;
            border-radius: 10px;
            z-index: 999999 !important;
            border: 1px solid #e6e6e6;
            padding: 12px;
        }
        .profile-dropdown.active .profile-dropdown-content{
            display: block !important;
        }
        .profile-dropdown-content .user-info{
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 8px;
        }
        .profile-dropdown-content .user-info h4{
            margin: 0 0 6px 0;
            font-size: 1.05rem;
        }
        .profile-dropdown-content .dropdown-link{
            display: block;
            padding: 12px 14px;
            border-radius: 8px;
            color: #111;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }
        .profile-dropdown-content .dropdown-link:hover{
            background: #f8fafc;
            transform: translateX(2px);
        }
        .profile-dropdown-content .dropdown-link i{
            width: 24px;
            text-align: center;
        }
        
        /* Header di bawah dropdown - UKURAN NORMAL */
        header {
            position: relative;
            z-index: 100 !important;
            background: #fff;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e6e6e6;
        }
        
        .header-row {
            position: relative;
            z-index: 100 !important;
        }
        
        /* SEMUA elemen lain HARUS di bawah dropdown */
        .card-app,
        #filterSection,
        .filter-section,
        form,
        #filterForm,
        #advancedFilterReports,
        main,
        main > *,
        .stats-grid,
        .stat-card,
        .table-responsive,
        div[class*="card"],
        div[id*="filter"] {
            position: relative !important;
            z-index: 1 !important;
        }
        
        /* Container utama */
        .container-app {
            position: relative;
            z-index: auto;
        }
        
        /* Responsive layout untuk mobile */
        @media (max-width: 1024px) {
            .container-app{
                max-width: 100%;
                padding: 24px 20px;
            }
            .layout-grid{
                gap: 20px;
                grid-template-columns: 220px 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .container-app{
                padding: 16px;
            }
            .layout-grid{
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .sidebar{
                display:none;
                position:fixed;
                left:-100%;
                top:0;
                bottom:0;
                width:280px;
                max-width:85%;
                z-index:999;
                transition:left 0.3s ease;
            }
            .sidebar-mobile-header{display:flex;justify-content:space-between;align-items:center}
            .mobile-sidebar-toggle{
                display:none !important;
            }
            .mobile-sidebar-toggle-header{
                display:flex !important;
            }
            header {
                padding: 16px 18px;
                margin-bottom: 16px;
            }
            header .header-row{
                gap: 10px;
            }
            .brand .page-title {
                font-size: 1.15rem !important;
            }
            .brand .muted {
                font-size: 0.75rem !important;
            }
            .brand .logo-icon {
                padding: 10px;
                font-size: 1rem;
            }
            .profile-avatar {
                width: 38px;
                height: 38px;
            }
            .profile-dropdown-content {
                right: 16px !important;
                top: 65px !important;
                min-width: 240px;
            }
            table.table-app{min-width:600px;font-size:0.9rem}
            table.table-app th, table.table-app td{padding:8px}
        }
        
        @media (max-width: 480px) {
            .container-app{
                padding: 12px 10px;
                width: 100%;
            }
            header {
                padding: 14px 16px;
            }
            .card-app{
                padding: 16px;
            }
            table.table-app{
                min-width: auto;
                font-size: 0.85rem;
            }
            .stat-card{
                padding: 14px;
            }
            .btn{
                padding: 8px 12px;
                font-size: 0.9rem;
            }
            .brand .page-title {
                font-size: 1rem !important;
            }
            .brand .muted {
                font-size: 0.7rem !important;
            }
        }
        
        /* Fix untuk form dan input yang melebihi lebar */
        input[type="text"], input[type="email"], input[type="password"], input[type="date"],
        select, textarea, .form-control, .search-input {
            max-width: 100%;
            width: 100%;
            box-sizing: border-box;
        }
        
        /* Grid dan flex - batasi width agar tidak overflow */
        .stats-grid {
            max-width: 100%;
            width: 100%;
        }
        
        div[style*="display:grid"] {
            max-width: 100% !important;
        }
        
        div[style*="display:flex"] {
            max-width: 100%;
            flex-wrap: wrap;
        }
        
        /* Canvas chart responsive */
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }
        
        /* Semua container dibatasi width */
        .container-app, main, .layout-grid, .card-app {
            max-width: 100%;
        }
        
        /* Tabel wrapper harus scroll sendiri */
        div[style*="overflow-x:auto"], .table-responsive {
            max-width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Pastikan tabel tidak memaksa parent overflow */
        table.table-app {
            max-width: none; /* Biarkan tabel lebar tapi di dalam scroll container */
        }
        
        /* Action buttons dalam tabel jangan wrap jika tidak perlu */
        .actions {
            white-space: nowrap;
        }
        
        /* Width fix untuk semua elemen agar tidak overflow horizontal */
        img, video, iframe, table {
            max-width: 100%;
        }
        
        /* Tabel dibungkus scroll container, tidak memaksa parent overflow */
        .table-responsive, div[style*="overflow-x:auto"] {
            width: 100%;
            max-width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>
<body>
    @php
        $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
        $isPetugas = auth()->check() && auth()->user()->hasRole('petugas');
    @endphp
    
    <div class="container-app">
        <header>
            <div class="header-row">
                <!-- Mobile Menu Toggle Button - paling kiri -->
                <button class="mobile-sidebar-toggle-header" id="mobileSidebarToggle" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="brand">
                    <div class="logo-icon"><i class="fas fa-cog"></i></div>
                    <div>
                        <h2 class="page-title">{{ $isAdmin ? 'Admin Panel' : ($isPetugas ? 'Petugas Panel' : 'Panel') }}</h2>
                        <div class="muted">Sistem Informasi Pengaduan Masyarakat</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:12px">
                    @auth
                        <div class="profile-dropdown" id="profileDropdown">
                            {{-- Avatar as accessible button so keyboard users can open dropdown --}}
                            @php($resident = auth()->user()->resident ?? null)
                            <button type="button" id="profileAvatarBtn" class="profile-avatar" aria-haspopup="true" aria-controls="profileDropdownContent" aria-expanded="false">
                                <x-avatar :model="$resident ?? auth()->user()" size="40" class="" />
                            </button>
                            <div id="profileDropdownContent" class="profile-dropdown-content" role="menu" aria-labelledby="profileAvatarBtn">
                                <div class="user-info">
                                    <h4>{{ auth()->user()->username ?? auth()->user()->name ?? 'Pengguna' }}</h4>
                                    <div class="small-muted">{{ auth()->user()->email }}</div>
                                    <div style="margin-top:8px">
                                        <x-avatar :model="$resident ?? auth()->user()" size="56" />
                                    </div>
                                    @if(auth()->user()->roles && auth()->user()->roles->count())
                                        <div style="margin-top:6px">
                                            @foreach(auth()->user()->roles as $role)
                                                <span class="badge" style="background:#e0e7ff;color:#3730a3;font-size:0.7rem;margin-right:4px">{{ ucfirst($role->name) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                @if(!$isAdmin && !$isPetugas)
                                    {{-- Dropdown untuk pengguna biasa - menu navigasi + logout --}}
                                    <a href="{{ route('my.reports.index') }}" class="dropdown-link"><i class="fas fa-list"></i> Laporan Saya</a>
                                    <a href="{{ route('profile.show') }}" class="dropdown-link"><i class="fas fa-clock-rotate-left"></i> Riwayat Laporan</a>
                                    <a href="{{ route('profile.edit') }}" class="dropdown-link"><i class="fas fa-user-edit"></i> Edit Profil</a>
                                    <div style="border-top:1px solid #e5e7eb;margin:8px 0"></div>
                                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="margin:0">
                                @else
                                    {{-- Menu untuk admin/petugas --}}
                                    <a href="{{ route('profile.show') }}" class="dropdown-link"><i class="fas fa-user"></i> Profil Saya</a>
                                    <a href="{{ route('profile.edit') }}" class="dropdown-link"><i class="fas fa-edit"></i> Edit Profil</a>
                                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="margin:0">
                                @endif
                                    @csrf
                                    <button id="logoutBtnTrigger" type="button" class="dropdown-link" style="width:100%;text-align:left;background:none;border:0;cursor:pointer;font-family:inherit;font-size:inherit">
                                        <i class="fas fa-right-from-bracket"></i> Keluar
                                    </button>
                                    {{-- Fallback untuk pengguna tanpa JavaScript: tampilkan tombol submit biasa (tanpa modal) --}}
                                    <noscript>
                                        <button type="submit" class="dropdown-link" style="width:100%;text-align:left;background:none;border:0;cursor:pointer;font-family:inherit;font-size:inherit">
                                            <i class="fas fa-right-from-bracket"></i> Keluar
                                        </button>
                                    </noscript>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </header>

        <div class="layout-grid">
            @if($isAdmin || $isPetugas)
                {{-- Sidebar khusus untuk Admin dan Petugas --}}
                <x-admin-sidebar />
            @else
                {{-- Sidebar untuk User biasa --}}
                <aside class="sidebar" id="userSidebar">
                    <div class="sidebar-mobile-header">
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="background:var(--primary,#0ea5a4);color:white;padding:8px;border-radius:8px">
                                <i class="fas fa-building"></i>
                            </div>
                            <span style="font-weight:600;font-size:1.1rem">Menu</span>
                        </div>
                        <button class="sidebar-mobile-close" id="closeSidebarBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <ul class="nav">
                        <li>
                            @if($isAdmin)
                                <a href="{{ route('dashboard.admin') }}" class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                                    <i class="fas fa-gauge"></i> Dashboard
                                </a>
                            @elseif($isPetugas)
                                <a href="{{ route('dashboard.petugas') }}" class="{{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">
                                    <i class="fas fa-gauge"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('dashboard.user') }}" class="{{ request()->routeIs('dashboard.user') ? 'active' : '' }}">
                                    <i class="fas fa-gauge"></i> Dashboard
                                </a>
                            @endif
                        </li>
                        @auth
                            <li>
                                <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                    <i class="fas fa-user-circle"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('my.reports.index') }}" class="{{ request()->routeIs('my.reports.*') ? 'active' : '' }}">
                                    <i class="fas fa-file-alt"></i> Laporan Saya
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('public.reports.index') }}" class="{{ request()->routeIs('public.reports.*') ? 'active' : '' }}">
                                    <i class="fas fa-globe"></i> Semua Laporan
                                </a>
                            </li>
                        @endauth
                    </ul>
                </aside>
            @endif
            
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="modal-overlay" style="display:none">
        <div class="modal-dialog-custom">
            <div class="modal-content-custom">
                <div class="modal-header-custom">
                    <h3 style="margin:0;display:flex;align-items:center;gap:10px">
                        <i class="fas fa-sign-out-alt" style="color:#ef4444"></i>
                        Konfirmasi Logout
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeLogoutModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body-custom">
                    <p style="margin:0;font-size:15px;color:#374151">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>
                    <p style="margin:10px 0 0 0;font-size:13px;color:#6b7280">
                        Anda perlu login kembali untuk mengakses sistem.
                    </p>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn btn-secondary" onclick="closeLogoutModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" id="confirmLogoutBtn" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Ya, Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-dialog-custom {
            width: 90%;
            max-width: 450px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-content-custom {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .modal-header-custom {
            padding: 20px 24px;
            border-bottom: 1px solid #e6e6e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .modal-close-btn {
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
        
        .modal-close-btn:hover {
            background: #f3f4f6;
            color: #111;
        }
        
        .modal-body-custom {
            padding: 24px;
        }
        
        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafa;
            border-top: 1px solid #e6e6e6;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
    </style>

    <script>
        // ===== PROFILE DROPDOWN FUNCTIONS =====
        function toggleProfileDropdown(open) {
            const dropdown = document.getElementById('profileDropdown');
            const btn = document.getElementById('profileAvatarBtn');
            if (!dropdown) return;
            const willOpen = typeof open === 'boolean' ? open : !dropdown.classList.contains('active');
            dropdown.classList.toggle('active', willOpen);
            if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const btn = document.getElementById('profileAvatarBtn');
            if (dropdown && !dropdown.contains(e.target) && btn && !btn.contains(e.target)) {
                toggleProfileDropdown(false);
            }
        });

        // ===== LOGOUT MODAL FUNCTIONS =====
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                console.log('Logout modal opened'); // Debug
            }
        }
        
        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
                console.log('Logout modal closed'); // Debug
            }
        }
        
        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('logoutModal');
            if (modal && e.target === modal) {
                closeLogoutModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('logoutModal');
                if (modal && modal.style.display === 'flex') {
                    closeLogoutModal();
                }
            }
        });
        
        // ===== INITIALIZE ON DOM READY =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing...'); // Debug
            
            // Keyboard support for avatar button (Enter or Space toggles)
            const avatarBtn = document.getElementById('profileAvatarBtn');
            if (avatarBtn) {
                avatarBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleProfileDropdown();
                });
                avatarBtn.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleProfileDropdown();
                    }
                });
            }
            
            // Logout button trigger - PENTING: Prevent default form submit
            const logoutBtn = document.getElementById('logoutBtnTrigger');
            if (logoutBtn) {
                console.log('Logout button found, attaching event...'); // Debug
                
                // Remove any existing event listeners by cloning
                const newLogoutBtn = logoutBtn.cloneNode(true);
                logoutBtn.parentNode.replaceChild(newLogoutBtn, logoutBtn);
                
                // Add new event listener
                newLogoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Logout button clicked!'); // Debug
                    openLogoutModal();
                    return false;
                });
            } else {
                console.log('Logout button NOT found!'); // Debug
            }

            // Confirm button submits the logout form
            const confirmBtn = document.getElementById('confirmLogoutBtn');
            if (confirmBtn) {
                console.log('Confirm button found'); // Debug
                confirmBtn.addEventListener('click', async function(e) {
                    e.preventDefault(); // Prevent any default behavior
                    console.log('Confirm logout clicked, submitting form...'); // Debug
                    
                    const form = document.getElementById('logoutForm');
                    if (form) {
                        try {
                            // Fetch fresh CSRF token dari server
                            const response = await fetch('{{ route("login") }}', {
                                method: 'HEAD',
                                credentials: 'same-origin'
                            });
                            
                            // Ambil token dari cookie atau meta tag
                            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                            
                            // Pastikan CSRF token ada dan valid
                            let csrfInput = form.querySelector('input[name="_token"]');
                            
                            // Jika input CSRF tidak ada, buat baru
                            if (!csrfInput) {
                                csrfInput = document.createElement('input');
                                csrfInput.type = 'hidden';
                                csrfInput.name = '_token';
                                form.appendChild(csrfInput);
                            }
                            
                            // Set token dari meta tag
                            if (csrfMeta) {
                                csrfInput.value = csrfMeta.getAttribute('content');
                                console.log('CSRF token set:', csrfInput.value.substring(0, 10) + '...');
                            }
                            
                            // Submit form
                            form.submit();
                        } catch (error) {
                            console.error('Error refreshing CSRF:', error);
                            // Submit anyway
                            form.submit();
                        }
                    } else {
                        console.error('Logout form NOT found!'); // Debug
                        // Fallback: buat form baru dan submit
                        const newForm = document.createElement('form');
                        newForm.method = 'POST';
                        newForm.action = '{{ route("logout") }}';
                        
                        const tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        
                        newForm.appendChild(tokenInput);
                        document.body.appendChild(newForm);
                        newForm.submit();
                    }
                });
            }
        });
    </script>

    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-sidebar-overlay" id="mobileSidebarOverlay"></div>

    <script>
        // Mobile Sidebar Toggle Script
        (function() {
            // Support both user and admin sidebar
            const sidebar = document.getElementById('userSidebar') || document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('mobileSidebarToggle');
            const closeBtn = document.getElementById('closeSidebarBtn') || document.getElementById('closeAdminSidebarBtn');
            const overlay = document.getElementById('mobileSidebarOverlay');
            
            if (!sidebar) {
                console.error('Sidebar not found');
                return;
            }
            
            if (!toggleBtn) {
                console.error('Toggle button not found');
                return;
            }
            
            console.log('Mobile sidebar initialized');
            
            function openSidebar() {
                sidebar.classList.add('mobile-active');
                sidebar.style.display = 'block';
                if (overlay) overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                console.log('Sidebar opened');
            }
            
            function closeSidebar() {
                sidebar.classList.remove('mobile-active');
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
                setTimeout(() => {
                    if (!sidebar.classList.contains('mobile-active')) {
                        if (window.innerWidth <= 768) {
                            sidebar.style.display = 'none';
                        }
                    }
                }, 300);
                console.log('Sidebar closed');
            }
            
            toggleBtn.addEventListener('click', openSidebar);
            
            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }
            
            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }
            
            // Close on menu link click (mobile only)
            const menuLinks = sidebar.querySelectorAll('.nav a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });
            
            // Close on ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('mobile-active')) {
                    closeSidebar();
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    sidebar.style.display = '';
                    sidebar.classList.remove('mobile-active');
                    if (overlay) overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        })();
    </script>
</body>
</html>
