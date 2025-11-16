<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $req)
    {
        $counts = [
            'reports' => \App\Models\Report::count(),
            'users' => \App\Models\User::count(),
            'categories' => \App\Models\ReportCategory::count(),
        ];
        $reports = \App\Models\Report::with(['category','resident','statuses'])->latest()->paginate(15);
        $categories = \App\Models\ReportCategory::all();
        return view('dashboard_admin', compact('counts','reports','categories'));
    }
}