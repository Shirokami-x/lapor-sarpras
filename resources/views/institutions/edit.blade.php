@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="margin-bottom:20px">
        <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <h3 class="page-title">Edit Instansi: {{ $institution->name }}</h3>

    @if($errors->any())
        <div style="background:#fee2e2;border:1px solid#fecaca;padding:12px;border-radius:8px;margin:16px 0;color:#991b1b">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.institutions.update', $institution) }}" class="card-app" style="padding:20px;margin-top:16px">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">
            <div>
                <label class="small">Nama Instansi <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $institution->name) }}" required placeholder="Contoh: Dinas Pekerjaan Umum Kota Jakarta">
            </div>

            <div>
                <label class="small">Tipe <span style="color:red">*</span></label>
                <select name="type" class="form-control" required>
                    <option value="">Pilih Tipe</option>
                    <option value="pusat" {{ old('type', $institution->type) == 'pusat' ? 'selected':'' }}>Pusat</option>
                    <option value="provinsi" {{ old('type', $institution->type) == 'provinsi' ? 'selected':'' }}>Provinsi</option>
                    <option value="kota" {{ old('type', $institution->type) == 'kota' ? 'selected':'' }}>Kota/Kabupaten</option>
                    <option value="kecamatan" {{ old('type', $institution->type) == 'kecamatan' ? 'selected':'' }}>Kecamatan</option>
                </select>
                <small style="color:#666">Tingkat pemerintahan instansi</small>
            </div>

            <div>
                <label class="small">Kategori</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $institution->category) }}" placeholder="Contoh: Dinas PU, Kesehatan, Pendidikan">
                <small style="color:#666">Jenis/bidang instansi</small>
            </div>

            <div>
                <label class="small">Provinsi</label>
                <input type="text" name="province" class="form-control" value="{{ old('province', $institution->province) }}" placeholder="Contoh: DKI Jakarta">
            </div>

            <div>
                <label class="small">Kota/Kabupaten</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $institution->city) }}" placeholder="Contoh: Jakarta Pusat">
            </div>

            <div>
                <label class="small">Kecamatan</label>
                <input type="text" name="district" class="form-control" value="{{ old('district', $institution->district) }}" placeholder="Contoh: Menteng">
            </div>
        </div>

        <div style="margin-top:16px">
            <label class="small">Alamat Lengkap</label>
            <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap kantor instansi">{{ old('address', $institution->address) }}</textarea>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:16px;margin-top:16px">
            <div>
                <label class="small">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $institution->phone) }}" placeholder="Contoh: 021-12345678">
            </div>

            <div>
                <label class="small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $institution->email) }}" placeholder="Contoh: info@instansi.go.id">
            </div>

            <div>
                <label class="small">Website</label>
                <input type="url" name="website" class="form-control" value="{{ old('website', $institution->website) }}" placeholder="Contoh: https://instansi.go.id">
            </div>
        </div>

        <div style="margin-top:16px">
            <label class="small">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi singkat tentang instansi dan tugas/wewenangnya">{{ old('description', $institution->description) }}</textarea>
        </div>

        <div style="margin-top:16px">
            <label class="checkbox">
                <input type="checkbox" name="is_active" {{ old('is_active', $institution->is_active) ? 'checked':'' }}>
                <span>Aktif</span>
            </label>
            <small style="color:#666;display:block;margin-top:4px">Instansi yang aktif dapat menerima penerusan laporan</small>
        </div>

        <div style="margin-top:24px;display:flex;gap:12px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="button" class="btn btn-danger" style="margin-left:auto" onclick="if(confirm('Yakin ingin menghapus instansi ini?')) document.getElementById('delete-form').submit()">
                <i class="fas fa-trash"></i> Hapus Instansi
            </button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="{{ route('admin.institutions.destroy', $institution) }}" style="display:none">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
