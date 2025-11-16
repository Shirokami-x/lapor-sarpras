@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px">
        <div>
            <h3 class="page-title" style="margin:0 0 4px 0">👤 Detail Petugas</h3>
            <p class="muted" style="margin:0">Informasi lengkap petugas</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('admin.petugas.edit', $petuga) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px">
        {{-- Informasi Pribadi --}}
        <div style="background:#f8fafa;padding:20px;border-radius:8px;border:1px solid #e6e6e6">
            <h4 style="margin:0 0 16px 0;font-size:16px;color:#0ea5a4">
                <i class="fas fa-user"></i> Informasi Pribadi
            </h4>
            
            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Nama Lengkap</div>
                <div style="font-weight:600">{{ $petuga->name }}</div>
            </div>

            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Username</div>
                <div style="font-weight:600">{{ $petuga->username }}</div>
            </div>

            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Email</div>
                <div style="font-weight:600">
                    <a href="mailto:{{ $petuga->email }}" style="color:#0ea5a4;text-decoration:none">
                        {{ $petuga->email }}
                    </a>
                </div>
            </div>

            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Nomor Telepon</div>
                <div style="font-weight:600">
                    @if($petuga->phone)
                        <a href="tel:{{ $petuga->phone }}" style="color:#0ea5a4;text-decoration:none">
                            {{ $petuga->phone }}
                        </a>
                    @else
                        <span style="color:#6b7280">-</span>
                    @endif
                </div>
            </div>

            <div>
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Alamat</div>
                <div style="font-weight:600;line-height:1.6">
                    {{ $petuga->address ?? '-' }}
                </div>
            </div>
        </div>

        {{-- Informasi Akun --}}
        <div style="background:#f8fafa;padding:20px;border-radius:8px;border:1px solid #e6e6e6">
            <h4 style="margin:0 0 16px 0;font-size:16px;color:#0ea5a4">
                <i class="fas fa-shield-alt"></i> Informasi Akun
            </h4>
            
            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Role / Peran</div>
                <div>
                    @foreach($petuga->roles as $role)
                        <span class="badge" style="background:#dbeafe;color:#1e40af;font-size:13px;padding:6px 12px">
                            <i class="fas fa-user-shield"></i> {{ ucfirst($role->name) }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Tanggal Bergabung</div>
                <div style="font-weight:600">
                    {{ $petuga->created_at->format('d F Y') }}
                    <span style="color:#6b7280;font-weight:400;font-size:13px">
                        ({{ $petuga->created_at->diffForHumans() }})
                    </span>
                </div>
            </div>

            <div style="margin-bottom:16px">
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Terakhir Diupdate</div>
                <div style="font-weight:600">
                    {{ $petuga->updated_at->format('d F Y H:i') }}
                </div>
            </div>

            <div>
                <div style="font-size:13px;color:#6b7280;margin-bottom:4px">Status Akun</div>
                <div>
                    @if($petuga->deleted_at)
                        <span class="badge" style="background:#fee2e2;color:#991b1b">
                            <i class="fas fa-ban"></i> Nonaktif
                        </span>
                    @else
                        <span class="badge" style="background:#d1fae5;color:#065f46">
                            <i class="fas fa-check-circle"></i> Aktif
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div style="margin-top:24px;padding-top:20px;border-top:1px solid #e6e6e6;display:flex;gap:10px">
        <a href="{{ route('admin.petugas.edit', $petuga) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Data
        </a>
        <form action="{{ route('admin.petugas.destroy', $petuga) }}" method="POST" 
              style="display:inline-block"
              onsubmit="return confirm('Yakin ingin menghapus petugas {{ $petuga->name }}? Tindakan ini tidak dapat dibatalkan!')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus Petugas
            </button>
        </form>
    </div>
</div>
@endsection
