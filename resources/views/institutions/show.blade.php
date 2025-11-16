@extends('layouts.app')

@section('content')
<div class="card-app">
    <div style="margin-bottom:20px;display:flex;justify-content:space-between;align-items:center">
        <a href="{{ route('admin.institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <div style="display:flex;gap:8px">
            <a href="{{ route('admin.institutions.edit', $institution) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form method="POST" action="{{ route('admin.institutions.destroy', $institution) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus instansi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="card-app" style="padding:24px">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px">
            <div>
                <h3 class="page-title" style="margin:0">{{ $institution->name }}</h3>
                <div style="margin-top:8px;display:flex;gap:12px">
                    <span class="badge" style="background:{{ $institution->is_active ? '#10b981':'#ef4444' }};color:white;padding:4px 12px;border-radius:12px;font-size:12px">
                        {{ $institution->is_active ? 'Aktif':'Tidak Aktif' }}
                    </span>
                    <span class="badge" style="background:#3b82f6;color:white;padding:4px 12px;border-radius:12px;font-size:12px">
                        {{ ucfirst($institution->type) }}
                    </span>
                    @if($institution->category)
                        <span class="badge" style="background:#8b5cf6;color:white;padding:4px 12px;border-radius:12px;font-size:12px">
                            {{ $institution->category }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:24px">
            @if($institution->province || $institution->city || $institution->district)
                <div>
                    <h4 style="font-size:14px;color:#666;margin:0 0 8px 0">
                        <i class="fas fa-map-marker-alt"></i> Lokasi
                    </h4>
                    <div style="color:#111">
                        @if($institution->province)
                            <div>{{ $institution->province }}</div>
                        @endif
                        @if($institution->city)
                            <div>{{ $institution->city }}</div>
                        @endif
                        @if($institution->district)
                            <div>{{ $institution->district }}</div>
                        @endif
                    </div>
                </div>
            @endif

            @if($institution->phone || $institution->email || $institution->website)
                <div>
                    <h4 style="font-size:14px;color:#666;margin:0 0 8px 0">
                        <i class="fas fa-phone"></i> Kontak
                    </h4>
                    <div style="color:#111">
                        @if($institution->phone)
                            <div style="margin-bottom:4px">
                                <i class="fas fa-phone-alt" style="width:16px;color:#666"></i> {{ $institution->phone }}
                            </div>
                        @endif
                        @if($institution->email)
                            <div style="margin-bottom:4px">
                                <i class="fas fa-envelope" style="width:16px;color:#666"></i> 
                                <a href="mailto:{{ $institution->email }}" style="color:#3b82f6">{{ $institution->email }}</a>
                            </div>
                        @endif
                        @if($institution->website)
                            <div>
                                <i class="fas fa-globe" style="width:16px;color:#666"></i> 
                                <a href="{{ $institution->website }}" target="_blank" style="color:#3b82f6">{{ $institution->website }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if($institution->address)
            <div style="margin-bottom:24px">
                <h4 style="font-size:14px;color:#666;margin:0 0 8px 0">
                    <i class="fas fa-building"></i> Alamat Lengkap
                </h4>
                <div style="color:#111">{{ $institution->address }}</div>
            </div>
        @endif

        @if($institution->description)
            <div style="margin-bottom:24px">
                <h4 style="font-size:14px;color:#666;margin:0 0 8px 0">
                    <i class="fas fa-info-circle"></i> Deskripsi
                </h4>
                <div style="color:#111;line-height:1.6">{{ $institution->description }}</div>
            </div>
        @endif

        <div style="border-top:1px solid #e5e7eb;padding-top:16px;margin-top:24px">
            <h4 style="font-size:14px;color:#666;margin:0 0 8px 0">
                <i class="fas fa-clock"></i> Informasi Waktu
            </h4>
            <div style="color:#666;font-size:13px">
                <div>Dibuat: {{ $institution->created_at->format('d M Y H:i') }}</div>
                <div>Terakhir Diperbarui: {{ $institution->updated_at->format('d M Y H:i') }}</div>
            </div>
        </div>
    </div>

    <div class="card-app" style="padding:24px;margin-top:20px">
        <h4 style="margin:0 0 16px 0">
            <i class="fas fa-file-alt"></i> Laporan yang Diteruskan ke Instansi Ini
            <span style="background:#e5e7eb;padding:2px 8px;border-radius:12px;font-size:13px;margin-left:8px">
                {{ $institution->forwardedReports->count() }}
            </span>
        </h4>

        @if($institution->forwardedReports->isEmpty())
            <div style="text-align:center;padding:40px 20px;color:#666">
                <i class="fas fa-inbox" style="font-size:48px;color:#d1d5db;margin-bottom:12px"></i>
                <p style="margin:0">Belum ada laporan yang diteruskan ke instansi ini</p>
            </div>
        @else
            <div style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse">
                    <thead>
                        <tr style="background:#f9fafb;border-bottom:2px solid #e5e7eb">
                            <th style="padding:12px;text-align:left;font-size:13px;color:#666">No. Laporan</th>
                            <th style="padding:12px;text-align:left;font-size:13px;color:#666">Judul</th>
                            <th style="padding:12px;text-align:left;font-size:13px;color:#666">Kategori</th>
                            <th style="padding:12px;text-align:left;font-size:13px;color:#666">Diteruskan</th>
                            <th style="padding:12px;text-align:left;font-size:13px;color:#666">Catatan</th>
                            <th style="padding:12px;text-align:center;font-size:13px;color:#666">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($institution->forwardedReports as $report)
                            <tr style="border-bottom:1px solid #e5e7eb">
                                <td style="padding:12px;font-weight:600">
                                    {{ $report->report_number ?? '#'.$report->id }}
                                </td>
                                <td style="padding:12px">{{ $report->title }}</td>
                                <td style="padding:12px">
                                    <span style="background:#f3f4f6;padding:4px 8px;border-radius:4px;font-size:12px">
                                        {{ $report->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td style="padding:12px;font-size:13px;color:#666">
                                    {{ $report->forwarded_at ? $report->forwarded_at->format('d M Y') : '-' }}
                                </td>
                                <td style="padding:12px;font-size:13px;max-width:200px">
                                    {{ Str::limit($report->forwarding_notes, 50) ?: '-' }}
                                </td>
                                <td style="padding:12px;text-align:center">
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info" style="padding:4px 12px;font-size:12px">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
