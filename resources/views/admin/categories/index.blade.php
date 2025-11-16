@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Manajemen Kategori</h3>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div style="overflow-x:auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Nama Kategori</th>
                        <th style="width:120px">Jumlah Laporan</th>
                        <th style="width:160px">Tanggal Dibuat</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $c)
                        <tr>
                            <td><span class="badge">{{ $c->id }}</span></td>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->reports_count ?? 0 }}</td>
                            <td>{{ optional($c->created_at)->format('Y-m-d H:i') }}</td>
                            <td style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <a href="{{ route('admin.categories.show', $c->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $c->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="small-muted">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            @if(method_exists($categories,'links'))
                {{ $categories->links() }}
            @endif
        </div>
    </div>
@endsection
