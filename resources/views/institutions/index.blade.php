@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
        <h3 class="page-title" style="margin:0">Manajemen Instansi</h3>
        <a href="{{ route('admin.institutions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Instansi
        </a>
    </div>

    @if(session('success'))
        <div style="background:#d1fae5;border:1px solid#6ee7b7;padding:12px;border-radius:8px;margin-bottom:16px;color:#065f46">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Form --}}
    <form method="GET" class="card-app" style="padding:16px;margin-bottom:16px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
            <div>
                <label class="small">Pencarian</label>
                <input type="text" name="q" class="form-control" placeholder="Nama, kategori, kota..." value="{{ request('q') }}">
            </div>
            <div>
                <label class="small">Tipe</label>
                <select name="type" class="form-control">
                    <option value="">Semua Tipe</option>
                    <option value="pusat" {{ request('type') == 'pusat' ? 'selected':'' }}>Pusat</option>
                    <option value="provinsi" {{ request('type') == 'provinsi' ? 'selected':'' }}>Provinsi</option>
                    <option value="kota" {{ request('type') == 'kota' ? 'selected':'' }}>Kota/Kabupaten</option>
                    <option value="kecamatan" {{ request('type') == 'kecamatan' ? 'selected':'' }}>Kecamatan</option>
                </select>
            </div>
            <div>
                <label class="small">Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected':'' }}>Tidak Aktif</option>
                </select>
            </div>
            <div style="display:flex;align-items:flex-end;gap:8px">
                <button type="submit" class="btn btn-primary" style="flex:1">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    @if($institutions->count() > 0)
        <div style="overflow-x:auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($institutions as $inst)
                        <tr>
                            <td>
                                <strong>{{ $inst->name }}</strong>
                            </td>
                            <td>
                                <span class="badge" style="background:#e0e7ff;color:#3730a3">
                                    {{ ucfirst($inst->type) }}
                                </span>
                            </td>
                            <td>{{ $inst->category ?? '-' }}</td>
                            <td>
                                @if($inst->city)
                                    {{ $inst->city }}{{ $inst->province ? ', ' . $inst->province : '' }}
                                @elseif($inst->province)
                                    {{ $inst->province }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($inst->phone)
                                    <i class="fas fa-phone"></i> {{ $inst->phone }}<br>
                                @endif
                                @if($inst->email)
                                    <i class="fas fa-envelope"></i> {{ $inst->email }}
                                @endif
                                @if(!$inst->phone && !$inst->email)
                                    -
                                @endif
                            </td>
                            <td>
                                @if($inst->is_active)
                                    <span class="badge" style="background:#d1fae5;color:#065f46">Aktif</span>
                                @else
                                    <span class="badge" style="background:#fee2e2;color:#991b1b">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap">
                                    <a href="{{ route('admin.institutions.show', $inst->id) }}" class="btn btn-sm" style="background:#3b82f6;color:white" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.institutions.edit', $inst->id) }}" class="btn btn-sm" style="background:#f59e0b;color:white" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.institutions.destroy', $inst->id) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus instansi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background:#ef4444;color:white" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="margin-top:20px">
            {{ $institutions->links() }}
        </div>
    @else
        <div class="card-app" style="padding:40px;text-align:center">
            <i class="fas fa-building" style="font-size:48px;color:#cbd5e1;margin-bottom:16px"></i>
            <p style="color:#64748b;margin:0">Belum ada data instansi.</p>
            <a href="{{ route('admin.institutions.create') }}" class="btn btn-primary" style="margin-top:16px">
                <i class="fas fa-plus"></i> Tambah Instansi Pertama
            </a>
        </div>
    @endif
</div>
@endsection
