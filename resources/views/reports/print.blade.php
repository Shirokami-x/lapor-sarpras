<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Pengaduan {{ $report->code ?? ('#'.$report->id) }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;padding:20px;color:#111}
        .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
        .muted{color:#6b7280}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .section{border:1px solid #e5e7eb;border-radius:8px;padding:12px;margin-bottom:12px}
        .label{font-size:.9rem;color:#6b7280}
        .value{font-weight:600}
        img.preview{max-width:240px;border-radius:8px;border:1px solid #e5e7eb}
        @media print{
            .no-print{display:none}
            body{padding:0}
            .section{page-break-inside:avoid}
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">Pengaduan {{ $report->code ?? ('#'.$report->id) }}</h2>
        <button class="no-print" onclick="window.print()">Print</button>
    </div>

    <div class="section">
        <div class="grid">
            <div>
                <div class="label">Judul</div>
                <div class="value">{{ $report->title }}</div>
            </div>
            <div>
                <div class="label">Kategori</div>
                <div class="value">{{ $report->category->name ?? '-' }}</div>
            </div>
            <div>
                <div class="label">Pelapor</div>
                <div class="value">{{ $report->reporter_username ?? ($report->is_anonymous ? 'Anonim' : '—') }}</div>
            </div>
            <div>
                <div class="label">Tanggal</div>
                <div class="value">{{ optional($report->created_at)->format('Y-m-d H:i') }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="label">Deskripsi</div>
        <div>{{ $report->description }}</div>
    </div>

    @if(!empty($report->image))
    <div class="section">
        <div class="label">Lampiran</div>
        @php(
            $img =
                \Illuminate\Support\Str::startsWith($report->image, ['http://','https://','data:'])
                    ? $report->image
                    : (\Illuminate\Support\Facades\Storage::disk('public')->exists($report->image)
                        ? route('attachments.show', ['path' => ltrim($report->image, '/\\')])
                        : null)
        )
        @if($img)
            <img class="preview" src="{{ $img }}" alt="Lampiran">
        @else
            <div class="muted">—</div>
        @endif
    </div>
    @endif
</body>
</html>
