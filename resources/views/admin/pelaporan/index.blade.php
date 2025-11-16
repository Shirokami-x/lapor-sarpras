@extends('layouts.app')

@section('title', 'Manajemen Pengaduan — SIPMAS')

@section('content')
<style>
    .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
    .stat-number{font-size:1.5rem;font-weight:700}
</style>

{{-- flash --}}
@if(session('success'))
    <div class="card-app" style="border-left:4px solid #10b981;margin-bottom:12px">
        <strong>{{ session('success') }}</strong>
    </div>
@endif
@if($errors && $errors->any())
    <div class="card-app" style="border-left:4px solid #ef4444;margin-bottom:12px;color:#7f1d1d">
        <ul style="margin:0;padding-left:18px">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Statistik ringkas --}}
<div class="grid">
    <div class="card-app" style="background:#f0f9ff;border-left:4px solid #3b82f6">
        <div class="muted" style="color:#1e40af">Total Laporan</div>
        <div class="stat-number" style="color:#1e3a8a">{{ $totalReports ?? $counts['reports'] ?? 0 }}</div>
        <div class="small-muted">Laporan masuk sampai saat ini</div>
    </div>

    <div class="card-app" style="background:#f0fdf4;border-left:4px solid #22c55e">
        <div class="muted" style="color:#15803d">Total Pengguna</div>
        <div class="stat-number" style="color:#166534">{{ $totalUsers ?? $counts['users'] ?? 0 }}</div>
        <div class="small-muted">Akun terdaftar</div>
    </div>

    <div class="card-app" style="background:#fef3c7;border-left:4px solid #f59e0b">
        <div class="muted" style="color:#92400e">Kategori</div>
        <div class="stat-number" style="color:#78350f">{{ $categories->count() ?? $counts['categories'] ?? 0 }}</div>
        <div class="small-muted">Kategori laporan</div>
    </div>

    <div class="card-app" style="background:#fef2f2;border-left:4px solid #ef4444">
        <div class="muted" style="color:#991b1b">Laporan Ditolak</div>
        <div class="stat-number" style="color:#7f1d1d">{{ $rejectedReports ?? 0 }}</div>
        <div class="small-muted">Total laporan yang ditolak</div>
    </div>
</div>

