@extends('layouts.app')

@section('content')
<div class="container-app">
    <header style="margin-bottom:24px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
            <div>
                <h2 class="page-title" style="margin:0 0 4px 0">📊 Laporan & Statistik</h2>
                <p class="muted" style="margin:0">Data statistik pengaduan secara real-time</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <button onclick="refreshData()" class="btn btn-info" title="Refresh Data">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button onclick="toggleFilter()" class="btn btn-secondary" title="Toggle Filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </header>

    {{-- Filter Section --}}
    <div id="filterSection" class="card-app" style="margin-bottom:24px;display:none">
        <h4 style="margin:0 0 16px 0;display:flex;align-items:center;gap:8px">
            <i class="fas fa-filter" style="color:#0ea5a4"></i>
            Filter Laporan
        </h4>
        <form id="filterForm">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:16px">
                {{-- Month Filter --}}
                <div>
                    <label for="month" style="display:block;margin-bottom:4px;font-size:14px;font-weight:500">Bulan</label>
                    <select name="month" id="month" class="form-control" style="width:100%">
                        <option value="">Semua Bulan</option>
                        @for($i = 0; $i < 12; $i++)
                            @php
                                $date = now()->subMonths($i);
                                $value = $date->format('Y-m');
                                $label = $date->format('F Y');
                            @endphp
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endfor
                    </select>
                </div>

                {{-- Category Filter --}}
                <div>
                    <label for="category" style="display:block;margin-bottom:4px;font-size:14px;font-weight:500">Kategori</label>
                    <select name="category" id="category" class="form-control" style="width:100%">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\ReportCategory::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label for="status" style="display:block;margin-bottom:4px;font-size:14px;font-weight:500">Status</label>
                    <select name="status" id="status" class="form-control" style="width:100%">
                        <option value="">Semua Status</option>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>

                {{-- Date From --}}
                <div>
                    <label for="date_from" style="display:block;margin-bottom:4px;font-size:14px;font-weight:500">Dari Tanggal</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" style="width:100%">
                </div>

                {{-- Date To --}}
                <div>
                    <label for="date_to" style="display:block;margin-bottom:4px;font-size:14px;font-weight:500">Sampai Tanggal</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" style="width:100%">
                </div>
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <button type="button" onclick="resetFilter()" class="btn btn-secondary">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <button type="button" onclick="applyFilter()" class="btn btn-primary">
                    <i class="fas fa-check"></i> Terapkan Filter
                </button>
                <button type="button" onclick="downloadPDF()" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </button>
            </div>
        </form>
    </div>

    {{-- Loading Indicator --}}
    <div id="loadingIndicator" style="display:none;text-align:center;padding:40px">
        <i class="fas fa-spinner fa-spin" style="font-size:48px;color:#0ea5a4"></i>
        <p style="margin-top:16px;color:#6b7280">Memuat data...</p>
    </div>

    {{-- Statistik Cards --}}
    <div id="statsCards" class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(240px,100%),1fr));gap:16px;margin-bottom:24px;max-width:100%">
        <div class="stat-card" style="background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:20px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:#e0e7ff;color:#4f46e5;width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-file-alt" style="font-size:24px"></i>
                </div>
                <div>
                    <div class="small-muted">Total Laporan</div>
                    <h3 style="margin:4px 0 0 0;font-size:28px" id="totalReports">0</h3>
                </div>
            </div>
        </div>

        <div class="stat-card" style="background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:20px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:#fef3c7;color:#d97706;width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-clock" style="font-size:24px"></i>
                </div>
                <div>
                    <div class="small-muted">Menunggu</div>
                    <h3 style="margin:4px 0 0 0;font-size:28px" id="pendingReports">0</h3>
                </div>
            </div>
        </div>

        <div class="stat-card" style="background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:20px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:#dbeafe;color:#2563eb;width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-tasks" style="font-size:24px"></i>
                </div>
                <div>
                    <div class="small-muted">Dalam Proses</div>
                    <h3 style="margin:4px 0 0 0;font-size:28px" id="inProgressReports">0</h3>
                </div>
            </div>
        </div>

        <div class="stat-card" style="background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:20px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:#d1fae5;color:#059669;width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-check-circle" style="font-size:24px"></i>
                </div>
                <div>
                    <div class="small-muted">Selesai</div>
                    <h3 style="margin:4px 0 0 0;font-size:28px" id="completedReports">0</h3>
                </div>
            </div>
        </div>

        <div class="stat-card" style="background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:20px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="background:#fee2e2;color:#dc2626;width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-times-circle" style="font-size:24px"></i>
                </div>
                <div>
                    <div class="small-muted">Ditolak</div>
                    <h3 style="margin:4px 0 0 0;font-size:28px" id="rejectedReports">0</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(400px,100%),1fr));gap:20px;margin-bottom:24px;max-width:100%">
        {{-- Status Chart --}}
        <div class="card-app">
            <h4 style="margin:0 0 16px 0;display:flex;align-items:center;gap:8px">
                <i class="fas fa-chart-pie" style="color:#0ea5a4"></i>
                Laporan per Status
            </h4>
            <div style="position:relative;max-width:100%">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        {{-- Category Chart --}}
        <div class="card-app">
            <h4 style="margin:0 0 16px 0;display:flex;align-items:center;gap:8px">
                <i class="fas fa-chart-bar" style="color:#0ea5a4"></i>
                Laporan per Kategori
            </h4>
            <div style="position:relative;max-width:100%">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Monthly Trend Chart --}}
    <div class="card-app" style="margin-bottom:24px;max-width:100%">
        <h4 style="margin:0 0 16px 0;display:flex;align-items:center;gap:8px">
            <i class="fas fa-chart-line" style="color:#0ea5a4"></i>
            Tren Laporan Bulanan (12 Bulan Terakhir)
        </h4>
        <div style="position:relative;max-width:100%">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    {{-- Recent Reports Table --}}
    <div class="card-app">
        <h4 style="margin:0 0 16px 0;display:flex;align-items:center;gap:8px">
            <i class="fas fa-history" style="color:#0ea5a4"></i>
            Laporan Terbaru
        </h4>
        <div class="table-responsive">
            <table class="table-app" id="recentReportsTable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody id="recentReportsBody">
                    <tr>
                        <td colspan="5" style="text-align:center;padding:40px;color:#6b7280">
                            <i class="fas fa-spinner fa-spin"></i> Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Container --}}
        <div id="recentReportsPagination" style="margin-top:20px"></div>
    </div>
