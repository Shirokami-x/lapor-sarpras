@extends('layouts.app')

@section('content')
    <style>
        @media (max-width: 768px) {
            .search-form {
                flex-direction: column !important;
                align-items: stretch !important;
            }
            .search-input {
                min-width: 100% !important;
                width: 100% !important;
            }
        }
    </style>
    
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px">
            <h3 class="page-title" style="margin:0">Laporan Saya</h3>
            <form method="GET" action="{{ route('my.reports.index') }}" class="search-form" style="display:flex;gap:8px;align-items:center">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul / kode..." class="search-input" style="padding:8px 10px;border-radius:8px;border:1px solid #e6e6e6;min-width:220px">
                <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
                <a class="btn btn-secondary" href="{{ route('my.reports.index') }}">Reset</a>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors && $errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="overflow-x:auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:110px">Kode</th>
                        <th>Judul</th>
                        <th style="width:180px">Kategori</th>
                        <th style="width:170px">Status Terakhir</th>
                        <th style="width:160px">Tanggal</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        @php($last = $r->statuses ? $r->statuses->sortBy('created_at')->last() : null)
                        @php(
                            $lastLabel = match(optional($last)->status) {
                                'in_progres' => ($r->forwarded_to_institution_id && $r->forwardedToInstitution) 
                                    ? 'Diteruskan ke ' . $r->forwardedToInstitution->name 
                                    : 'Sedang dikerjakan',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                'delivered' => 'Terkirim',
                                default => (optional($last)->status ?? 'Menunggu'),
                            }
                        )
                        <tr>
                            <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                            <td>{{ $r->title }}</td>
                            <td>{{ data_get($r,'category.name','-') }}</td>
                            <td>
                                @if(optional($last)->status === 'in_progres')
                                    <span class="badge" style="background:#fde68a;color:#78350f">{{ $lastLabel }}</span>
                                @elseif(optional($last)->status === 'completed')
                                    <span class="badge" style="background:#bbf7d0;color:#14532d">{{ $lastLabel }}</span>
                                @elseif(optional($last)->status === 'rejected')
                                    <span class="badge" style="background:#fecaca;color:#7f1d1d">{{ $lastLabel }}</span>
                                @else
                                    <span class="badge">{{ $lastLabel }}</span>
                                @endif
                            </td>
                            <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('my.reports.show', $r->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="small-muted">Belum ada laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            @if(method_exists($reports,'links'))
                {{ $reports->links() }}
            @endif
        </div>
    </div>
@endsection
