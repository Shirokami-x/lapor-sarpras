<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login - SIPMAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        body { font-family:'Poppins',sans-serif; background:#f7fafc; color:#111827; }
        .auth-wrapper { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:36px; }
        .card { width:100%; max-width:920px; display:grid; grid-template-columns:1fr 1fr; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(2,6,23,0.06); overflow:hidden; }
        .left { padding:36px; background:linear-gradient(180deg,#0ea5a4 0%,#06b6d4 100%); color:#fff; display:flex; flex-direction:column; gap:12px; justify-content:center; }
        .right { padding:36px; }
        .form-control { width:100%; padding:10px 12px; border:1px solid #e6e6e6; border-radius:8px; font-size:14px; }
        .form-control:focus { outline:none; border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(125,211,252,0.12); }
        .btn { padding:10px 14px; border:0; border-radius:8px; cursor:pointer; }
        .btn-primary { background:var(--primary,#0ea5a4); color:#fff; }
        .small { font-size:13px; color:#6b7280; }
        .errors { background:#fff1f2;border:1px solid #fecaca;color:#7f1d1d;padding:10px;border-radius:8px;margin-bottom:12px; }
        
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
        
        @media (max-width:800px) { .card { grid-template-columns:1fr; } .left { text-align:center; } }
        @media (max-width:768px) {
            header nav { display:none !important; }
            .mobile-menu-btn { display:block !important; }
        }
        @media (max-width:576px) { 
            .auth-wrapper { padding:20px 12px; }
            .card { box-shadow:0 4px 12px rgba(0,0,0,0.08); }
            .left { padding:24px; }
            .right { padding:24px; }
            h2 { font-size:1.5rem; }
            header { padding:10px 16px; }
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
                <a href="{{ route('register') }}" style="text-decoration:none;color:inherit">Register</a>
            </nav>
            <button class="mobile-menu-btn" id="mobileMenuToggle" type="button" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="card" role="main" aria-labelledby="login-title">
            <div class="left" aria-hidden="true">
                <h2 id="login-title">Selamat datang kembali</h2>
                <p>Masuk untuk mengelola atau membuat pengaduan dengan cepat dan aman.</p>
                <div style="margin-top:8px;font-size:13px;opacity:.95">
                    <div><i class="fas fa-check-circle"></i> Pantau status laporan</div>
                    <div><i class="fas fa-lock" style="margin-left:6px"></i> Data aman & terenkripsi</div>
                </div>
            </div>

            <div class="right">
                <h3 style="margin:0 0 10px 0">Login</h3>

                @if(session('success'))
                    <div class="" style="background:#ecfdf5;border:1px solid #bbf7d0;padding:10px;border-radius:8px;margin-bottom:10px;color:#065f46">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('errors') && session('errors')->any())
                    <div class="errors" role="alert">
                        <ul style="margin:0;padding-left:18px">
                            @foreach(session('errors')->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST" style="margin-top:8px">
                    @csrf

                    <div style="margin-bottom:10px">
                        <label class="small">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div style="margin-bottom:10px">
                        <label class="small">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                        <label style="display:flex;align-items:center;gap:8px" class="small">
                            <input type="checkbox" name="remember" value="1"> Ingat saya
                        </label>
                        <div style="margin-left:auto">
                            <a href="{{ route('password.request') }}" class="small" style="text-decoration:none;color:var(--primary,#0ea5a4)">Lupa password?</a>
                        </div>
                    </div>

                    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between">
                        <button type="submit" class="btn btn-primary">Masuk</button>
                        <div class="small" style="flex:1;margin-left:12px">
                            Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary,#0ea5a4);font-weight:500;text-decoration:none">Daftar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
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
                <li><a href="{{ route('register') }}"><i class="fas fa-user-plus" style="width:20px"></i> Register</a></li>
            </ul>
        </div>
    </div>
    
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
