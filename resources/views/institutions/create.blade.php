@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="margin-bottom:20px">
        <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <h3 class="page-title">Tambah Instansi Baru</h3>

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

    <form method="POST" action="{{ route('admin.institutions.store') }}" class="card-app" style="padding:20px;margin-top:16px">
        @csrf

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">
            <div>
                <label class="small">Nama Instansi <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Dinas Pekerjaan Umum Kota Jakarta">
            </div>

            <div>
                <label class="small">Tipe <span style="color:red">*</span></label>
                <select name="type" class="form-control" required>
                    <option value="">Pilih Tipe</option>
                    <option value="pusat" {{ old('type') == 'pusat' ? 'selected':'' }}>Pusat</option>
                    <option value="provinsi" {{ old('type') == 'provinsi' ? 'selected':'' }}>Provinsi</option>
                    <option value="kota" {{ old('type') == 'kota' ? 'selected':'' }}>Kota/Kabupaten</option>
                    <option value="kecamatan" {{ old('type') == 'kecamatan' ? 'selected':'' }}>Kecamatan</option>
                </select>
                <small style="color:#666">Tingkat pemerintahan instansi</small>
            </div>

            <div>
                <label class="small">Kategori</label>
                <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Contoh: Dinas PU, Kesehatan, Pendidikan">
                <small style="color:#666">Jenis/bidang instansi</small>
            </div>

            <div>
                <label class="small">Provinsi</label>
                <input type="text" name="province" class="form-control" value="{{ old('province') }}" placeholder="Contoh: DKI Jakarta">
            </div>

            <div>
                <label class="small">Kota/Kabupaten</label>
                <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Jakarta Pusat">
            </div>

            <div>
                <label class="small">Kecamatan</label>
                <input type="text" name="district" class="form-control" value="{{ old('district') }}" placeholder="Contoh: Menteng">
            </div>
        </div>

        <div style="margin-top:16px">
            <label class="small">Alamat Lengkap</label>
            <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap kantor instansi">{{ old('address') }}</textarea>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:16px;margin-top:16px">
            <div>
                <label class="small">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Contoh: 021-12345678">
            </div>

            <div>
                <label class="small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Contoh: info@instansi.go.id">
            </div>

            <div>
                <label class="small">Website</label>
                <input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="Contoh: https://instansi.go.id">
            </div>
        </div>

        <div style="margin-top:16px">
            <label class="small">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi singkat tentang instansi dan tugas/wewenangnya">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top:16px">
            <label class="checkbox">
                <input type="checkbox" name="is_active" {{ old('is_active', true) ? 'checked':'' }}>
                <span>Aktif</span>
            </label>
            <small style="color:#666;display:block;margin-top:4px">Instansi yang aktif dapat menerima penerusan laporan</small>
        </div>

        <div style="margin-top:24px;display:flex;gap:12px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
