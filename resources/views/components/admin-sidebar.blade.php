{{-- resources/views/components/admin-sidebar.blade.php --}}
@php
    $isAdmin = auth()->check() && auth()->user()->hasRole(['admin', 'super_admin']);
    $isSuperAdmin = auth()->check() && auth()->user()->hasRole('super_admin');
    $isPetugas = auth()->check() && auth()->user()->hasRole('petugas');
@endphp

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-mobile-header">
        <div style="display:flex;align-items:center;gap:10px">
            <div style="background:var(--primary,#0ea5a4);color:white;padding:8px;border-radius:8px">
                <i class="fas fa-user-shield"></i>
            </div>
            <span style="font-weight:600;font-size:1.1rem">
                @if($isSuperAdmin)
                    Super Admin
                @elseif($isAdmin)
                    Admin
                @else
                    Petugas
                @endif
            </span>
        </div>
        <button class="sidebar-mobile-close" id="closeAdminSidebarBtn">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <ul class="nav">
        {{-- Dashboard --}}
        <li>
            @if($isAdmin)
                <a href="{{ route('dashboard.admin') }}" class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                    <i class="fas fa-gauge"></i> Dashboard
                </a>
            @elseif($isPetugas)
                <a href="{{ route('dashboard.petugas') }}" class="{{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">
                    <i class="fas fa-gauge"></i> Dashboard
                </a>
            @endif
        </li>

        {{-- Manajemen Pengaduan --}}
        @if($isAdmin || $isPetugas)
            <li>
                <a href="{{ route('admin.pengaduan.index') }}" class="{{ request()->routeIs('admin.pengaduan.*') || request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Manajemen Pengaduan
                </a>
            </li>
        @endif

        {{-- Manajemen Kategori --}}
        @if($isAdmin || $isPetugas)
            <li>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Manajemen Kategori
                </a>
            </li>
        @endif

        {{-- Manajemen User (Admin Only) --}}
        @if($isAdmin)
            <li>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Manajemen User
                </a>
            </li>
        @endif

        {{-- Manajemen Petugas (Admin Only) --}}
        @if($isAdmin)
            <li>
                <a href="{{ route('admin.petugas.index') }}" class="{{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i> Manajemen Petugas
                </a>
            </li>
        @endif

        {{-- Manajemen Instansi (Admin Only) --}}
        @if($isAdmin)
            <li>
                <a href="{{ route('admin.institutions.index') }}" class="{{ request()->routeIs('admin.institutions.*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i> Manajemen Instansi
                </a>
            </li>
        @endif

        {{-- Divider --}}
        <li style="margin:12px 0; border-top:1px solid #e6e6e6"></li>

        {{-- Laporan & Statistik --}}
        @if($isAdmin || $isPetugas)
            <li>
                <a href="{{ route('statistics.index') }}" class="{{ request()->routeIs('statistics.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Laporan & Statistik
                </a>
            </li>
        @endif

        {{-- Divider --}}
        <li style="margin:12px 0; border-top:1px solid #e6e6e6"></li>

        {{-- Profil Saya --}}
        @auth
            <li>
                <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i> Profil Saya
                </a>
            </li>
        @endauth
    </ul>
</aside>
