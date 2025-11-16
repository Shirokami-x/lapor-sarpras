@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h3 class="page-title" style="margin:0">Detail Pengguna</h3>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="background:#d1fae5;border:1px solid #10b981;color:#065f46;padding:12px;border-radius:8px;margin-bottom:16px">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card-app" style="background:#f9fafb;padding:20px">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
                {{-- Kolom Kiri --}}
                <div>
                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">ID Pengguna</div>
                        <div style="font-weight:500">#{{ $user->id }}</div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Nama Lengkap</div>
                        <div style="font-weight:500">{{ $user->name }}</div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Username</div>
                        <div style="font-weight:500">{{ $user->username ?? '-' }}</div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Email</div>
                        <div style="font-weight:500">
                            {{ $user->email }}
                            @if($user->email_verified_at)
                                <span class="badge" style="background:#10b981;color:white;font-size:0.75rem;margin-left:8px">
                                    <i class="fas fa-check-circle"></i> Terverifikasi
                                </span>
                            @else
                                <span class="badge" style="background:#f59e0b;color:white;font-size:0.75rem;margin-left:8px">
                                    <i class="fas fa-exclamation-triangle"></i> Belum Terverifikasi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Nomor Telepon</div>
                        <div style="font-weight:500">{{ $user->phone ?? '-' }}</div>
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div>
                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Alamat</div>
                        <div style="font-weight:500;line-height:1.6">{{ $user->address ?? '-' }}</div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Role / Peran</div>
                        <div>
                            @if($user->getRoleNames()->count() > 0)
                                @foreach($user->getRoleNames() as $role)
                                    @if($role === 'admin')
                                        <span class="badge" style="background:#dc2626;color:white;font-size:0.85rem;padding:6px 12px">
                                            <i class="fas fa-user-shield"></i> Admin
                                        </span>
                                    @elseif($role === 'petugas')
                                        <span class="badge" style="background:#0ea5a4;color:white;font-size:0.85rem;padding:6px 12px">
                                            <i class="fas fa-user-tie"></i> Petugas
                                        </span>
                                    @else
                                        <span class="badge" style="background:#6b7280;color:white;font-size:0.85rem;padding:6px 12px">
                                            <i class="fas fa-user"></i> {{ ucfirst($role) }}
                                        </span>
                                    @endif
                                @endforeach
                            @else
                                <span class="muted">-</span>
                            @endif
                        </div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Tanggal Terdaftar</div>
                        <div style="font-weight:500">
                            <i class="fas fa-calendar"></i> {{ optional($user->created_at)->format('d M Y') }}
                            <span class="muted" style="margin-left:8px">{{ optional($user->created_at)->format('H:i') }}</span>
                        </div>
                    </div>

                    <div style="margin-bottom:16px">
                        <div class="small-muted" style="margin-bottom:4px">Terakhir Diperbarui</div>
                        <div style="font-weight:500">
                            <i class="fas fa-clock"></i> {{ optional($user->updated_at)->format('d M Y') }}
                            <span class="muted" style="margin-left:8px">{{ optional($user->updated_at)->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div style="display:flex;gap:8px;margin-top:20px;flex-wrap:wrap">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Data
            </a>
            <a href="{{ route('admin.users.edit_roles', $user->id) }}" class="btn" style="background:#0ea5a4;color:white">
                <i class="fas fa-user-tag"></i> Edit Role
            </a>
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                  onsubmit="return confirm('Yakin hapus pengguna {{ $user->name }}? Data akan dipindahkan ke tempat sampah.')"
                  style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
