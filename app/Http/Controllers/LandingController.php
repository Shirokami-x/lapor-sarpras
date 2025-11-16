<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReportCategory;
use App\Models\Report;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil kategori aktif
        $categories = ReportCategory::whereNull('deleted_at')->orderBy('name')->get();

        // Ambil laporan yang sudah disetujui (status bukan pending) untuk ditampilkan ke publik
        $publicReports = Report::with(['category', 'statuses', 'resident.user'])
            ->whereHas('statuses', function($query) {
                $query->where('status', '!=', 'pending')
                      ->whereIn('id', function($subQuery) {
                          $subQuery->selectRaw('MAX(id)')
                                   ->from('report_statuses')
                                   ->groupBy('report_id');
                      });
            })
            ->latest()
            ->take(10)
            ->get();

        return view('landing', compact('categories', 'publicReports'));
    }
}
