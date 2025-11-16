@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px">
        <div>
            <h3 class="page-title" style="margin:0 0 4px 0">
                👮 Daftar Petugas
                @if($viewTrash)
                    <span class="badge" style="background:#dc2626;color:white;font-size:0.8em;margin-left:8px">
                        <i class="fas fa-trash"></i> Tempat Sampah
                    </span>
                @endif
            </h3>
            <p class="muted" style="margin:0">Kelola data petugas sistem</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @if($viewTrash)
                <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Aktif
                </a>
            @else
                @if($trashedCount > 0)
                    <a href="{{ route('admin.petugas.index', ['trash' => true]) }}" class="btn btn-warning">
                        <i class="fas fa-trash"></i> Tempat Sampah ({{ $trashedCount }})
                    </a>
                @endif
                <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div style="background:#ecfdf5;border:1px solid #bbf7d0;color:#065f46;padding:12px;border-radius:8px;margin-bottom:16px">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div style="background:#fee;border:1px solid #fcc;color:#c33;padding:12px;border-radius:8px;margin-bottom:16px">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Search Form --}}
    @if(!$viewTrash)
        <form method="GET" action="{{ route('admin.petugas.index') }}" style="margin-bottom:20px">
            <div style="display:flex;gap:8px;align-items:center">
                <input type="text" name="q" value="{{ request('q') }}" 
                       placeholder="Cari nama, username, email, atau telepon..." 
                       class="search-input" 
                       style="flex:1;padding:8px 12px;border-radius:8px;border:1px solid #e6e6e6">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-undo"></i> Reset
                </a>
            </div>
        </form>
    @endif

    <div style="overflow-x:auto">
        <table class="table-app">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    @if($viewTrash)
                        <th>Dihapus Pada</th>
                        <th style="width:250px">Aksi</th>
                    @else
                        <th>Alamat</th>
                        <th>Bergabung</th>
                        <th style="width:200px">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $index => $p)
                    <tr>
                        <td>{{ $petugas->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $p->name }}</strong>
                        </td>
                        <td>{{ $p->username }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        @if($viewTrash)
                            <td style="font-size:0.85em;color:#666">
                                {{ $p->deleted_at ? $p->deleted_at->diffForHumans() : '-' }}
                            </td>
                            <td style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <!-- Restore Button -->
                                    <form action="{{ route('admin.petugas.restore', $p->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Pulihkan petugas">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- Force Delete Button -->
                                    <form action="{{ route('admin.petugas.force_delete', $p->id) }}" method="POST" 
                                          style="display:inline"
                                          onsubmit="return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus PERMANEN petugas {{ $p->name }}?\n\nData akan hilang selamanya dan tidak bisa dipulihkan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus permanen dari database">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                                </form>
                            </td>
                        @else
                            <td>
                                <div style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $p->address }}">
                                    {{ $p->address ?? '-' }}
                                </div>
                            </td>
                            <td>{{ $p->created_at->format('d M Y') }}</td>
                            <td style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <a href="{{ route('admin.petugas.show', $p) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.petugas.edit', $p) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.petugas.destroy', $p) }}" method="POST" 
                                          style="display:inline"
                                          onsubmit="return confirm('Yakin ingin menghapus petugas {{ $p->name }}?\n\nPetugas akan dipindahkan ke tempat sampah dan bisa dipulihkan kembali.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $viewTrash ? 7 : 8 }}" style="text-align:center;padding:40px;color:#6b7280">
                            @if($viewTrash)
                                <i class="fas fa-inbox" style="font-size:48px;margin-bottom:12px;opacity:0.3"></i>
                                <p style="margin:0">Tempat sampah kosong</p>
                            @else
                                <i class="fas fa-users" style="font-size:48px;margin-bottom:12px;opacity:0.3"></i>
                                <p style="margin:0">Belum ada data petugas</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($petugas->hasPages())
        <div style="margin-top:20px">
            {{ $petugas->links() }}
        </div>
    @endif
</div>
@endsection
