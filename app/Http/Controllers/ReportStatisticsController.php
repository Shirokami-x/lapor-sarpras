<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportStatisticsController extends Controller
{
    /**
     * Tampilkan halaman laporan statistik
     */
    public function index()
    {
        return view('admin.statistics.index');
    }

    /**
     * Get data statistik untuk grafik (AJAX)
     */
    public function getData(Request $request)
    {
        try {
            \Log::info('getData() called with filters: ' . json_encode($request->all()));
            
            // Status mapping dari database enum ke display name
            // Gabungkan pending dan delivered jadi "Menunggu Review"
            $statusMapping = [
                'pending' => 'Menunggu Review',
                'delivered' => 'Menunggu Review',
                'in_progres' => 'Proses',
                'completed' => 'Selesai',
                'rejected' => 'Ditolak'
            ];
            
            // Reverse mapping untuk filter
            $reverseStatusMapping = [
                'Menunggu Review' => ['pending', 'delivered'], // Support array untuk multiple values
                'Proses' => 'in_progres',
                'Selesai' => 'completed',
                'Ditolak' => 'rejected'
            ];
            
            // Ambil filter dari request
            $filters = [
                'month' => $request->input('month'),
                'category' => $request->input('category'),
                'status' => $request->input('status'),
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to'),
            ];
            
            // Get filtered data menggunakan method yang sudah ada
            $data = $this->getFilteredData($filters);
            
            // Map status stats dengan display name dan gabungkan pending + delivered
            $statusStats = collect($data['status_stats'])->map(function($item) use ($statusMapping) {
                return [
                    'status' => $statusMapping[$item->status] ?? $item->status,
                    'total' => $item->total
                ];
            })->groupBy('status')->map(function($group) {
                // Jika ada status yang sama (pending + delivered jadi "Menunggu Review"), jumlahkan totalnya
                return [
                    'status' => $group->first()['status'],
                    'total' => $group->sum('total')
                ];
            })->values();
            
            \Log::info('All data retrieved successfully with filters');
            
            return response()->json([
                'success' => true,
                'data' => [
                    'status_stats' => $statusStats,
                    'category_stats' => $data['category_stats'],
                    'monthly_stats' => $data['monthly_stats'],
                    'summary' => $data['summary'],
                    'recent_reports' => $data['recent_reports'],
                ],
                'filters_applied' => array_filter($filters) // Kirim info filter yang diterapkan
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getData(): ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }

    /**
     * Cetak laporan PDF
     */
    public function printPdf(Request $request)
    {
        try {
            Log::info('printPdf() called');
            Log::info('Request data: ' . json_encode($request->all()));
            
            // Process chart images from request
            $charts = [];
            
            // Check if we have chart data
            $hasCharts = $request->has('status_chart') || $request->has('category_chart') || $request->has('monthly_chart');
            
            if ($hasCharts) {
                Log::info('Processing charts from request');
                
                if ($request->has('status_chart')) {
                    $statusChart = $request->input('status_chart');
                    Log::info('Status chart length: ' . strlen($statusChart));
                    
                    // Remove data URI prefix if exists (support both PNG and JPEG)
                    $statusChart = preg_replace('/^data:image\/\w+;base64,/', '', $statusChart);
                    
                    // Validate base64
                    if (base64_decode($statusChart, true) !== false) {
                        $charts['status_chart'] = 'data:image/jpeg;base64,' . $statusChart;
                        Log::info('Status chart processed successfully');
                    } else {
                        Log::warning('Invalid base64 for status chart');
                    }
                }
                
                if ($request->has('category_chart')) {
                    $categoryChart = $request->input('category_chart');
                    Log::info('Category chart length: ' . strlen($categoryChart));
                    
                    $categoryChart = preg_replace('/^data:image\/\w+;base64,/', '', $categoryChart);
                    
                    if (base64_decode($categoryChart, true) !== false) {
                        $charts['category_chart'] = 'data:image/jpeg;base64,' . $categoryChart;
                        Log::info('Category chart processed successfully');
                    } else {
                        Log::warning('Invalid base64 for category chart');
                    }
                }
                
                if ($request->has('monthly_chart')) {
                    $monthlyChart = $request->input('monthly_chart');
                    Log::info('Monthly chart length: ' . strlen($monthlyChart));
                    
                    $monthlyChart = preg_replace('/^data:image\/\w+;base64,/', '', $monthlyChart);
                    
                    if (base64_decode($monthlyChart, true) !== false) {
                        $charts['monthly_chart'] = 'data:image/jpeg;base64,' . $monthlyChart;
                        Log::info('Monthly chart processed successfully');
                    } else {
                        Log::warning('Invalid base64 for monthly chart');
                    }
                }
            } else {
                Log::info('No charts in request, generating PDF without charts');
            }

            Log::info('Getting filtered data');
            $data = $this->getFilteredData($request);
            
            // Get rejected reports count
            $rejected_reports = Report::whereHas('latestStatus', function($query) {
                $query->where('status', 'rejected');
            })->count();
            
            Log::info('Loading PDF view');
            $pdf = Pdf::loadView('admin.statistics.pdf', array_merge($data, [
                'charts' => $charts,
                'filter_start_date' => $request->input('start_date'),
                'filter_end_date' => $request->input('end_date'),
                'filter_category' => $request->input('category'),
                'filter_status' => $request->input('status'),
                'rejected_reports' => $rejected_reports
            ]));
            
            // Set PDF options to handle large images
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isRemoteEnabled', true);

            $filename = 'Laporan-Statistik-' . date('Y-m-d-His') . '.pdf';
            
            Log::info('PDF generated successfully, filename: ' . $filename);
            
            // Get PDF output
            $output = $pdf->output();
            Log::info('PDF size: ' . strlen($output) . ' bytes');
            
            return response($output)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Content-Length', strlen($output))
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
            
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Process base64 chart image
     */
    private function processChartImage($base64Image)
    {
        if (empty($base64Image)) {
            return null;
        }
        
        // Remove data:image/png;base64, prefix if exists
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Image);
        
        // Return the base64 string directly (untuk di-embed di HTML)
        return 'data:image/png;base64,' . $image;
    }
    
    /**
     * Get filtered data untuk laporan
     */
    private function getFilteredData($filters)
    {
        // Status mapping untuk filter
        $statusDbMapping = [
            'Menunggu' => 'delivered',
            'Proses' => 'in_progres',
            'Selesai' => 'completed',
            'Ditolak' => 'rejected'
        ];
        
        // Build query untuk reports
        $reportsQuery = Report::query();
        
        // Apply filters
        if (!empty($filters['month'])) {
            $reportsQuery->whereRaw('DATE_FORMAT(created_at, "%Y-%m") = ?', [$filters['month']]);
        }
        
        if (!empty($filters['category'])) {
            $reportsQuery->where('report_category_id', $filters['category']);
        }
        
        if (!empty($filters['date_from'])) {
            $reportsQuery->whereDate('created_at', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $reportsQuery->whereDate('created_at', '<=', $filters['date_to']);
        }
        
        // Get IDs yang sudah difilter
        $filteredIds = $reportsQuery->pluck('id');
        
        // 1. Status Stats dengan filter
        $statusStatsQuery = DB::table('reports')
            ->join(DB::raw('(SELECT report_id, MAX(id) as max_id FROM report_statuses GROUP BY report_id) as latest'), 
                'reports.id', '=', 'latest.report_id')
            ->join('report_statuses', 'report_statuses.id', '=', 'latest.max_id')
            ->select('report_statuses.status', DB::raw('COUNT(*) as total'))
            ->groupBy('report_statuses.status');
        
        if ($filteredIds->isNotEmpty()) {
            $statusStatsQuery->whereIn('reports.id', $filteredIds);
        }
        
        // Apply status filter jika ada (convert dari display name ke db value)
        if (!empty($filters['status'])) {
            $dbStatus = $statusDbMapping[$filters['status']] ?? $filters['status'];
            $statusStatsQuery->where('report_statuses.status', $dbStatus);
        }
        
        $statusStats = $statusStatsQuery->get();

        // 2. Category Stats dengan filter
        $categoryStatsQuery = Report::join('report_categories', 'reports.report_category_id', '=', 'report_categories.id')
            ->select('report_categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('report_categories.name', 'report_categories.id')
            ->orderBy('total', 'desc');
        
        if ($filteredIds->isNotEmpty()) {
            $categoryStatsQuery->whereIn('reports.id', $filteredIds);
        }
        
        $categoryStats = $categoryStatsQuery->get();

        // 3. Monthly Stats dengan filter
        $monthlyStatsQuery = Report::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month', 'asc');
        
        if ($filteredIds->isNotEmpty()) {
            $monthlyStatsQuery->whereIn('id', $filteredIds);
        }
        
        $monthlyStats = $monthlyStatsQuery->get();

        // 4. Total counts dengan filter
        $totalReports = $filteredIds->count();
        
        $completedReportsQuery = DB::table('reports')
            ->join(DB::raw('(SELECT report_id, MAX(id) as max_id FROM report_statuses GROUP BY report_id) as latest'), 
                'reports.id', '=', 'latest.report_id')
            ->join('report_statuses', 'report_statuses.id', '=', 'latest.max_id')
            ->where('report_statuses.status', 'completed');
        
        if ($filteredIds->isNotEmpty()) {
            $completedReportsQuery->whereIn('reports.id', $filteredIds);
        }
        
        $completedReports = $completedReportsQuery->count();
        
        $pendingReportsQuery = DB::table('reports')
            ->join(DB::raw('(SELECT report_id, MAX(id) as max_id FROM report_statuses GROUP BY report_id) as latest'), 
                'reports.id', '=', 'latest.report_id')
            ->join('report_statuses', 'report_statuses.id', '=', 'latest.max_id')
            ->where('report_statuses.status', 'delivered');
        
        if ($filteredIds->isNotEmpty()) {
            $pendingReportsQuery->whereIn('reports.id', $filteredIds);
        }
        
        $pendingReports = $pendingReportsQuery->count();
        
        $inProgressReportsQuery = DB::table('reports')
            ->join(DB::raw('(SELECT report_id, MAX(id) as max_id FROM report_statuses GROUP BY report_id) as latest'), 
                'reports.id', '=', 'latest.report_id')
            ->join('report_statuses', 'report_statuses.id', '=', 'latest.max_id')
            ->where('report_statuses.status', 'in_progres');
        
        if ($filteredIds->isNotEmpty()) {
            $inProgressReportsQuery->whereIn('reports.id', $filteredIds);
        }
        
        $inProgressReports = $inProgressReportsQuery->count();
        
        // Hitung rejected reports
        $rejectedReportsQuery = DB::table('reports')
            ->join(DB::raw('(SELECT report_id, MAX(id) as max_id FROM report_statuses GROUP BY report_id) as latest'), 
                'reports.id', '=', 'latest.report_id')
            ->join('report_statuses', 'report_statuses.id', '=', 'latest.max_id')
            ->where('report_statuses.status', 'rejected');
        
        if ($filteredIds->isNotEmpty()) {
            $rejectedReportsQuery->whereIn('reports.id', $filteredIds);
        }
        
        $rejectedReports = $rejectedReportsQuery->count();
        
        // 5. Recent reports dengan filter dan pagination
        $page = request()->input('page', 1);
        $perPage = 10;
        
        $recentReportsQuery = Report::with(['category', 'resident', 'statuses' => function($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('created_at', 'desc');
        
        if ($filteredIds->isNotEmpty()) {
            $recentReportsQuery->whereIn('id', $filteredIds);
        }
        
        // Get total count
        $total = $recentReportsQuery->count();
        
        // Apply pagination manually
        $recentReports = $recentReportsQuery
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();
        
        // Create pagination data
        $paginationData = [
            'data' => $recentReports,
            'current_page' => (int) $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => (int) ceil($total / $perPage),
            'from' => $total > 0 ? (($page - 1) * $perPage) + 1 : null,
            'to' => $total > 0 ? min($page * $perPage, $total) : null,
        ];

        return [
            'status_stats' => $statusStats,
            'category_stats' => $categoryStats,
            'monthly_stats' => $monthlyStats,
            'summary' => [
                'total' => $totalReports,
                'pending' => $pendingReports,
                'in_progress' => $inProgressReports,
                'completed' => $completedReports,
                'rejected' => $rejectedReports,
            ],
            'recent_reports' => $paginationData,
            // For PDF compatibility
            'total_reports' => $totalReports,
            'pending_reports' => $pendingReports,
            'in_progress_reports' => $inProgressReports,
            'completed_reports' => $completedReports,
            'rejected_reports' => $rejectedReports,
            'generated_at' => now()->format('d/m/Y H:i:s'),
        ];
    }
}
