@extends('layouts.app')
@section('content')
    <div class="card-app">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h3 class="page-title" style="margin:0">Kerjakan Pengaduan {{ $report->code ?? ('#'.$report->id) }}</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('reports.show', $report->id) }}" class="btn btn-secondary">Kembali</a>
            </div>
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

        <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Judul</div>
                <div><strong>{{ $report->title }}</strong></div>
                <div class="small-muted">Kategori</div>
                <div>{{ data_get($report,'category.name','-') }}</div>
                <div class="small-muted" style="margin-top:8px">Pelapor</div>
                <div>
                    @if(data_get($report, 'is_anonymous'))
                        Anonim
                    @else
                        {{ data_get($report, 'resident.user.username') ?? data_get($report, 'user.username') ?? '—' }}
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Email</div>
                <div>
                    @if(data_get($report, 'is_anonymous'))
                        Anonim
                    @else
                        {{ $report->reporter_email ?? data_get($report, 'resident.user.email') ?? data_get($report, 'user.email') ?? '—' }}
                    @endif
                </div>
                <div class="small-muted" style="margin-top:8px">Tanggal</div>
                <div>{{ optional($report->created_at)->format('Y-m-d H:i') }}</div>
                <div class="small-muted" style="margin-top:8px">Diteruskan ke</div>
                <div>{{ optional($report->assignedTo)->username ?? optional($report->assignedTo)->name ?? '—' }}</div>
            </div>
            <div class="card-app" style="padding:12px">
                <div class="small-muted">Deskripsi</div>
                <div>{{ $report->description }}</div>
            </div>
        </div>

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
            <h4 style="margin:0 0 10px 0">Progres Pengerjaan</h4>
            @if($report->statuses && $report->statuses->count())
                <div style="display:grid;gap:8px">
                    @foreach($report->statuses->sortBy('created_at') as $st)
                        <div style="border:1px solid #e5e7eb;border-radius:8px;padding:10px">
                            <div class="small-muted" style="display:flex;justify-content:space-between;gap:8px">
                                <span>Status: <strong>{{ $st->status }}</strong></span>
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
                <div class="small-muted">Belum ada progres.</div>
            @endif
        </div>

        <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:12px">
            <div class="card-app" style="padding:12px">
                <h4 style="margin:0 0 8px 0">Tambah Progres</h4>
                <form method="POST" action="{{ route('reports.progress', $report->id) }}" enctype="multipart/form-data" style="display:grid;gap:10px">
                    @csrf
                    <div>
                        <label class="small-muted">Deskripsi Progres <span style="color:#ef4444">*</span></label>
                        <textarea name="description" required rows="3" class="form-control" style="width:100%;padding:8px;border-radius:8px;border:1px solid #e6e6e6">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="small-muted">Lampiran Bukti (opsional)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div>
                        <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i> Kirim Progres</button>
                    </div>
                </form>
            </div>
            <div class="card-app" style="padding:12px">
                <h4 style="margin:0 0 8px 0">Tandai Selesai</h4>
                <form method="POST" action="{{ route('reports.complete', $report->id) }}" enctype="multipart/form-data" style="display:grid;gap:10px">
                    @csrf
                    <div>
                        <label class="small-muted">Ringkasan Penyelesaian <span style="color:#ef4444">*</span></label>
                        <textarea name="description" required rows="3" class="form-control" style="width:100%;padding:8px;border-radius:8px;border:1px solid #e6e6e6">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="small-muted">Lampiran Bukti (opsional)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div>
                        <button class="btn btn-primary" type="submit"><i class="fas fa-check"></i> Tandai Selesai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
