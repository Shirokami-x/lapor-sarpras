<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sarpras;

class SarprasController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|petugas']);
    }

    public function index()
    {
        $sarpras = Sarpras::latest()->paginate(15);
        return view('admin.sarpras.index', compact('sarpras'));
    }

    public function create()
    {
        return view('admin.sarpras.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'condition' => 'nullable|in:baik,rusak,perlu_perbaikan',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        Sarpras::create($validated);

        return redirect()->route('admin.sarpras.index')->with('success', 'Sarpras berhasil ditambahkan.');
    }

    public function show(Sarpras $sarpras)
    {
        return view('admin.sarpras.show', compact('sarpras'));
    }

    public function edit(Sarpras $sarpras)
    {
        return view('admin.sarpras.edit', compact('sarpras'));
    }

    public function update(Request $request, Sarpras $sarpras)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'condition' => 'nullable|in:baik,rusak,perlu_perbaikan',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        $sarpras->update($validated);

        return redirect()->route('admin.sarpras.show', $sarpras)->with('success', 'Sarpras berhasil diperbarui.');
    }

    public function destroy(Sarpras $sarpras)
    {
        $sarpras->delete();
        return redirect()->route('admin.sarpras.index')->with('success', 'Sarpras berhasil dihapus.');
    }
}
