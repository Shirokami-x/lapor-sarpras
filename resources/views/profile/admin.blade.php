@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Profil Admin / Petugas</h3>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Profil</a>
        </div>

        <div style="display:flex;align-items:center;gap:20px;margin-bottom:20px">
            <div class="profile-avatar-large" style="width:100px;height:100px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2.5rem;font-weight:700;box-shadow:0 4px 6px rgba(0,0,0,0.1)">
                <x-avatar :model="$user" size="100" />
            </div>
            <div>
                <h2 style="margin:0 0 4px 0">{{ $user->username ?? $user->name ?? 'Pengguna' }}</h2>
                <div class="small-muted">{{ $user->email }}</div>
                @if($user->roles && $user->roles->count())
                    <div style="margin-top:6px">
                        @foreach($user->roles as $role)
                            <span class="badge" style="background:#e0e7ff;color:#3730a3;margin-right:4px">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="row" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
            <div class="card-app" style="padding:12px;text-align:center">
                <div class="small-muted">Total Laporan</div>
                <div style="font-size:1.8rem;font-weight:700;color:#0ea5a4;margin-top:4px">{{ $counts['reports'] ?? 0 }}</div>
            </div>
            <div class="card-app" style="padding:12px;text-align:center">
                <div class="small-muted">Total Pengguna</div>
                <div style="font-size:1.8rem;font-weight:700;color:#10b981;margin-top:4px">{{ $counts['users'] ?? 0 }}</div>
            </div>
            <div class="card-app" style="padding:12px;text-align:center">
                <div class="small-muted">Kategori</div>
                <div style="font-size:1.8rem;font-weight:700;color:#f59e0b;margin-top:4px">{{ $counts['categories'] ?? 0 }}</div>
            </div>
        </div>

        <div style="margin-top:18px">
            <h4 style="margin:0 0 12px 0">Tautan Cepat</h4>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('dashboard.admin') }}" class="btn btn-primary">Dashboard</a>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">Manajemen Pengaduan</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Manajemen Pengguna</a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Manajemen Kategori</a>
            </div>
        </div>

    </div>
@endsection