{{-- Area kontrol: filter + tombol aksi --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <div class="filters" style="display:flex;gap:8px;align-items:center">
        <form method="GET" action="{{ route('admin.pelaporan.index') }}" style="display:flex;align-items:center;gap:8px">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul / kode..." class="search-input" style="padding:8px 10px;border-radius:8px;border:1px solid #e6e6e6;min-width:220px">
            <select name="category" style="padding:8px;border-radius:8px;border:1px solid #e6e6e6">
                <option value="">Semua Kategori</option>
                @foreach($categories ?? [] as $c)
                    <option value="{{ data_get($c, 'id') }}" {{ request('category') == data_get($c, 'id') ? 'selected':'' }}>{{ data_get($c, 'name') }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
            <a class="btn btn-secondary" href="{{ route('admin.pelaporan.index') }}">Reset</a>
        </form>
    </div>
</div>

{{-- Daftar laporan terbaru --}}
<div class="card-app">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0">Daftar Pengaduan</h3>
        <a href="{{ route('reports.index') }}" class="btn btn-primary">Filter Lanjut</a>
    </div>

    @if(isset($reports) && $reports->count())
        <div class="table-responsive">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:90px">Kode</th>
                        <th>Judul</th>
                        <th style="width:120px">Lampiran</th>
                        <th style="width:160px">Kategori</th>
                        <th style="width:220px">Pelapor (Username)</th>
                        <th style="width:220px">Nama Lengkap</th>
                        <th style="width:210px">Email</th>
                        <th style="width:180px">Diteruskan ke</th>
                        <th style="width:150px">Tanggal</th>
                        <th style="width:130px">Status</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $r)
                        <tr>
                            <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                            <td style="max-width:420px">
                                <strong style="display:block">{{ \Illuminate\Support\Str::limit($r->title ?? '-', 70) }}</strong>
                                @if(!empty($r->image))
                                    <span class="small-muted">Lampiran tersedia</span>
                                @endif
                            </td>
                            <td>
                                @php(
                                    $img = !empty($r->image)
                                        ? (\Illuminate\Support\Str::startsWith($r->image, ['http://','https://','data:'])
                                            ? $r->image
                                            : (\Illuminate\Support\Facades\Storage::disk('public')->exists($r->image)
                                                ? route('attachments.show', ['path' => ltrim($r->image, '/\\')])
                                                : null)
                                        )
                                        : null
                                )
                                @if($img)
                                    <a href="{{ $img }}" target="_blank" onclick="window.open('{{ $img }}','imgPreview','width=1000,height=800,noopener'); return false;">
                                        <img src="{{ $img }}" alt="lampiran" style="width:56px;height:42px;object-fit:cover;border-radius:6px;border:1px solid #e6e6e6">
                                    </a>
                                @else
                                    <span class="small-muted">—</span>
                                @endif
                            </td>
                            <td>{{ data_get($r,'category.name', '-') }}</td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    Anonim
                                @else
                                    {{ data_get($r, 'resident.user.username') ?? data_get($r, 'user.username') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    Anonim
                                @else
                                    {{ data_get($r, 'resident.user.name') ?? data_get($r, 'user.name') ?? data_get($r, 'resident.name') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    <span style="color:#999;font-style:italic">Anonim</span>
                                @else
                                    {{ data_get($r, 'resident.user.email') ?? data_get($r, 'user.email') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if($r->forwardedToInstitution)
                                    <div style="min-width:0">
                                        <div style="font-weight:600">{{ \Illuminate\Support\Str::limit($r->forwardedToInstitution->name, 40) }}</div>
                                        @if($r->forwarded_at)
                                            <div class="small-muted">{{ optional($r->forwarded_at)->format('d M Y') }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="small-muted">Belum diteruskan</span>
                                @endif
                            </td>
                            <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                @if(!$r->statuses || !$r->statuses->last())
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">Menunggu</span>
                                @elseif($r->statuses->last()->status == 'delivered')
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">Diterima</span>
                                @elseif($r->statuses->last()->status == 'pending')
                                    <span class="badge" style="background:#f59e0b;color:white;padding:4px 8px;font-size:0.8rem">Menunggu</span>
                                @elseif($r->statuses->last()->status == 'in_progres')
                                    <span class="badge" style="background:#3b82f6;color:white;padding:4px 8px;font-size:0.8rem">Proses</span>
                                @elseif($r->statuses->last()->status == 'completed')
                                    <span class="badge" style="background:#10b981;color:white;padding:4px 8px;font-size:0.8rem">Selesai</span>
                                @elseif($r->statuses->last()->status == 'rejected')
                                    <span class="badge" style="background:#ef4444;color:white;padding:4px 8px;font-size:0.8rem">Ditolak</span>
                                @else
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">{{ ucfirst($r->statuses->last()->status) }}</span>
                                @endif
                            </td>
                            <td class="actions" style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <a href="{{ route('reports.show', $r->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-secondary" title="Cetak" onclick="window.open('{{ route('reports.print', $r->id) }}','printOne','width=900,height=700,noopener'); return false;">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <form action="{{ route('reports.destroy', $r->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="Hapus">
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

        {{-- pagination jika ada --}}
        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            @if(method_exists($reports,'links'))
                {{ $reports->withQueryString()->links() }}
            @endif
        </div>
    @else
        <div class="empty-note" style="text-align:center;color:#6b7280;padding:18px">
            <p>Tidak ada laporan untuk ditampilkan.</p>
        </div>
    @endif
</div>

<footer style="margin-top:18px;text-align:center;color:#6b7280;font-size:.9rem">
    © {{ date('Y') }} SIPMAS - Sistem Informasi Pengaduan Masyarakat — Admin Panel
</footer>
@endsection

<style>
    .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
    .stat-number{font-size:1.5rem;font-weight:700}
</style>

{{-- flash --}}
@if(session('success'))
    <div class="card-app" style="border-left:4px solid #10b981;margin-bottom:12px">
        <strong>{{ session('success') }}</strong>
    </div>
@endif
@if(session('error'))
    <div class="card-app" style="border-left:4px solid #ef4444;margin-bottom:12px">
        <strong>{{ session('error') }}</strong>
    </div>
@endif
@if($errors && $errors->any())
    <div class="card-app" style="border-left:4px solid #ef4444;margin-bottom:12px;color:#7f1d1d">
        <ul style="margin:0;padding-left:18px">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Statistik ringkas --}}
<div class="grid">
    <div class="card-app" style="background:#f0f9ff;border-left:4px solid #3b82f6">
        <div class="muted" style="color:#1e40af">Total Laporan</div>
        <div class="stat-number" style="color:#1e3a8a">{{ $totalReports }}</div>
        <div class="small-muted">Laporan masuk sampai saat ini</div>
    </div>

    <div class="card-app" style="background:#f0fdf4;border-left:4px solid #22c55e">
        <div class="muted" style="color:#15803d">Total Pengguna</div>
        <div class="stat-number" style="color:#166534">{{ $totalUsers ?? 0 }}</div>
        <div class="small-muted">Akun terdaftar</div>
    </div>

    <div class="card-app" style="background:#fef3c7;border-left:4px solid #f59e0b">
        <div class="muted" style="color:#92400e">Kategori</div>
        <div class="stat-number" style="color:#78350f">{{ $categories->count() }}</div>
        <div class="small-muted">Kategori laporan</div>
    </div>

    <div class="card-app" style="background:#fef2f2;border-left:4px solid #ef4444">
        <div class="muted" style="color:#991b1b">Laporan Ditolak</div>
        <div class="stat-number" style="color:#7f1d1d">{{ $rejectedReports ?? 0 }}</div>
        <div class="small-muted">Total laporan yang ditolak</div>
    </div>
</div>

{{-- Area kontrol: filter + tombol aksi --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <div class="filters" style="display:flex;gap:8px;align-items:center">
        <form method="GET" action="{{ route('admin.pelaporan.index') }}" style="display:flex;align-items:center;gap:8px">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul / kode..." class="search-input" style="padding:8px 10px;border-radius:8px;border:1px solid #e6e6e6;min-width:220px">
            <select name="category" style="padding:8px;border-radius:8px;border:1px solid #e6e6e6">
                <option value="">Semua Kategori</option>
                @foreach($categories ?? [] as $c)
                    <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected':'' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
            <a class="btn btn-secondary" href="{{ route('admin.pelaporan.index') }}">Reset</a>
        </form>
    </div>
</div>

{{-- Daftar laporan terbaru --}}
<div class="card-app">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0">Daftar Pengaduan</h3>
        <a href="{{ route('reports.index') }}" class="btn btn-primary">Filter Lanjut</a>
    </div>

    @if(isset($reports) && $reports->count())
        <div class="table-responsive">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:90px">Kode</th>
                        <th>Judul</th>
                        <th style="width:120px">Lampiran</th>
                        <th style="width:160px">Kategori</th>
                        <th style="width:220px">Pelapor (Username)</th>
                        <th style="width:220px">Nama Lengkap</th>
                        <th style="width:210px">Email</th>
                        <th style="width:180px">Diteruskan ke</th>
                        <th style="width:150px">Tanggal</th>
                        <th style="width:130px">Status</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $r)
                        <tr>
                            <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                            <td style="max-width:420px">
                                <strong style="display:block">{{ \Illuminate\Support\Str::limit($r->title ?? '-', 70) }}</strong>
                                @if(!empty($r->image))
                                    <span class="small-muted">Lampiran tersedia</span>
                                @endif
                            </td>
                            <td>
                                @php(
                                    $img = !empty($r->image)
                                        ? (\Illuminate\Support\Str::startsWith($r->image, ['http://','https://','data:'])
                                            ? $r->image
                                            : (\Illuminate\Support\Facades\Storage::disk('public')->exists($r->image)
                                                ? route('attachments.show', ['path' => ltrim($r->image, '/\\')])
                                                : null)
                                        )
                                        : null
                                )
                                @if($img)
                                    <a href="{{ $img }}" target="_blank" onclick="window.open('{{ $img }}','imgPreview','width=1000,height=800,noopener'); return false;">
                                        <img src="{{ $img }}" alt="lampiran" style="width:56px;height:42px;object-fit:cover;border-radius:6px;border:1px solid #e6e6e6">
                                    </a>
                                @else
                                    <span class="small-muted">—</span>
                                @endif
                            </td>
                            <td>{{ data_get($r,'category.name', '-') }}</td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    Anonim
                                @else
                                    {{ data_get($r, 'resident.user.username') ?? data_get($r, 'user.username') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    Anonim
                                @else
                                    {{ data_get($r, 'resident.user.name') ?? data_get($r, 'user.name') ?? data_get($r, 'resident.name') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    <span style="color:#999;font-style:italic">Anonim</span>
                                @else
                                    {{ data_get($r, 'resident.user.email') ?? data_get($r, 'user.email') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if($r->forwardedToInstitution)
                                    <div style="min-width:0">
                                        <div style="font-weight:600;color:#059669">{{ \Illuminate\Support\Str::limit($r->forwardedToInstitution->name, 40) }}</div>
                                        @if($r->forwarded_at)
                                            <div class="small-muted">{{ optional($r->forwarded_at)->format('d M Y, H:i') }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="small-muted">—</span>
                                @endif
                            </td>
                            <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                @if(!$r->statuses || !$r->statuses->last())
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">Menunggu</span>
                                @elseif($r->statuses->last()->status == 'delivered')
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">Diterima</span>
                                @elseif($r->statuses->last()->status == 'pending')
                                    <span class="badge" style="background:#f59e0b;color:white;padding:4px 8px;font-size:0.8rem">Menunggu</span>
                                @elseif($r->statuses->last()->status == 'in_progres')
                                    <span class="badge" style="background:#3b82f6;color:white;padding:4px 8px;font-size:0.8rem">Proses</span>
                                @elseif($r->statuses->last()->status == 'completed')
                                    <span class="badge" style="background:#10b981;color:white;padding:4px 8px;font-size:0.8rem">Selesai</span>
                                @elseif($r->statuses->last()->status == 'rejected')
                                    <span class="badge" style="background:#ef4444;color:white;padding:4px 8px;font-size:0.8rem">Ditolak</span>
                                @else
                                    <span class="badge" style="background:#6b7280;color:white;padding:4px 8px;font-size:0.8rem">{{ ucfirst($r->statuses->last()->status) }}</span>
                                @endif
                            </td>
                            <td class="actions" style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <a href="{{ route('reports.show', $r->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-secondary" title="Cetak" onclick="window.open('{{ route('reports.print', $r->id) }}','printOne','width=900,height=700,noopener'); return false;">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <form action="{{ route('reports.destroy', $r->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="Hapus">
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

        {{-- pagination jika ada --}}
        <div style="margin-top:12px;display:flex;justify-content:flex-end">
            @if(method_exists($reports,'links'))
                {{ $reports->withQueryString()->links() }}
            @endif
        </div>
    @else
        <div class="empty-note" style="text-align:center;color:#6b7280;padding:18px">
            <p>Tidak ada laporan untuk ditampilkan.</p>
        </div>
    @endif
</div>

<footer style="margin-top:18px;text-align:center;color:#6b7280;font-size:.9rem">
    © {{ date('Y') }} SIPMAS - Sistem Informasi Pengaduan Masyarakat — Admin Panel
</footer>
@endsection
