<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        // PENTING: Selalu ambil fresh data dari database, jangan dari session
        $userId = auth()->id();
        $user = \App\Models\User::with('roles', 'resident')->find($userId);
        
        if (!$user) {
            abort(404, 'User not found');
        }
        
        // Jika user adalah admin atau petugas, tampilkan halaman profil khusus admin/petugas
        if ($user->hasAnyRole(['admin', 'petugas'])) {
            // Statistik ringkas yang berguna untuk admin/petugas
            $counts = [
                'reports'    => \App\Models\Report::count(),
                'users'      => \App\Models\User::count(),
                'categories' => \App\Models\ReportCategory::count(),
            ];

            return view('profile.admin', compact('user', 'counts'));
        }

        // Untuk user biasa (bukan admin/petugas), ambil histori laporan
        $myReports = null;
        $reportStats = null;
        if (!$user->hasAnyRole(['admin', 'petugas'])) {
            // Ambil laporan milik user ini berdasarkan resident_id
            $reportsQuery = \App\Models\Report::with(['category', 'statuses', 'forwardedToInstitution']);

            // Cari resident_id dari user ini
            $resident = $user->resident;
            if ($resident) {
                $reportsQuery->where('resident_id', $resident->id);
            } else {
                // Jika tidak punya resident, tidak ada laporan
                $reportsQuery->where('id', 0); // Force empty result
            }

            $myReports = $reportsQuery->latest()->take(10)->get();

            // Hitung statistik
            $allReports = $reportsQuery->get();
            $reportStats = [
                'total' => $allReports->count(),
                'completed' => $allReports->filter(function($r) {
                    $last = $r->statuses ? $r->statuses->sortBy('created_at')->last() : null;
                    return optional($last)->status === 'completed';
                })->count(),
                'in_progress' => $allReports->filter(function($r) {
                    $last = $r->statuses ? $r->statuses->sortBy('created_at')->last() : null;
                    return optional($last)->status === 'in_progres';
                })->count(),
                'pending' => $allReports->filter(function($r) {
                    $last = $r->statuses ? $r->statuses->sortBy('created_at')->last() : null;
                    return !$last || optional($last)->status === 'delivered';
                })->count(),
            ];
        }

        return view('profile.show', compact('user', 'myReports', 'reportStats'));
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'name' => ['nullable','string','max:255'],
            'username' => ['nullable','string','max:255'],
            'email' => ['nullable','email','max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]+$/', 'min:10', 'max:15'],
            'address' => ['nullable', 'string', 'min:10'],
            'password' => ['nullable','string','min:6','max:255'],
            'avatar' => ['nullable','image','mimes:jpeg,png,jpg,gif','max:5120'], // 5MB max for original
            'cropped_avatar' => ['nullable', 'string'], // Base64 cropped image (already compressed)
        ]);

        $avatarUpdated = false;

        // Handle cropped avatar (priority over normal upload)
        if ($request->filled('cropped_avatar')) {
            \Log::info('Processing cropped avatar from base64');
            
            try {
                // Get base64 data
                $imageData = $request->input('cropped_avatar');
                
                // Remove data:image/...;base64, prefix
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif
                    
                    // Decode base64
                    $imageData = base64_decode($imageData);
                    
                    if ($imageData === false) {
                        throw new \Exception('Base64 decode failed');
                    }
                    
                    // Delete old avatars
                    if ($user->avatar && $user->avatar !== 'avatars/default.svg') {
                        Storage::disk('public')->delete($user->avatar);
                    }
                    if ($user->resident && $user->resident->avatar && $user->resident->avatar !== 'avatars/default.svg') {
                        Storage::disk('public')->delete($user->resident->avatar);
                    }
                    
                    // Generate unique filename
                    $fileName = 'avatars/' . uniqid('avatar_', true) . '_' . time() . '.jpg';
                    
                    // Save to storage
                    Storage::disk('public')->put($fileName, $imageData);
                    \Log::info('Cropped avatar saved: ' . $fileName);
                    
                    // PENTING: Update database langsung dengan query builder untuk memastikan tersimpan
                    \DB::table('users')->where('id', $user->id)->update([
                        'avatar' => $fileName,
                        'updated_at' => now()
                    ]);
                    
                    // Update or create resident
                    if ($user->resident) {
                        \DB::table('residents')->where('id', $user->resident->id)->update([
                            'avatar' => $fileName,
                            'updated_at' => now()
                        ]);
                    } else {
                        \DB::table('residents')->insert([
                            'user_id' => $user->id,
                            'avatar' => $fileName,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                    
                    $avatarUpdated = true;
                    
                    \Log::info('Avatar updated in database', [
                        'user_id' => $user->id,
                        'avatar_path' => $fileName,
                        'file_exists' => Storage::disk('public')->exists($fileName),
                        'file_size' => Storage::disk('public')->size($fileName),
                        'full_path' => storage_path('app/public/' . $fileName)
                    ]);
                } else {
                    throw new \Exception('Invalid base64 image format');
                }
            } catch (\Exception $e) {
                \Log::error('Failed to process cropped avatar: ' . $e->getMessage());
                return back()->with('error', 'Gagal memproses foto yang sudah di-crop. Silakan coba lagi.');
            }
        }
        // Handle regular avatar upload (fallback if no cropped data)
        elseif ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            \Log::info('Processing regular avatar upload');
            
            // Delete old avatars
            if ($user->avatar && $user->avatar !== 'avatars/default.svg') {
                Storage::disk('public')->delete($user->avatar);
            }
            if ($user->resident && $user->resident->avatar && $user->resident->avatar !== 'avatars/default.svg') {
                Storage::disk('public')->delete($user->resident->avatar);
            }
            
            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            \Log::info('Avatar stored at: ' . $path);
            
            // PENTING: Update database langsung dengan query builder
            \DB::table('users')->where('id', $user->id)->update([
                'avatar' => $path,
                'updated_at' => now()
            ]);
            
            // Update or create resident
            if ($user->resident) {
                \DB::table('residents')->where('id', $user->resident->id)->update([
                    'avatar' => $path,
                    'updated_at' => now()
                ]);
            } else {
                \DB::table('residents')->insert([
                    'user_id' => $user->id,
                    'avatar' => $path,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            $avatarUpdated = true;
            
            \Log::info('Avatar updated in database (regular upload)', [
                'user_id' => $user->id,
                'avatar_path' => $path,
                'file_exists' => Storage::disk('public')->exists($path),
                'full_path' => storage_path('app/public/' . $path)
            ]);
        }

        // Handle password
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Remove avatar and cropped_avatar from validated
        unset($validated['avatar'], $validated['cropped_avatar']);

        // Remove nulls
        $validated = array_filter($validated, fn($v) => !is_null($v));

        // Update user data
        if (!empty($validated)) {
            \DB::table('users')->where('id', $user->id)->update(array_merge($validated, ['updated_at' => now()]));
        }
        
        // SUPER PENTING: Clear cache dan refresh user dari database
        \Cache::forget('user_' . $user->id);
        $user = \App\Models\User::with('resident')->find($user->id);
        auth()->setUser($user);
        
        $message = 'Profil berhasil diperbarui.';
        if ($avatarUpdated) {
            $message .= ' Foto profil telah diupdate. Halaman akan dimuat ulang...';
        }

        return redirect()->route('profile.show')->with('success', $message)->with('avatar_updated', $avatarUpdated);
    }
}
