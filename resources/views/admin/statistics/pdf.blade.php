<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Statistik Pengaduan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333333;
            background-color: #ffffff;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 3px solid #0ea5a4;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #0ea5a4;
        }
        .header p {
            font-size: 14px;
            color: #666;
        }
        .info-box {
            background-color: #f8fafa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #0ea5a4;
        }
        .info-box strong {
            color: #0ea5a4;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .stats-row {
            display: table-row;
        }
        .stat-card {
            display: table-cell;
            width: 20%;
            padding: 15px;
            border: 1px solid #e6e6e6;
            text-align: center;
            background-color: #ffffff;
        }
        .stat-card .label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-card .value {
            font-size: 28px;
            font-weight: bold;
            color: #0ea5a4;
        }
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #0ea5a4;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e6e6e6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        table th {
            background-color: #0ea5a4 !important;
            color: #ffffff !important;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e6e6e6;
            background-color: #ffffff;
            color: #333333;
        }
        table tr:nth-child(even) td {
            background-color: #f8fafa !important;
        }
        table tr:nth-child(odd) td {
            background-color: #ffffff !important;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e6e6e6;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-info { background: #dbeafe; color: #2563eb; }
        .badge-success { background: #d1fae5; color: #059669; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .two-column {
            display: table;
            width: 100%;
        }
        .column {
            display: table-cell;
            width: 50%;
            padding: 0 10px;
        }
        .chart-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .chart-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #e6e6e6;
            border-radius: 5px;
            padding: 10px;
            background: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 LAPORAN STATISTIK PENGADUAN</h1>
        <p>Sistem Pelaporan Sarana dan Prasarana</p>
    </div>

    <div class="info-box">
        <p><strong>Tanggal Cetak:</strong> {{ $generated_at }}</p>
        <p><strong>Total Laporan:</strong> {{ $total_reports }} laporan</p>
    </div>

    {{-- Filter Information --}}
    @if(request()->hasAny(['month', 'category', 'status', 'date_from', 'date_to']))
    <div class="info-box" style="border-left-color:#3b82f6;background:#eff6ff">
        <p style="margin-bottom:10px"><strong style="color:#3b82f6">Filter yang Diterapkan:</strong></p>
        <div style="margin-left:15px">
            @if(request('month'))
                <p>• <strong>Bulan:</strong> {{ \Carbon\Carbon::parse(request('month') . '-01')->format('F Y') }}</p>
            @endif
            @if(request('category'))
                <p>• <strong>Kategori:</strong> {{ \App\Models\ReportCategory::find(request('category'))->name ?? 'N/A' }}</p>
            @endif
            @if(request('status'))
                <p>• <strong>Status:</strong> {{ request('status') }}</p>
            @endif
            @if(request('date_from'))
                <p>• <strong>Dari Tanggal:</strong> {{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}</p>
            @endif
            @if(request('date_to'))
                <p>• <strong>Sampai Tanggal:</strong> {{ \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') }}</p>
            @endif
        </div>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="section">
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-card">
                    <div class="label">Total Laporan</div>
                    <div class="value">{{ $total_reports }}</div>
                </div>
                <div class="stat-card">
                    <div class="label">Menunggu</div>
                    <div class="value" style="color:#d97706">{{ $pending_reports }}</div>
                </div>
                <div class="stat-card">
                    <div class="label">Proses</div>
                    <div class="value" style="color:#2563eb">{{ $in_progress_reports }}</div>
                </div>
                <div class="stat-card">
                    <div class="label">Selesai</div>
                    <div class="value" style="color:#059669">{{ $completed_reports }}</div>
                </div>
                <div class="stat-card">
                    <div class="label">Ditolak</div>
                    <div class="value" style="color:#dc2626">{{ $rejected_reports ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Visualisasi --}}
    @if(isset($charts) && is_array($charts) && count($charts) > 0)
    <div class="section">
        <h3 class="section-title">📊 Visualisasi Data</h3>
        
        <div class="two-column">
            @if(isset($charts['status_chart']) && $charts['status_chart'])
            <div class="column">
                <h4 style="text-align:center;margin-bottom:10px;font-size:14px;color:#0ea5a4">Laporan per Status</h4>
                <div style="text-align:center">
                    <img src="{{ $charts['status_chart'] }}" alt="Status Chart" style="max-width:100%;height:auto;max-height:250px">
                </div>
            </div>
            @endif
            
            @if(isset($charts['category_chart']) && $charts['category_chart'])
            <div class="column">
                <h4 style="text-align:center;margin-bottom:10px;font-size:14px;color:#0ea5a4">Laporan per Kategori</h4>
                <div style="text-align:center">
                    <img src="{{ $charts['category_chart'] }}" alt="Category Chart" style="max-width:100%;height:auto;max-height:250px">
                </div>
            </div>
            @endif
        </div>
        
        @if(isset($charts['monthly_chart']) && $charts['monthly_chart'])
        <div style="margin-top:20px;page-break-inside:avoid">
            <h4 style="text-align:center;margin-bottom:10px;font-size:14px;color:#0ea5a4">Tren Laporan Bulanan</h4>
            <div style="text-align:center">
                <img src="{{ $charts['monthly_chart'] }}" alt="Monthly Chart" style="max-width:100%;height:auto;max-height:300px">
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Laporan per Status --}}
    <div class="section">
        <h3 class="section-title">Laporan Berdasarkan Status</h3>
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th style="text-align:center">Jumlah</th>
                    <th style="text-align:right">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($status_stats as $stat)
                <tr>
                    <td>
                        @if($stat->status === 'Menunggu')
                            <span class="badge badge-warning">{{ $stat->status }}</span>
                        @elseif($stat->status === 'Proses')
                            <span class="badge badge-info">{{ $stat->status }}</span>
                        @elseif($stat->status === 'Selesai')
                            <span class="badge badge-success">{{ $stat->status }}</span>
                        @else
                            <span class="badge badge-danger">{{ $stat->status }}</span>
                        @endif
                    </td>
                    <td style="text-align:center"><strong>{{ $stat->total }}</strong></td>
                    <td style="text-align:right">{{ $total_reports > 0 ? number_format(($stat->total / $total_reports) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Laporan per Kategori --}}
    <div class="section">
        <h3 class="section-title">Laporan Berdasarkan Kategori</h3>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th style="text-align:center">Jumlah</th>
                    <th style="text-align:right">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($category_stats as $stat)
                <tr>
                    <td>{{ $stat->name }}</td>
                    <td style="text-align:center"><strong>{{ $stat->total }}</strong></td>
                    <td style="text-align:right">{{ $total_reports > 0 ? number_format(($stat->total / $total_reports) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tren Bulanan --}}
    <div class="section">
        <h3 class="section-title">Tren Laporan Bulanan (12 Bulan Terakhir)</h3>
        <table>
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th style="text-align:right">Jumlah Laporan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthly_stats as $stat)
                @php
                    [$year, $month] = explode('-', $stat->month);
                    $monthName = date('F Y', mktime(0, 0, 0, $month, 1, $year));
                @endphp
                <tr>
                    <td>{{ $monthName }}</td>
                    <td style="text-align:right"><strong>{{ $stat->total }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis oleh Sistem Pelaporan SARPRAS</p>
        <p>© {{ date('Y') }} Lapor SARPRAS. All rights reserved.</p>
    </div>
</body>
</html>
