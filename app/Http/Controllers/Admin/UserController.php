<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    // daftar user
    public function index(Request $request)
    {
        // Cek apakah melihat data yang dihapus (trash)
        $viewTrash = $request->get('trash', false);
        
        if ($viewTrash) {
            // Tampilkan hanya user yang sudah dihapus (soft deleted)
            $users = User::onlyTrashed()->with('roles')->paginate(15);
            $users->appends(['trash' => true]);
        } else {
            // Tampilkan hanya user yang aktif (belum dihapus)
            $users = User::with('roles')->paginate(15);
        }
        
        // Hitung jumlah user yang ada di trash
        $trashedCount = User::onlyTrashed()->count();
        
        return view('admin.users.usermanagemen', compact('users', 'viewTrash', 'trashedCount'));
    }

    // tampilkan form create user
    public function create()
    {
        return view('admin.users.create');
    }

    // simpan user baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'username' => ['nullable','string','max:255'], // REMOVED UNIQUE VALIDATION
            'email' => ['required','email','max:255','unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['nullable', 'string', 'min:10'],
            'password' => ['required','string','min:6','max:255'],
        ]);

        // password akan otomatis di-hash oleh cast pada model User
        $user = User::create($validated);

        return redirect()->route('admin.users.show', $user)->with('success', 'Pengguna berhasil dibuat.');
    }

    // detail user
    public function show(User $user)
    {
        $user->load('roles');
        return view('admin.users.show', compact('user'));
    }

    // form edit user
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // update user
    public function update(Request $request, User $user)
    {
        // Cegah admin mengubah password admin lain
        if ($user->hasRole('admin') && auth()->id() !== $user->id && $request->filled('password')) {
            return back()->withErrors(['password' => 'Anda tidak dapat mengubah password admin lain.'])->withInput();
        }

        // Debug logging
        \Log::info('Updating user', [
            'user_id' => $user->id,
            'current_username' => $user->username,
            'new_username' => $request->username,
            'current_email' => $user->email,
            'new_email' => $request->email,
        ]);
        
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'username' => ['nullable','string','max:255'], // REMOVED UNIQUE VALIDATION
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users','email')->ignore($user->id, 'id')
            ],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['nullable', 'string', 'min:10'],
            'password' => ['nullable','string','min:6','max:255'],
        ], [
            'email.unique' => 'Email sudah digunakan oleh user lain.',
        ]);

        // jika password kosong, jangan update field password
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)->with('success', 'Pengguna berhasil diperbarui.');
    }

    // hapus user (soft delete sesuai model)
    public function destroy(User $user)
    {
        // keamanan: cegah menghapus diri sendiri agar tidak lockout
        if (auth()->id() === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $user->delete(); // Soft delete

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dipindahkan ke tempat sampah (trash).');
    }

    // restore user dari trash
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        
        return redirect()->route('admin.users.index', ['trash' => true])->with('success', 'Pengguna berhasil dipulihkan dari tempat sampah.');
    }

    // hapus permanen dari database
    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        
        // keamanan: cegah menghapus diri sendiri
        if (auth()->id() === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }
        
        $user->forceDelete(); // Hapus permanen dari database
        
        return redirect()->route('admin.users.index', ['trash' => true])->with('success', 'Pengguna berhasil dihapus permanen dari database.');
    }

    // form edit roles untuk satu user
    public function editRoles(User $user)
    {
        // Keamanan: User tidak bisa edit role diri sendiri untuk mencegah privilege escalation
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.show', $user)->withErrors(['user' => 'Anda tidak dapat mengubah role diri sendiri. Minta admin lain untuk mengubah role Anda.']);
        }
        
        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit_roles', compact('user','roles'));
    }

    // update roles
    public function updateRoles(Request $request, User $user)
    {
        // Keamanan: User tidak bisa update role diri sendiri
        if (auth()->id() === $user->id) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role diri sendiri. Minta admin lain untuk mengubah role Anda.'])->withInput();
        }
        
        // Validasi: hanya boleh 1 role (radio button)
        $request->validate([
            'role' => 'required|integer|exists:roles,id',
        ], [
            'role.required' => 'Silakan pilih satu role untuk user.',
            'role.exists' => 'Role yang dipilih tidak valid.',
        ]);

        $selectedRoleId = $request->input('role');
        $selectedRole = Role::find($selectedRoleId);

        // keamanan: jangan izinkan menghapus role admin terakhir
        if ($user->hasRole('admin') && $selectedRole->name !== 'admin') {
            $countAdmins = DB::table('model_has_roles')
                ->where('role_id', function($query) {
                    $query->select('id')
                        ->from('roles')
                        ->where('name', 'admin');
                })
                ->where('model_type', 'App\\Models\\User')
                ->count();

            if ($countAdmins <= 1) {
                return back()->withErrors(['role' => 'Tidak dapat mengubah role admin terakhir.'])->withInput();
            }
        }

        // sinkronisasi roles: hanya 1 role (gunakan array dengan 1 element)
        try {
            DB::beginTransaction();

            // sync dengan 1 role saja
            $user->roles()->sync([$selectedRoleId]);

            // clear Spatie permission cache supaya perubahan langsung terlihat
            if (class_exists('\Spatie\Permission\PermissionRegistrar')) {
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            // log error dan kembalikan pesan ke UI
            \Log::error('Gagal memperbarui role untuk user id '.$user->id.': '.$e->getMessage());
            return back()->withErrors(['role' => 'Terjadi kesalahan saat menyimpan role.'])->withInput();
        }

        return redirect()->route('admin.users.index')->with('success', 'Role pengguna diperbarui.');
    }
}
