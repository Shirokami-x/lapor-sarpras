@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Detail Laporan {{ $report->code ?? ('#'.$report->id) }}</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('my.reports.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Judul</div>
                <div><strong>{{ $report->title }}</strong></div>
                <div class="small-muted" style="margin-top:8px">Kategori</div>
                <div>
                    {{ data_get($report,'category.name','-') }}
                    @if($report->custom_category)
                        <span style="color:#666;font-size:0.9em"> → {{ $report->custom_category }}</span>
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Status Terakhir</div>
                @php($last = $report->statuses ? $report->statuses->sortBy('created_at')->last() : null)
                @php(
                    $lastLabel = match(optional($last)->status) {
                        'in_progres' => 'Sedang dikerjakan',
                        'completed' => 'Selesai',
                        'rejected' => 'Ditolak',
                        'delivered' => 'Terkirim',
                        default => (optional($last)->status ?? 'Menunggu'),
                    }
                )
                <div>
                    @if(optional($last)->status === 'in_progres')
                        <span class="badge" style="background:#fde68a;color:#78350f">{{ $lastLabel }}</span>
                        <span class="small-muted">oleh {{ optional($report->assignedTo)->username ?? optional($report->assignedTo)->name ?? 'petugas' }}</span>
                    @elseif(optional($last)->status === 'completed')
                        <span class="badge" style="background:#bbf7d0;color:#14532d">{{ $lastLabel }}</span>
                    @elseif(optional($last)->status === 'rejected')
                        <span class="badge" style="background:#fecaca;color:#7f1d1d">{{ $lastLabel }}</span>
                    @else
                        <span class="badge">{{ $lastLabel }}</span>
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Tanggal Buat</div>
                <div>{{ optional($report->created_at)->format('Y-m-d H:i') }}</div>
            </div>
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Deskripsi</div>
                <div>{{ $report->description }}</div>
            </div>
        </div>

        {{-- Lokasi Kejadian --}}
        @if($report->address || $report->location_text || ($report->latitude && $report->longitude))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <div class="small-muted" style="margin-bottom:8px">
                    <i class="fas fa-map-marker-alt"></i> Lokasi Kejadian
                </div>
                @if($report->address)
                    <div style="margin-bottom:6px">
                        <strong>Alamat:</strong> {{ $report->address }}
                    </div>
                @endif
                @if($report->location_text)
                    <div style="margin-bottom:6px">
                        <strong>Detail Lokasi:</strong> {{ $report->location_text }}
                    </div>
                @endif
                @if($report->latitude && $report->longitude)
                    <div style="margin-bottom:6px">
                        <strong>Koordinat:</strong> {{ $report->latitude }}, {{ $report->longitude }}
                        <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" 
                           target="_blank" 
                           class="btn btn-sm btn-info" 
                           style="margin-left:8px;display:inline-flex;align-items:center;gap:6px;padding:4px 10px;font-size:0.85rem">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if(!empty($report->image))
            <div class="card-app" style="padding:12px;margin-top:12px">
                <div class="small-muted">Lampiran</div>
                @php(
                    $img =
                        \Illuminate\Support\Str::startsWith($report->image, ['http://','https://','data:'])
                            ? $report->image
                            : (\Illuminate\Support\Facades\Storage::disk('public')->exists($report->image)
                                ? route('attachments.show', ['path' => ltrim($report->image, '/\\')])
                                : null)
                )
                @if($img)
                    <a href="{{ $img }}" target="_blank" onclick="window.open('{{ $img }}','imgPreview','width=1000,height=800,noopener'); return false;">
                        <img src="{{ $img }}" alt="Lampiran" style="max-width:420px;border-radius:8px;border:1px solid #e6e6e6">
                    </a>
                @else
                    <div class="small-muted">—</div>
                @endif
            </div>
        @endif

        <div class="card-app" style="padding:12px;margin-top:12px">
            <h4 style="margin:0 0 10px 0">Histori Status</h4>
            @if($report->statuses && $report->statuses->count())
                <div style="display:grid;gap:8px">
                    @foreach($report->statuses->sortBy('created_at') as $st)
                        @php(
                            $label = match($st->status) {
                                'in_progres' => 'Sedang dikerjakan',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                'delivered' => 'Terkirim',
                                default => $st->status,
                            }
                        )
                        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:10px">
                            <div class="small-muted" style="display:flex;justify-content:space-between;gap:8px">
                                <span>Status: <strong>{{ $label }}</strong></span>
                                <span>{{ optional($st->created_at)->format('Y-m-d H:i') }}</span>
                            </div>
                            <div style="margin-top:6px">{{ $st->description }}</div>
                            @if(!empty($st->image))
                                @php(
                                    $pimg =
                                        \Illuminate\Support\Str::startsWith($st->image, ['http://','https://','data:'])
                                            ? $st->image
                                            : (\Illuminate\Support\Facades\Storage::disk('public')->exists($st->image)
                                                ? route('attachments.show', ['path' => ltrim($st->image, '/\\')])
                                                : null)
                                )
                                @if($pimg)
                                    <div style="margin-top:8px">
                                        <a href="{{ $pimg }}" target="_blank" onclick="window.open('{{ $pimg }}','imgPreview','width=1000,height=800,noopener'); return false;">
                                            <img src="{{ $pimg }}" alt="Bukti" style="max-width:260px;border-radius:8px;border:1px solid #e6e6e6">
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="small-muted">Belum ada histori.</div>
            @endif
        </div>
    </div>
@endsection
