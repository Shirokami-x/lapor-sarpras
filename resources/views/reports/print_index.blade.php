<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Daftar Pengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;padding:20px;color:#111}
        table{width:100%;border-collapse:collapse}
        th,td{padding:8px 10px;border:1px solid #e5e7eb;text-align:left}
        th{background:#f8fafc}
        .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
        .badge{display:inline-block;padding:4px 8px;border-radius:999px;background:#f1f5f9}
        @media print{.no-print{display:none}; body{padding:0}}
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">Daftar Pengaduan</h2>
        <button class="no-print" onclick="window.print()">Print</button>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:100px">Kode</th>
                <th>Judul</th>
                <th style="width:160px">Kategori</th>
                <th style="width:180px">Pelapor</th>
                <th style="width:220px">Email</th>
                <th style="width:160px">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $r)
                <tr>
                    <td><span class="badge">{{ $r->code ?? ('#'.$r->id) }}</span></td>
                    <td>{{ $r->title }}</td>
                    <td>{{ data_get($r,'category.name','-') }}</td>
                    <td>{{ data_get($r,'resident.name') ?? data_get($r,'user.name') ?? '—' }}</td>
                    <td>{{ data_get($r,'resident.email') ?? data_get($r,'user.email') ?? '—' }}</td>
                    <td>{{ optional($r->created_at)->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
