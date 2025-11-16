@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Daftar Pengaduan</h3>
            <div style="display:flex;gap:8px">
                <button onclick="toggleFilterReports()" class="btn btn-info" title="Toggle Filter">
                    <i class="fas fa-filter"></i> Filter Lanjut
                </button>
                <a href="#" class="btn btn-secondary" onclick="window.open('{{ route('reports.print_index') }}','printAll','width=900,height=700,noopener'); return false;"><i class="fas fa-print"></i> Cetak Semua</a>
            </div>
        </div>

        {{-- Statistik Ringkas --}}
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px">
            <div class="card-app" style="padding:12px;background:#f0f9ff;border-left:4px solid #3b82f6">
                <div class="muted" style="font-size:0.85rem;color:#1e40af">Total Laporan</div>
                <div class="stat-number" style="font-size:2rem;font-weight:700;color:#1e3a8a">{{ $totalReports ?? 0 }}</div>
                <div class="small-muted" style="font-size:0.8rem;color:#64748b">Semua laporan yang masuk</div>
            </div>
            <div class="card-app" style="padding:12px;background:#f0fdf4;border-left:4px solid #22c55e">
                <div class="muted" style="font-size:0.85rem;color:#15803d">Kategori Aktif</div>
                <div class="stat-number" style="font-size:2rem;font-weight:700;color:#166534">{{ $categories->count() ?? 0 }}</div>
                <div class="small-muted" style="font-size:0.8rem;color:#64748b">Kategori laporan tersedia</div>
            </div>
            <div class="card-app" style="padding:12px;background:#fef3c7;border-left:4px solid #f59e0b">
                <div class="muted" style="font-size:0.85rem;color:#92400e">Laporan Bulan Ini</div>
                <div class="stat-number" style="font-size:2rem;font-weight:700;color:#78350f">{{ $reportsThisMonth ?? 0 }}</div>
                <div class="small-muted" style="font-size:0.8rem;color:#64748b">Bulan {{ now()->format('F Y') }}</div>
            </div>
            <div class="card-app" style="padding:12px;background:#fef2f2;border-left:4px solid #ef4444">
                <div class="muted" style="font-size:0.85rem;color:#991b1b">Laporan Ditolak</div>
                <div class="stat-number" style="font-size:2rem;font-weight:700;color:#7f1d1d">{{ $rejectedReports ?? 0 }}</div>
                <div class="small-muted" style="font-size:0.8rem;color:#64748b">Total laporan yang ditolak</div>
            </div>
        </div>

        {{-- Filter Form --}}
        <form method="GET" action="{{ request()->routeIs('admin.pengaduan.index') ? route('admin.pengaduan.index') : route('reports.index') }}" id="reportFilterForm">
            {{-- Basic Filter (Always Visible) --}}
            <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul / kode..." class="search-input" style="padding:8px 10px;border-radius:8px;border:1px solid #e6e6e6;min-width:220px">
                <select name="category" style="padding:8px;border-radius:8px;border:1px solid #e6e6e6">
                    <option value="">Semua Kategori</option>
                    @foreach(($categories ?? []) as $c)
                        <option value="{{ data_get($c,'id') }}" {{ request('category') == data_get($c,'id') ? 'selected':'' }}>{{ data_get($c,'name') }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                <a href="{{ request()->routeIs('admin.pengaduan.index') ? route('admin.pengaduan.index') : route('reports.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
            </div>

            {{-- Advanced Filter (Collapsible) --}}
            <div id="advancedFilterReports" style="display:{{ request()->hasAny(['status', 'month', 'date_from', 'date_to', 'assigned']) ? 'block' : 'none' }};background:#f8fafa;padding:16px;border-radius:8px;margin-bottom:12px;border:1px solid #e6e6e6">
                <h4 style="margin:0 0 12px 0;font-size:14px;font-weight:600;color:#0ea5a4">
                    <i class="fas fa-sliders-h"></i> Filter Lanjutan
                </h4>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
                    {{-- Status Filter --}}
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:13px;font-weight:500">Status</label>
                        <select name="status" class="form-control" style="width:100%;padding:6px 8px;border-radius:6px;border:1px solid #e6e6e6">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Terkirim</option>
                            <option value="in_progres" {{ request('status') == 'in_progres' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    {{-- Month Filter --}}
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:13px;font-weight:500">Bulan</label>
                        <select name="month" class="form-control" style="width:100%;padding:6px 8px;border-radius:6px;border:1px solid #e6e6e6">
                            <option value="">Semua Bulan</option>
                            @for($i = 0; $i < 12; $i++)
                                @php
                                    $date = now()->subMonths($i);
                                    $value = $date->format('Y-m');
                                    $label = $date->format('F Y');
                                @endphp
                                <option value="{{ $value }}" {{ request('month') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Date From --}}
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:13px;font-weight:500">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="width:100%;padding:6px 8px;border-radius:6px;border:1px solid #e6e6e6">
                    </div>

                    {{-- Date To --}}
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:13px;font-weight:500">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="width:100%;padding:6px 8px;border-radius:6px;border:1px solid #e6e6e6">
                    </div>

                    {{-- Assigned Filter --}}
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:13px;font-weight:500">Ditugaskan</label>
                        <select name="assigned" class="form-control" style="width:100%;padding:6px 8px;border-radius:6px;border:1px solid #e6e6e6">
                            <option value="">Semua</option>
                            <option value="yes" {{ request('assigned') == 'yes' ? 'selected' : '' }}>Sudah Ditugaskan</option>
                            <option value="no" {{ request('assigned') == 'no' ? 'selected' : '' }}>Belum Ditugaskan</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div style="overflow-x:auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th style="width:100px">Kode</th>
                        <th>Judul</th>
                        <th style="width:160px">Kategori</th>
                        <th style="width:180px">Pelapor (Username)</th>
                        <th style="width:200px">Nama Lengkap</th>
                        <th style="width:220px">Email</th>
                        <th style="width:180px">Diteruskan Ke</th>
                        <th style="width:160px">Tanggal</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                            <td>
                                {{ $r->title }}
                                @if(!empty($r->image))
                                    @php(
                                        $img = 
                                            \Illuminate\Support\Str::startsWith($r->image, ['http://','https://','data:'])
                                                ? $r->image
                                                : (\Illuminate\Support\Facades\Storage::disk('public')->exists($r->image)
                                                    ? route('attachments.show', ['path' => ltrim($r->image, '/\\')])
                                                    : null)
                                    )
                                    @if($img)
                                        <div><a href="#" class="small-muted" onclick="window.open('{{ $img }}','imgPreview','width=1000,height=800,noopener'); return false;">Lihat Lampiran</a></div>
                                    @endif
                                @endif
                            </td>
                            <td>{{ data_get($r,'category.name','-') }}</td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    <span style="color:#999;font-style:italic">Anonim</span>
                                @else
                                    {{ data_get($r, 'resident.user.username') ?? data_get($r, 'user.username') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    <span style="color:#999;font-style:italic">Anonim</span>
                                @else
                                    {{ data_get($r, 'resident.user.name') ?? data_get($r, 'user.name') ?? data_get($r, 'resident.name') ?? '—' }}
                                @endif
                            </td>
                            <td>
                                @if(data_get($r, 'is_anonymous'))
                                    Anonim
                                @else
                                    {{ $r->reporter_email ?? data_get($r, 'resident.user.email') ?? data_get($r, 'user.email') ?? '—' }}
                                @endif
                            </td>
                            <td style="display:flex;align-items:center;gap:8px">
                                @if($r->assignedTo)
                                    @php($ass = $r->assignedTo)
                                            <x-avatar :model="$ass" size="36" />
                                    <div style="min-width:0">
                                        <div style="font-weight:600">{{ $ass->username ?? $ass->name }}</div>
                                        @if($r->assigned_at)
                                            <div class="small-muted">{{ optional($r->assigned_at)->format('d M Y H:i') }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="small-muted">—</span>
                                @endif
                            </td>
                            <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
                            <td style="white-space:nowrap">
                                <div style="display:flex;gap:4px;align-items:center">
                                    <a href="{{ route('reports.show', $r->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-secondary" title="Cetak" onclick="window.open('{{ route('reports.print', $r->id) }}','printOne','width=900,height=700,noopener'); return false;">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @if(auth()->check() && auth()->user()->hasRole('admin'))
                                        <form action="{{ route('reports.destroy', $r->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="small-muted">Belum ada data.</td></tr>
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

    <script>
        function toggleFilterReports() {
            const filterSection = document.getElementById('advancedFilterReports');
            if (filterSection.style.display === 'none' || filterSection.style.display === '') {
                filterSection.style.display = 'block';
            } else {
                filterSection.style.display = 'none';
            }
        }
    </script>
    
    <style>
        /* Override z-index untuk halaman ini - dropdown HARUS di atas */
        .profile-dropdown,
        .profile-dropdown-content {
            z-index: 999999 !important;
        }
        
        #advancedFilterReports,
        #reportFilterForm,
        .card-app,
        .table-responsive {
            z-index: 1 !important;
        }
    </style>
@endsection
