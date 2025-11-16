<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReportCategory; // atau Model kategori kamu
// use App\Models\Category; // sesuaikan nama modelmu

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin|petugas']);
    }

    public function index()
    {
        // ambil semua kategori dengan count reports
        $categories = ReportCategory::withCount('reports')->orderBy('name')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        
        ReportCategory::create($validated);
        return redirect()->route('admin.categories.index')->with('success','Kategori berhasil ditambahkan.');
    }

    public function show(ReportCategory $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(ReportCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ReportCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        
        $category->update($validated);
        return redirect()->route('admin.categories.show', $category)->with('success','Kategori berhasil diperbarui.');
    }

    public function destroy(ReportCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success','Kategori berhasil dihapus.');
    }
}

///////////////////////////////////////////////////////////////////////////
// Tambahan: controller di bawah namespace App\Http\Controllers\Admin
// (ditaruh di file yang sama agar sesuai permintaan; opsional: pindahkan
// ke file terpisah di App/Http/Controllers/Admin/ReportCategoryController.php)
///////////////////////////////////////////////////////////////////////////

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportCategory;

class ReportCategoryController extends Controller
{
    public function index()
    {
        $categories = ReportCategory::all();
        return view('dashboard.admin.categories.index', compact('categories'));
    }
}
