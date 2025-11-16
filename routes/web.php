<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController; // Tambahan Categories
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\ReportStatisticsController;

// Dashboard Petugas
Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
    ->middleware(['auth','role:petugas'])
    ->name('dashboard.petugas');

/** Landing - user biasa */
Route::get('/', [LandingController::class, 'index'])->name('landing');

/** Dashboard khusus (view langsung atau controller) */
// Admin Dashboard (hanya admin) - gunakan controller agar data ($categories, $counts, $reports) terisi
Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
    ->middleware(['auth','role:admin'])
    ->name('dashboard.admin');

// Catatan: rute petugas sudah didefinisikan di atas menggunakan controller

/** Masih mempertahankan route admin/dashboard lama (controller) */
// Dihilangkan untuk mencegah bentrok dan kebingungan rute. Gunakan /dashboard/admin saja.

Route::get('/dashboard', [DashboardController::class, 'user'])
    ->middleware(['auth'])
    ->name('dashboard.user');

/** Attachment streaming to avoid 403 on direct file access */
Route::get('/attachments/{path}', [AttachmentController::class, 'show'])
    ->middleware(['auth'])
    ->where('path', '.*')
    ->name('attachments.show');

/** Auth: register/login/logout */
Route::get('/register', [RegisterController::class, 'show'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');
Route::get('/register/success', [RegisterController::class, 'success'])->middleware('guest')->name('register.success');
Route::get('/register/verify-email', [RegisterController::class, 'verifyEmail'])->middleware('guest')->name('register.verify.email');
Route::get('/register/verify', [RegisterController::class, 'showVerify'])->middleware('guest')->name('register.verify.show'); // deprecated
Route::post('/register/verify', [RegisterController::class, 'verify'])->middleware('guest')->name('register.verify'); // deprecated
Route::post('/register/resend-otp', [RegisterController::class, 'resendOtp'])->middleware('guest')->name('register.resend-otp');

Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/** Forgot Password routes */
Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showForgotForm'])
    ->middleware('guest')
    ->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');
Route::get('/verify-reset-code', [\App\Http\Controllers\ForgotPasswordController::class, 'showVerifyForm'])
    ->middleware('guest')
    ->name('password.verify');
Route::post('/verify-reset-code', [\App\Http\Controllers\ForgotPasswordController::class, 'verifyCode'])
    ->middleware('guest')
    ->name('password.verify.code');
Route::get('/reset-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');
Route::post('/resend-reset-code', [\App\Http\Controllers\ForgotPasswordController::class, 'resendOtp'])
    ->middleware('guest')
    ->name('password.resend');

/** Profile routes (auth only) */
Route::middleware(['auth'])->group(function(){
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Laporan Saya (status & histori untuk pengguna biasa)
    Route::get('/my/reports', [ReportController::class, 'myIndex'])->name('my.reports.index');
    Route::get('/my/reports/{report}', [ReportController::class, 'myShow'])->name('my.reports.show');
});

/** Public Reports - dapat diakses tanpa login */
Route::get('/public/reports', [ReportController::class, 'publicIndex'])->name('public.reports.index');
Route::get('/public/reports/{report}', [ReportController::class, 'publicShow'])->name('public.reports.show');

/** Reports */
Route::post('/reports', [ReportController::class, 'store'])
    ->middleware('auth')
    ->name('reports.store');

Route::post('/reports/attachment/delete', [ReportController::class, 'deleteAttachment'])
    ->middleware('auth')
    ->name('reports.attachment.delete');

/** 🔹 Tambahan: Routes admin untuk laporan (destroy saja, index sudah di pengaduan) */
Route::middleware(['auth','role:admin'])->group(function () {
    // Redirect reports.index ke admin.pengaduan.index
    Route::get('/reports', function() {
        return redirect()->route('admin.pengaduan.index');
    })->name('reports.index');
    
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});

/** 🔹 Routes untuk Admin & Petugas: pengaduan, categories */
Route::middleware(['auth','role:admin|petugas'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Redirect Pelaporan ke Pengaduan (untuk backward compatibility)
        Route::get('/pelaporan', function() {
            return redirect()->route('admin.pengaduan.index');
        })->name('pelaporan.index');

        // Pengaduan (daftar laporan)
        Route::get('/pengaduan', [ReportController::class, 'index'])->name('pengaduan.index');

        // Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

/** 🔹 Laporan: detail & print (Admin & Petugas) — TANPA prefix nama agar kompatibel dengan view */
Route::middleware(['auth','role:admin|petugas'])->group(function () {
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports-print', [ReportController::class, 'printIndex'])->name('reports.print_index');
    Route::post('/reports/{report}/complete', [ReportController::class, 'complete'])->name('reports.complete');
    Route::post('/reports/{report}/approve', [ReportController::class, 'approve'])->name('reports.approve');
    Route::post('/reports/{report}/reject', [ReportController::class, 'reject'])->name('reports.reject');
    Route::post('/reports/{report}/claim', [ReportController::class, 'claim'])->name('reports.claim');
    Route::post('/reports/{report}/forward', [ReportController::class, 'forward'])->name('reports.forward');
    Route::post('/reports/{report}/progress', [ReportController::class, 'progress'])->name('reports.progress');
    
    // Statistik & Laporan
    Route::get('/statistics', [ReportStatisticsController::class, 'index'])->name('statistics.index');
    Route::get('/statistics/data', [ReportStatisticsController::class, 'getData'])->name('statistics.data');
    Route::post('/statistics/pdf', [ReportStatisticsController::class, 'printPdf'])->name('statistics.pdf');
    Route::get('/statistics/pdf-test', [ReportStatisticsController::class, 'printPdf'])->name('statistics.pdf.test');
    
    // Test route untuk debug
    Route::get('/statistics/test', function() {
        try {
            $total = \App\Models\Report::count();
            $categories = \App\Models\Report::join('report_categories', 'reports.report_category_id', '=', 'report_categories.id')
                ->select('report_categories.name', \DB::raw('COUNT(*) as total'))
                ->groupBy('report_categories.name', 'report_categories.id')
                ->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Test berhasil!',
                'total_reports' => $total,
                'categories' => $categories,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    })->name('statistics.test');
    
    // Test PDF
    Route::get('/statistics/test-pdf', function() {
        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML('<h1>Test PDF</h1><p>Ini adalah test PDF</p>');
            return $pdf->stream('test.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    })->name('statistics.test-pdf');
});

/** 🔹 Routes Admin khusus Manajemen User */
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Institutions (Instansi)
        Route::resource('institutions', \App\Http\Controllers\InstitutionController::class);
        
        // User Management dengan Role Display
        Route::get('/users-roles', [UserManagementController::class, 'index'])->name('users.roles');
        Route::get('/users-roles/json', [UserManagementController::class, 'getUsersJson'])->name('users.roles.json');
        
        // Route User Admin (existing)
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/roles', [AdminUserController::class, 'editRoles'])->name('users.edit_roles');
        Route::put('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.update_roles');

        // CRUD Users
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        
        // Trash Management (Restore & Force Delete)
        Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
        Route::delete('/users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])->name('users.force_delete');
        
        // Petugas Management
        Route::get('/petugas', [\App\Http\Controllers\Admin\PetugasController::class, 'index'])->name('petugas.index');
        Route::get('/petugas/create', [\App\Http\Controllers\Admin\PetugasController::class, 'create'])->name('petugas.create');
        Route::post('/petugas', [\App\Http\Controllers\Admin\PetugasController::class, 'store'])->name('petugas.store');
        Route::get('/petugas/{petuga}', [\App\Http\Controllers\Admin\PetugasController::class, 'show'])->name('petugas.show');
        Route::get('/petugas/{petuga}/edit', [\App\Http\Controllers\Admin\PetugasController::class, 'edit'])->name('petugas.edit');
        Route::put('/petugas/{petuga}', [\App\Http\Controllers\Admin\PetugasController::class, 'update'])->name('petugas.update');
        Route::delete('/petugas/{petuga}', [\App\Http\Controllers\Admin\PetugasController::class, 'destroy'])->name('petugas.destroy');
        
        // Petugas Trash Management
        Route::post('/petugas/{id}/restore', [\App\Http\Controllers\Admin\PetugasController::class, 'restore'])->name('petugas.restore');
        Route::delete('/petugas/{id}/force-delete', [\App\Http\Controllers\Admin\PetugasController::class, 'forceDelete'])->name('petugas.force_delete');
    });

// Test Avatar Component
Route::get('/test-avatar', function() {
    $users = \App\Models\User::all();
    return view('test-avatar', compact('users'));
})->middleware('auth');