</div>

{{-- Chart.js Library --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
let statusChart, categoryChart, monthlyChart;
let autoRefreshInterval;

// Status color mapping
const statusColors = {
    'Menunggu Review': '#f59e0b',
    'Proses': '#3b82f6',
    'Selesai': '#10b981',
    'Ditolak': '#ef4444'
};

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    
    // Auto refresh setiap 30 detik
    autoRefreshInterval = setInterval(loadStatistics, 30000);
});

function loadStatistics() {
    // Show loading
    const loadingIndicator = document.getElementById('loadingIndicator');
    if (loadingIndicator) loadingIndicator.style.display = 'block';
    
    // Get filter values
    const filters = {
        month: document.getElementById('month')?.value || '',
        category: document.getElementById('category')?.value || '',
        status: document.getElementById('status')?.value || '',
        date_from: document.getElementById('date_from')?.value || '',
        date_to: document.getElementById('date_to')?.value || ''
    };
    
    // Build query string
    const queryParams = new URLSearchParams();
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            queryParams.append(key, filters[key]);
        }
    });
    
    const url = '{{ route('statistics.data') }}' + (queryParams.toString() ? '?' + queryParams.toString() : '');
    console.log('Fetching statistics data from:', url);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
        .then(response => {
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Response text:', text);
                    throw new Error(`HTTP error! status: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data);
            
            if (data.success) {
                console.log('Data is successful, updating charts...');
                
                updateSummaryCards(data.data.summary);
                updateStatusChart(data.data.status_stats);
                updateCategoryChart(data.data.category_stats);
                updateMonthlyChart(data.data.monthly_stats);
                updateRecentReportsTable(data.data.recent_reports);
                
                // Show notification if no data found with active filters
                const hasFilters = data.filters_applied && Object.keys(data.filters_applied).length > 0;
                const hasData = data.data.summary.total > 0;
                
                if (hasFilters && !hasData) {
                    showNotification('Tidak ada data ditemukan untuk filter yang dipilih. Coba ubah kriteria filter.', 'warning');
                } else if (hasFilters && hasData) {
                    console.log('Filters applied:', data.filters_applied);
                }
            } else {
                console.error('API returned success=false:', data);
                alert('Data tidak valid. Silakan cek console browser (F12).');
            }
        })
        .catch(error => {
            console.error('Error loading statistics:', error);
            alert('Gagal memuat data statistik. Error: ' + error.message);
        })
        .finally(() => {
            if (loadingIndicator) loadingIndicator.style.display = 'none';
        });
}

function updateSummaryCards(summary) {
    document.getElementById('totalReports').textContent = summary.total;
    document.getElementById('pendingReports').textContent = summary.pending;
    document.getElementById('inProgressReports').textContent = summary.in_progress;
    document.getElementById('completedReports').textContent = summary.completed;
    document.getElementById('rejectedReports').textContent = summary.rejected || 0;
    
    // Add visual feedback when all data is zero
    const statsCards = document.getElementById('statsCards');
    if (summary.total === 0) {
        statsCards.style.opacity = '0.6';
    } else {
        statsCards.style.opacity = '1';
    }
}

function updateStatusChart(statusStats) {
    console.log('updateStatusChart called with:', statusStats);
    const ctx = document.getElementById('statusChart');
    
    if (!ctx) {
        console.error('Canvas element statusChart not found!');
        return;
    }
    
    // Destroy existing chart
    if (statusChart) {
        statusChart.destroy();
        statusChart = null;
    }
    
    if (!statusStats || statusStats.length === 0) {
        console.warn('No status stats data available');
        // Tampilkan pesan tidak ada data
        const chartContainer = ctx.parentElement;
        chartContainer.innerHTML = `
            <div style="text-align:center;padding:60px 20px;color:#9ca3af">
                <i class="fas fa-inbox" style="font-size:48px;margin-bottom:16px;opacity:0.5"></i>
                <p style="margin:0;font-size:16px;font-weight:500">Tidak ada data untuk ditampilkan</p>
                <p style="margin:4px 0 0 0;font-size:14px">Silakan ubah filter atau coba lagi nanti</p>
            </div>
        `;
        return;
    }
    
    // Re-create canvas if it was replaced
    const chartContainer = ctx.parentElement;
    chartContainer.innerHTML = '<canvas id="statusChart"></canvas>';
    const newCtx = document.getElementById('statusChart');
    
    const labels = statusStats.map(s => s.status);
    const data = statusStats.map(s => s.total);
    const colors = statusStats.map(s => statusColors[s.status] || '#6b7280');
    
    console.log('Chart data:', { labels, data, colors });
    
    try {
        statusChart = new Chart(newCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' laporan';
                            }
                        }
                    }
                }
            }
        });
        console.log('Chart created successfully');
    } catch (error) {
        console.error('Error creating chart:', error);
    }
}

function updateCategoryChart(categoryStats) {
    const ctx = document.getElementById('categoryChart');
    
    // Destroy existing chart
    if (categoryChart) {
        categoryChart.destroy();
        categoryChart = null;
    }
    
    if (!categoryStats || categoryStats.length === 0) {
        // Tampilkan pesan tidak ada data
        const chartContainer = ctx.parentElement;
        chartContainer.innerHTML = `
            <div style="text-align:center;padding:60px 20px;color:#9ca3af">
                <i class="fas fa-inbox" style="font-size:48px;margin-bottom:16px;opacity:0.5"></i>
                <p style="margin:0;font-size:16px;font-weight:500">Tidak ada data kategori</p>
                <p style="margin:4px 0 0 0;font-size:14px">Belum ada laporan untuk kategori yang dipilih</p>
            </div>
        `;
        return;
    }
    
    // Re-create canvas if it was replaced
    const chartContainer = ctx.parentElement;
    chartContainer.innerHTML = '<canvas id="categoryChart"></canvas>';
    const newCtx = document.getElementById('categoryChart');
    
    const labels = categoryStats.map(c => c.name);
    const data = categoryStats.map(c => c.total);
    
    categoryChart = new Chart(newCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: data,
                backgroundColor: '#0ea5a4',
                borderColor: '#0d8e8d',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function updateMonthlyChart(monthlyStats) {
    const ctx = document.getElementById('monthlyChart');
    
    // Destroy existing chart
    if (monthlyChart) {
        monthlyChart.destroy();
        monthlyChart = null;
    }
    
    if (!monthlyStats || monthlyStats.length === 0) {
        // Tampilkan pesan tidak ada data
        const chartContainer = ctx.parentElement;
        chartContainer.innerHTML = `
            <div style="text-align:center;padding:60px 20px;color:#9ca3af">
                <i class="fas fa-inbox" style="font-size:48px;margin-bottom:16px;opacity:0.5"></i>
                <p style="margin:0;font-size:16px;font-weight:500">Tidak ada data tren bulanan</p>
                <p style="margin:4px 0 0 0;font-size:14px">Belum ada laporan dalam periode yang dipilih</p>
            </div>
        `;
        return;
    }
    
    // Re-create canvas if it was replaced
    const chartContainer = ctx.parentElement;
    chartContainer.innerHTML = '<canvas id="monthlyChart"></canvas>';
    const newCtx = document.getElementById('monthlyChart');
    
    const labels = monthlyStats.map(m => {
        const [year, month] = m.month.split('-');
        return new Date(year, month - 1).toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
    });
    const data = monthlyStats.map(m => m.total);
    
    monthlyChart = new Chart(newCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: data,
                borderColor: '#0ea5a4',
                backgroundColor: 'rgba(14, 165, 164, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#0ea5a4',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function updateRecentReportsTable(reportsData) {
    const tbody = document.getElementById('recentReportsBody');
    const paginationContainer = document.getElementById('recentReportsPagination');
    
    // Handle both paginated and non-paginated data
    const reports = reportsData.data || reportsData;
    
    if (!reports || reports.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align:center;padding:40px">
                    <div style="color:#9ca3af">
                        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:16px;opacity:0.5;display:block"></i>
                        <p style="margin:0;font-size:16px;font-weight:500;color:#6b7280">Tidak ada laporan ditemukan</p>
                        <p style="margin:4px 0 0 0;font-size:14px;color:#9ca3af">Coba ubah filter atau periksa kembali kriteria pencarian</p>
                    </div>
                </td>
            </tr>
        `;
        paginationContainer.innerHTML = '';
        return;
    }
    
    tbody.innerHTML = reports.map(report => {
        const status = report.statuses && report.statuses.length > 0 ? report.statuses[0].status : 'Menunggu';
        const statusColor = statusColors[status] || '#6b7280';
        const date = new Date(report.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        
        return `
            <tr>
                <td><strong>${report.code}</strong></td>
                <td>${report.title}</td>
                <td>${report.category ? report.category.name : '-'}</td>
                <td>
                    <span class="badge" style="background:${statusColor}20;color:${statusColor};border:1px solid ${statusColor}40">
                        ${status}
                    </span>
                </td>
                <td>${date}</td>
            </tr>
        `;
    }).join('');
    
    // Render pagination if available
    if (reportsData.last_page && reportsData.last_page > 1) {
        renderPagination(reportsData);
    } else {
        paginationContainer.innerHTML = '';
    }
}

function renderPagination(paginationData) {
    const container = document.getElementById('recentReportsPagination');
    const currentPage = paginationData.current_page;
    const lastPage = paginationData.last_page;
    
    let html = '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">';
    
    // Info text
    html += `<div style="color:#6b7280;font-size:0.9rem">
        Menampilkan ${paginationData.from || 0} - ${paginationData.to || 0} dari ${paginationData.total || 0} laporan
    </div>`;
    
    // Pagination buttons
    html += '<div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">';
    
    // Previous button
    if (currentPage > 1) {
        html += `<button onclick="loadStatisticsPage(${currentPage - 1})" 
                    style="display:inline-flex;align-items:center;padding:8px 12px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;cursor:pointer;font-weight:500;transition:all 0.2s">
                    <i class="fas fa-chevron-left" style="margin-right:6px"></i> Previous
                </button>`;
    } else {
        html += `<span style="display:inline-flex;align-items:center;padding:8px 12px;background:#f3f4f6;color:#9ca3af;border-radius:8px;cursor:not-allowed">
                    <i class="fas fa-chevron-left" style="margin-right:6px"></i> Previous
                </span>`;
    }
    
    // Page numbers
    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(lastPage, currentPage + 2);
    
    for (let i = startPage; i <= endPage; i++) {
        if (i === currentPage) {
            html += `<span style="display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:40px;padding:8px 12px;background:#0ea5a4;color:white;border-radius:8px;font-weight:600">
                        ${i}
                    </span>`;
        } else {
            html += `<button onclick="loadStatisticsPage(${i})" 
                        style="display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:40px;padding:8px 12px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;cursor:pointer;font-weight:500;transition:all 0.2s"
                        onmouseover="this.style.background='#f3f4f6';this.style.borderColor='#0ea5a4';this.style.color='#0ea5a4'"
                        onmouseout="this.style.background='white';this.style.borderColor='#e5e7eb';this.style.color='#374151'">
                        ${i}
                    </button>`;
        }
    }
    
    // Next button
    if (currentPage < lastPage) {
        html += `<button onclick="loadStatisticsPage(${currentPage + 1})" 
                    style="display:inline-flex;align-items:center;padding:8px 12px;background:white;color:#374151;border:1px solid #e5e7eb;border-radius:8px;cursor:pointer;font-weight:500;transition:all 0.2s">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px"></i>
                </button>`;
    } else {
        html += `<span style="display:inline-flex;align-items:center;padding:8px 12px;background:#f3f4f6;color:#9ca3af;border-radius:8px;cursor:not-allowed">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px"></i>
                </span>`;
    }
    
    html += '</div></div>';
    container.innerHTML = html;
}

function loadStatisticsPage(page) {
    // Get current filter values
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    
    // Add page parameter
    const params = new URLSearchParams();
    for (const [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    params.append('page', page);
    
    // Fetch data with pagination
    fetch(`{{ route('statistics.data') }}?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateRecentReportsTable(data.data.recent_reports);
                // Scroll to table
                document.getElementById('recentReportsTable').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })
        .catch(error => {
            console.error('Error loading page:', error);
        });
}

function refreshData() {
    const btn = event.target.closest('button');
    const icon = btn.querySelector('i');
    
    // Animasi rotate icon
    icon.style.animation = 'spin 1s linear';
    
    loadStatistics();
    
    setTimeout(() => {
        icon.style.animation = '';
    }, 1000);
}

function toggleFilter() {
    const filterSection = document.getElementById('filterSection');
    if (filterSection.style.display === 'none' || filterSection.style.display === '') {
        filterSection.style.display = 'block';
    } else {
        filterSection.style.display = 'none';
    }
}

function resetFilter() {
    document.getElementById('filterForm').reset();
    loadStatistics(); // Reload data tanpa filter
}

function applyFilter() {
    loadStatistics(); // Reload data dengan filter yang dipilih
}

function downloadPDF() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    
    // Show loading
    const loadingIndicator = document.getElementById('loadingIndicator');
    if (loadingIndicator) loadingIndicator.style.display = 'block';
    
    // Capture charts as images
    Promise.all([
        captureChart('statusChart'),
        captureChart('categoryChart'),
        captureChart('monthlyChart')
    ]).then(([statusImg, categoryImg, monthlyImg]) => {
        // Add chart images to form data
        if (statusImg) formData.append('status_chart', statusImg);
        if (categoryImg) formData.append('category_chart', categoryImg);
        if (monthlyImg) formData.append('monthly_chart', monthlyImg);
        
        // Submit to backend
        fetch('{{ route('statistics.pdf') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(async response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                // Try to get error message from response
                const text = await response.text();
                console.error('Error response:', text);
                throw new Error('Server error: ' + response.status + ' - ' + text.substring(0, 100));
            }
            
            const contentType = response.headers.get('content-type');
            console.log('Content-Type:', contentType);
            
            if (contentType && contentType.includes('application/json')) {
                // Error response as JSON
                const json = await response.json();
                throw new Error(json.error || 'Unknown error');
            }
            
            return response.blob();
        })
        .then(blob => {
            console.log('Blob size:', blob.size);
            console.log('Blob type:', blob.type);
            
            // Create download link
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = 'laporan-statistik-' + new Date().toISOString().slice(0,10) + '.pdf';
            document.body.appendChild(a);
            a.click();
            
            // Cleanup
            setTimeout(() => {
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            }, 100);
            
            showNotification('PDF berhasil diunduh!', 'success');
        })
        .catch(error => {
            console.error('Error downloading PDF:', error);
            showNotification('Gagal mengunduh PDF: ' + error.message, 'warning');
        })
        .finally(() => {
            if (loadingIndicator) loadingIndicator.style.display = 'none';
        });
    }).catch(error => {
        console.error('Error capturing charts:', error);
        alert('Gagal mengambil gambar grafik. Silakan coba lagi.');
        if (loadingIndicator) loadingIndicator.style.display = 'none';
    });
}

function captureChart(chartId) {
    return new Promise((resolve) => {
        const canvas = document.getElementById(chartId);
        if (!canvas || !canvas.getContext) {
            resolve(null);
            return;
        }
        
        try {
            // Create a smaller canvas for reduced file size
            const maxWidth = 600;
            const maxHeight = 400;
            
            const originalWidth = canvas.width;
            const originalHeight = canvas.height;
            
            let newWidth = originalWidth;
            let newHeight = originalHeight;
            
            // Calculate new dimensions while maintaining aspect ratio
            if (originalWidth > maxWidth || originalHeight > maxHeight) {
                const ratio = Math.min(maxWidth / originalWidth, maxHeight / originalHeight);
                newWidth = originalWidth * ratio;
                newHeight = originalHeight * ratio;
            }
            
            // Create temporary canvas with reduced size
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = newWidth;
            tempCanvas.height = newHeight;
            const ctx = tempCanvas.getContext('2d');
            
            // Fill with white background first (important for PDF)
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, newWidth, newHeight);
            
            // Draw scaled image on top of white background
            ctx.drawImage(canvas, 0, 0, newWidth, newHeight);
            
            // Convert to base64 with reduced quality (0.8 = 80% quality for better clarity)
            const dataUrl = tempCanvas.toDataURL('image/jpeg', 0.8);
            resolve(dataUrl);
        } catch (error) {
            console.error('Error capturing chart:', chartId, error);
            resolve(null);
        }
    });
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    
    const colors = {
        'warning': { bg: '#fef3c7', text: '#92400e', border: '#fbbf24', borderLeft: '#f59e0b', icon: 'exclamation-triangle', title: 'Perhatian' },
        'success': { bg: '#d1fae5', text: '#065f46', border: '#10b981', borderLeft: '#059669', icon: 'check-circle', title: 'Berhasil' },
        'info': { bg: '#dbeafe', text: '#1e40af', border: '#3b82f6', borderLeft: '#2563eb', icon: 'info-circle', title: 'Informasi' }
    };
    
    const color = colors[type] || colors['info'];
    
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        background: ${color.bg};
        color: ${color.text};
        border: 1px solid ${color.border};
        border-left: 4px solid ${color.borderLeft};
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        max-width: 400px;
        display: flex;
        align-items: start;
        gap: 12px;
        animation: slideIn 0.3s ease;
    `;
    
    notification.innerHTML = `
        <i class="fas fa-${color.icon}" style="font-size:20px;margin-top:2px"></i>
        <div style="flex:1">
            <div style="font-weight:600;margin-bottom:4px">${color.title}</div>
            <div style="font-size:14px">${message}</div>
        </div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;color:inherit;padding:0;line-height:1">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Cleanup saat halaman ditutup
window.addEventListener('beforeunload', function() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
    }
});
</script>

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(400px);
        opacity: 0;
    }
}

/* Override z-index untuk halaman ini - dropdown HARUS di atas */
.profile-dropdown,
.profile-dropdown-content {
    z-index: 999999 !important;
}

#filterSection,
.card-app,
.stats-grid,
.stat-card {
    z-index: 1 !important;
}
</style>
@endsection
