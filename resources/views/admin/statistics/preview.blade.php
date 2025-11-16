@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Preview Laporan Statistik</h1>
            <p class="text-gray-600 mt-1">Preview sebelum mencetak atau mengunduh laporan</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('statistics.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition duration-200">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <a href="{{ route('statistics.pdf', request()->all()) }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition duration-200">
                <i class="fas fa-file-pdf"></i>
                Download PDF
            </a>
        </div>
    </div>

    <!-- Filter Info Card -->
    @if(request()->hasAny(['month', 'category', 'status', 'date_from', 'date_to']))
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-blue-800 mb-2 flex items-center gap-2">
            <i class="fas fa-filter"></i>
            Filter yang Diterapkan:
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
            @if(request('month'))
            <div>
                <span class="text-blue-600 font-medium">Bulan:</span>
                <span class="text-gray-700">{{ \Carbon\Carbon::parse(request('month') . '-01')->format('F Y') }}</span>
            </div>
            @endif
            
            @if(request('category'))
            <div>
                <span class="text-blue-600 font-medium">Kategori:</span>
                <span class="text-gray-700">{{ \App\Models\ReportCategory::find(request('category'))->name ?? 'N/A' }}</span>
            </div>
            @endif
            
            @if(request('status'))
            <div>
                <span class="text-blue-600 font-medium">Status:</span>
                <span class="text-gray-700">{{ request('status') }}</span>
            </div>
            @endif
            
            @if(request('date_from'))
            <div>
                <span class="text-blue-600 font-medium">Dari Tanggal:</span>
                <span class="text-gray-700">{{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}</span>
            </div>
            @endif
            
            @if(request('date_to'))
            <div>
                <span class="text-blue-600 font-medium">Sampai Tanggal:</span>
                <span class="text-gray-700">{{ \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') }}</span>
            </div>
            @endif
        </div>
    </div>
    @else
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
        <p class="text-gray-600 flex items-center gap-2">
            <i class="fas fa-info-circle"></i>
            Tidak ada filter yang diterapkan - menampilkan semua data
        </p>
    </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Laporan -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Laporan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $summary['total'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-clipboard-list text-blue-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Menunggu Review -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Menunggu Review</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $summary['pending'] }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Proses -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Proses</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $summary['in_progress'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-spinner text-blue-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Selesai</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $summary['completed'] }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Status Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-blue-500"></i>
                Statistik Berdasarkan Status
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($status_stats as $stat)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $stat->status }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 text-right">{{ $stat->total }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                {{ $summary['total'] > 0 ? number_format(($stat->total / $summary['total']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-sm text-gray-500 text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-bar text-green-500"></i>
                Statistik Berdasarkan Kategori
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($category_stats as $stat)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $stat->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 text-right">{{ $stat->total }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                {{ $summary['total'] > 0 ? number_format(($stat->total / $summary['total']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-sm text-gray-500 text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Monthly Trend -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line text-purple-500"></i>
            Trend Laporan Bulanan
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah Laporan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($monthly_stats as $stat)
                    <tr>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $stat->month)->format('F Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 text-right">{{ $stat->total }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-4 py-3 text-sm text-gray-500 text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Reports -->
    @if($recent_reports->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-list text-indigo-500"></i>
            Laporan Terbaru ({{ $recent_reports->count() }} laporan)
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pelapor</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recent_reports as $report)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $report->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $report->resident->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $report->category->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ Str::limit($report->description, 50) }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $statusColor = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'delivered' => 'bg-yellow-100 text-yellow-800',
                                    'in_progres' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                                $statusLabel = [
                                    'pending' => 'Menunggu Review',
                                    'delivered' => 'Menunggu Review',
                                    'in_progres' => 'Proses',
                                    'completed' => 'Selesai',
                                    'rejected' => 'Ditolak'
                                ];
                                $dbStatus = $report->latestStatus->status ?? 'pending';
                                $status = $statusLabel[$dbStatus] ?? 'Menunggu Review';
                                $colorClass = $statusColor[$dbStatus] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colorClass }}">
                                {{ $status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Action Buttons Footer -->
    <div class="mt-8 flex justify-center gap-4">
        <a href="{{ route('statistics.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition duration-200">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Filter
        </a>
        <a href="{{ route('statistics.pdf', request()->all()) }}" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition duration-200">
            <i class="fas fa-file-pdf"></i>
            Download PDF
        </a>
    </div>
</div>
@endsection
