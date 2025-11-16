@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="margin-bottom:24px">
        <h3 class="page-title" style="margin:0 0 4px 0">✏️ Edit Data Petugas</h3>
        <p class="muted" style="margin:0">Update informasi petugas: <strong>{{ $petuga->name }}</strong></p>
    </div>

    <form action="{{ route('admin.petugas.update', $petuga) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
            {{-- Nama Lengkap --}}
            <div class="form-group">
                <label style="display:block;margin-bottom:6px;font-weight:500">
                    Nama Lengkap <span style="color:red">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $petuga->name) }}" 
                       class="form-control" 
                       placeholder="Nama lengkap petugas" required>
                @error('name')
                    <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Username --}}
            <div class="form-group">
                <label style="display:block;margin-bottom:6px;font-weight:500">
                    Username <span style="color:red">*</span>
                </label>
                <input type="text" name="username" value="{{ old('username', $petuga->username) }}" 
                       class="form-control" 
                       placeholder="Username untuk login" required>
                @error('username')
                    <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label style="display:block;margin-bottom:6px;font-weight:500">
                    Email <span style="color:red">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', $petuga->email) }}" 
                       class="form-control" 
                       placeholder="email@contoh.com" required>
                @error('email')
                    <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Nomor Telepon --}}
            <div class="form-group">
                <label style="display:block;margin-bottom:6px;font-weight:500">
                    Nomor Telepon <span style="color:red">*</span>
                </label>
                <input type="text" name="phone" value="{{ old('phone', $petuga->phone) }}" 
                       class="form-control" 
                       placeholder="08xxxxxxxxxx" required>
                @error('phone')
                    <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        {{-- Alamat (Full Width) --}}
        <div class="form-group" style="margin-top:20px">
            <label style="display:block;margin-bottom:6px;font-weight:500">
                Alamat Lengkap <span style="color:red">*</span>
            </label>
            <textarea name="address" class="form-control" rows="3" 
                      placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota" required>{{ old('address', $petuga->address) }}</textarea>
            @error('address')
                <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </span>
            @enderror
        </div>

        {{-- Password Section --}}
        <div style="background:#fef3c7;padding:16px;border-radius:8px;margin-top:20px;border:1px solid #fde047">
            <h4 style="margin:0 0 12px 0;font-size:14px;color:#854d0e">
                <i class="fas fa-lock"></i> Ganti Password (Opsional)
            </h4>
            <p style="margin:0 0 16px 0;font-size:13px;color:#92400e">
                Kosongkan jika tidak ingin mengubah password
            </p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
                {{-- Password Baru --}}
                <div class="form-group">
                    <label style="display:block;margin-bottom:6px;font-weight:500">
                        Password Baru
                    </label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Minimal 6 karakter">
                    @error('password')
                        <span style="color:#dc2626;font-size:13px;display:block;margin-top:4px">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label style="display:block;margin-bottom:6px;font-weight:500">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" name="password_confirmation" class="form-control" 
                           placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid #e6e6e6">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
