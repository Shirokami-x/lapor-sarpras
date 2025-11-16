@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Manajemen Sarpras</h3>
            <a href="{{ route('admin.sarpras.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Sarpras</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div style="overflow-x:auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Nama</th>
                        <th style="width:180px">Lokasi</th>
                        <th style="width:120px">Kondisi</th>
                        <th style="width:140px">Tanggal Beli</th>
                        <th style="width:120px">Harga</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sarpras as $s)
                        <tr>
                            <td><span class="badge">{{ $s->id }}</span></td>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->location ?? '—' }}</td>
                            <td>
                                @if($s->condition == 'baik')
                                    <span class="badge" style="background:#10b981;color:#fff">Baik</span>
                                @elseif($s->condition == 'rusak')
                                    <span class="badge" style="background:#ef4444;color:#fff">Rusak</span>
                                @elseif($s->condition == 'perlu_perbaikan')
                                    <span class="badge" style="background:#f59e0b;color:#fff">Perlu Perbaikan</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ optional($s->purchase_date)->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $s->price ? 'Rp ' . number_format($s->price, 0, ',', '.') : '—' }}</td>
                            <td>
                                <a href="{{ route('admin.sarpras.show', $s->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.sarpras.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.sarpras.destroy', $s->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus sarpras ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="small-muted">Belum ada data sarpras.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            {{ $sarpras->links() }}
        </div>
    </div>
@endsection
