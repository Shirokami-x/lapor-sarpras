<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\User;
use App\Models\ReportCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Halaman dashboard admin.
     * Route: /admin/dashboard  (middleware: auth, role:admin)
     */
    public function admin(Request $request)
    {
        // Hitungan singkat untuk tampilan statistik
        $counts = [
            'reports'    => Report::count(),
            'users'      => User::count(),
            'categories' => ReportCategory::count(),
        ];

        // Hitung laporan yang ditolak
        $rejectedReports = \App\Models\ReportStatus::where('status', 'rejected')
                                ->distinct('report_id')
                                ->count('report_id');
        
        // Hitung laporan bulan ini
        $reportsThisMonth = Report::whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->count();

        // Query dasar laporan terbaru dengan eager loading lengkap
        $reportsQuery = Report::with(['category','resident.user','user','statuses','forwardedToInstitution'])
                            ->latest();

        // Filter kategori jika dipilih
        if ($request->filled('category')) {
            $reportsQuery->where('report_category_id', $request->input('category'));
        }

        // Pencarian judul/kode jika diisi
        if ($q = trim((string) $request->input('q'))) {
            $reportsQuery->where(function($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('code', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $reportsQuery->whereHas('statuses', function($q) use ($request) {
                $q->where('status', $request->status)
                  ->whereIn('id', function($subQuery) {
                      $subQuery->select(DB::raw('MAX(id)'))
                          ->from('report_statuses')
                          ->groupBy('report_id');
                  });
            });
        }

        // Filter bulan
        if ($request->filled('month')) {
            $monthYear = explode('-', $request->month);
            if (count($monthYear) == 2) {
                $reportsQuery->whereYear('created_at', $monthYear[0])
                            ->whereMonth('created_at', $monthYear[1]);
            }
        }

        // Filter tanggal dari-sampai
        if ($request->filled('date_from')) {
            $reportsQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $reportsQuery->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter ditugaskan
        if ($request->filled('assigned')) {
            if ($request->assigned == 'yes') {
                $reportsQuery->whereNotNull('assigned_to');
            } elseif ($request->assigned == 'no') {
                $reportsQuery->whereNull('assigned_to');
            }
        }

        // Ambil paginated dengan query string dipertahankan
        $reports = $reportsQuery->paginate(20)->withQueryString();

        // Semua kategori dengan report count
        $categories = ReportCategory::withCount('reports')->get();
        
        // Total users
        $totalUsers = User::count();
        $totalReports = Report::count();

        // Render view dashboard_admin
        return view('dashboard_admin', compact('counts', 'reports', 'categories', 'rejectedReports', 'totalUsers', 'totalReports', 'reportsThisMonth'));
    }

    /**
     * Dashboard untuk user biasa.
     * Route: /dashboard (middleware: auth)
     */
    public function user(Request $request)
    {
        // Redirect berdasarkan role jika salah akses
        if (auth()->check()) {
            if (auth()->user()->hasRole('admin')) {
                return redirect()->route('dashboard.admin');
            }
            if (auth()->user()->hasRole('petugas')) {
                return redirect()->route('dashboard.petugas');
            }
        }
        
        // User biasa - tampilkan landing page dengan data kategori
        $categories = ReportCategory::all();
        return view('landing', compact('categories'));
    }

    /**
     * Dashboard untuk petugas.
     * Route: /dashboard/petugas (middleware: auth, role:petugas)
     */
    public function petugas(Request $request)
    {
        // Hitungan singkat untuk tampilan statistik (khusus petugas)
        $counts = [
            'reports'    => Report::count(),
            'categories' => ReportCategory::count(),
        ];

        // Hitung laporan yang ditolak
        $rejectedReports = \App\Models\ReportStatus::where('status', 'rejected')
                                ->distinct('report_id')
                                ->count('report_id');

        // Hitung laporan bulan ini
        $reportsThisMonth = Report::whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->count();

        // Query dasar laporan terbaru dengan eager loading lengkap
        $reportsQuery = Report::with(['category','resident.user','user','statuses','forwardedToInstitution'])
                            ->latest();

        // Filter kategori jika dipilih
        if ($request->filled('category')) {
            $reportsQuery->where('report_category_id', $request->input('category'));
        }

        // Pencarian judul/kode jika diisi
        if ($q = trim((string) $request->input('q'))) {
            $reportsQuery->where(function($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('code', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $reportsQuery->whereHas('statuses', function($q) use ($request) {
                $q->where('status', $request->status)
                  ->whereIn('id', function($subQuery) {
                      $subQuery->select(DB::raw('MAX(id)'))
                          ->from('report_statuses')
                          ->groupBy('report_id');
                  });
            });
        }

        // Filter bulan
        if ($request->filled('month')) {
            $monthYear = explode('-', $request->month);
            if (count($monthYear) == 2) {
                $reportsQuery->whereYear('created_at', $monthYear[0])
                            ->whereMonth('created_at', $monthYear[1]);
            }
        }

        // Filter tanggal dari-sampai
        if ($request->filled('date_from')) {
            $reportsQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $reportsQuery->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter ditugaskan
        if ($request->filled('assigned')) {
            if ($request->assigned == 'yes') {
                $reportsQuery->whereNotNull('assigned_to');
            } elseif ($request->assigned == 'no') {
                $reportsQuery->whereNull('assigned_to');
            }
        }

        $reports = $reportsQuery->paginate(15)->withQueryString();

        // Semua kategori (untuk filter)
        $categories = ReportCategory::all();
        
        // Total reports
        $totalReports = Report::count();

        return view('dashboard_petugas', compact('counts','reports','categories','rejectedReports','totalReports','reportsThisMonth'));
    }
}
