<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class PetugasController extends Controller
{
    /**
     * Display a listing of petugas.
     */
    public function index(Request $request)
    {
        // Cek apakah melihat data yang dihapus (trash)
        $viewTrash = $request->get('trash', false);
        
        if ($viewTrash) {
            // Tampilkan hanya petugas yang sudah dihapus (soft deleted)
            $query = User::onlyTrashed()->role('petugas')->with('roles');
        } else {
            // Tampilkan hanya petugas yang aktif (belum dihapus)
            $query = User::role('petugas')->with('roles');
        }
        
        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }
        
        $petugas = $query->latest()->paginate(15);
        if ($viewTrash) {
            $petugas->appends(['trash' => true]);
        }
        
        // Hitung jumlah petugas yang ada di trash
        $trashedCount = User::onlyTrashed()->role('petugas')->count();
        
        return view('admin.petugas.index', compact('petugas', 'viewTrash', 'trashedCount'));
    }

    /**
     * Show the form for creating a new petugas.
     */
    public function create()
    {
        return view('admin.petugas.create');
    }

    /**
     * Store a newly created petugas in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_num', 'min:3', 'max:50', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['required', 'string', 'min:10'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
        ]);

        $role = Role::findByName('petugas');
        $user->assignRole($role);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    /**
     * Display the specified petugas.
     */
    public function show(User $petuga)
    {
        $petuga->load('roles');
        return view('admin.petugas.show', compact('petuga'));
    }

    /**
     * Show the form for editing the specified petugas.
     */
    public function edit(User $petuga)
    {
        return view('admin.petugas.edit', compact('petuga'));
    }

    /**
     * Update the specified petugas in storage.
     */
    public function update(Request $request, User $petuga)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'alpha_num', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($petuga->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petuga->id)],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['required', 'string', 'min:10'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petuga->update($data);

        return redirect()->route('admin.petugas.index')->with('success', 'Data petugas berhasil diupdate!');
    }

    /**
     * Remove the specified petugas from storage.
     */
    public function destroy(User $petuga)
    {
        $petuga->delete(); // Soft delete
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dipindahkan ke tempat sampah (trash)!');
    }

    /**
     * Restore petugas dari trash
     */
    public function restore($id)
    {
        $petuga = User::onlyTrashed()->findOrFail($id);
        $petuga->restore();
        
        return redirect()->route('admin.petugas.index', ['trash' => true])->with('success', 'Petugas berhasil dipulihkan dari tempat sampah!');
    }

    /**
     * Hapus permanen dari database
     */
    public function forceDelete($id)
    {
        $petuga = User::onlyTrashed()->findOrFail($id);
        $petuga->forceDelete(); // Hapus permanen
        
        return redirect()->route('admin.petugas.index', ['trash' => true])->with('success', 'Petugas berhasil dihapus permanen dari database!');
    }
}
