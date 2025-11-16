@extends('layouts.app') {{-- opsional, sesuaikan dengan layout projectmu --}}
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
            <h3 class="page-title" style="margin:0">
                Manajemen Pengguna
                @if($viewTrash)
                    <span class="badge" style="background:#dc2626;color:white;font-size:0.8em;margin-left:8px">
                        <i class="fas fa-trash"></i> Tempat Sampah
                    </span>
                @endif
            </h3>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                @if($viewTrash)
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Aktif
                    </a>
                @else
                    @if($trashedCount > 0)
                        <a href="{{ route('admin.users.index', ['trash' => true]) }}" class="btn btn-warning">
                            <i class="fas fa-trash"></i> Tempat Sampah ({{ $trashedCount }})
                        </a>
                    @endif
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div style="overflow-x:auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width:220px">Roles</th>
                        @if($viewTrash)
                            <th style="width:150px">Dihapus Pada</th>
                            <th style="width:320px">Aksi</th>
                        @else
                            <th style="width:320px">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td><span class="badge">{{ $u->id }}</span></td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->getRoleNames()->implode(', ') ?: '-' }}</td>
                            @if($viewTrash)
                                <td style="font-size:0.85em;color:#666">
                                    {{ $u->deleted_at ? $u->deleted_at->diffForHumans() : '-' }}
                                </td>
                                <td style="white-space:nowrap">
                                    <div style="display:flex;gap:4px;align-items:center">
                                        <!-- Restore Button -->
                                        <form action="{{ route('admin.users.restore', $u->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit" title="Pulihkan pengguna">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Force Delete Button -->
                                        <form action="{{ route('admin.users.force_delete', $u->id) }}" method="POST" style="display:inline" onsubmit="return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus PERMANEN pengguna ini dari database?\n\nData akan hilang selamanya dan tidak bisa dipulihkan!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit" title="Hapus permanen dari database">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @else
                                <td style="white-space:nowrap">
                                    @php
                                        $isSelf = auth()->id() === $u->id;
                                    @endphp
                                    
                                    <div style="display:flex;gap:4px;align-items:center">
                                        <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($isSelf)
                                            {{-- User melihat diri sendiri --}}
                                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <span class="badge" style="background:#6b7280;color:white;padding:6px 12px" title="Anda tidak dapat mengubah role diri sendiri">
                                                <i class="fas fa-user-shield"></i> Anda
                                            </span>
                                        @else
                                            {{-- Bisa edit user lain --}}
                                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit_roles', $u->id) }}" class="btn btn-sm btn-primary" title="Edit Roles">
                                                <i class="fas fa-user-tag"></i>
                                            </a>
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus pengguna ini?\n\nPengguna akan dipindahkan ke tempat sampah dan bisa dipulihkan kembali.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $viewTrash ? 6 : 5 }}" style="text-align:center;padding:40px;color:#999">
                                @if($viewTrash)
                                    <i class="fas fa-inbox" style="font-size:3em;margin-bottom:10px;display:block"></i>
                                    Tempat sampah kosong
                                @else
                                    <i class="fas fa-users" style="font-size:3em;margin-bottom:10px;display:block"></i>
                                    Belum ada pengguna
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            {{ $users->links() }}
        </div>
    </div>
@endsection
