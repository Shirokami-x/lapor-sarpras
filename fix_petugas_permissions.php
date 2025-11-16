<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Fixing Petugas Role & Permissions</h1>";

// Get or create petugas role
$petugas = Role::firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
echo "<p>✓ Petugas role ready (ID: {$petugas->id})</p>";

// Create all required permissions
$requiredPermissions = [
    'dashboard-view',
    'report-category-view',
    'report-view',
    'report-create',
    'report-edit',
    'report-delete',
    'report-status-view',
    'report-status-create',
    'report-status-edit',
    'report-status-delete',
];

echo "<h2>Creating/Checking Permissions</h2>";
foreach ($requiredPermissions as $permName) {
    $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
    echo "<p>- {$permName} (ID: {$perm->id})</p>";
}

// Sync all permissions to petugas role
echo "<h2>Syncing Permissions to Petugas Role</h2>";
$petugas->syncPermissions($requiredPermissions);
echo "<p>✓ Synced " . count($requiredPermissions) . " permissions</p>";

// Verify
$assignedPerms = $petugas->permissions->pluck('name')->toArray();
echo "<h3>Petugas role now has:</h3>";
echo "<ul>";
foreach ($assignedPerms as $p) {
    echo "<li>$p</li>";
}
echo "</ul>";

// Find petugas user
$petugasUser = User::whereHas('roles', function($q) {
    $q->where('name', 'petugas');
})->first();

if ($petugasUser) {
    echo "<h2>Petugas User Found</h2>";
    echo "<p><strong>Name:</strong> {$petugasUser->name}</p>";
    echo "<p><strong>Email:</strong> {$petugasUser->email}</p>";
    
    // Force reload permissions
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    
    echo "<h3>User can access:</h3>";
    echo "<ul>";
    echo "<li>hasRole('petugas'): " . ($petugasUser->hasRole('petugas') ? '✓ YES' : '✗ NO') . "</li>";
    foreach ($requiredPermissions as $perm) {
        $has = $petugasUser->hasPermissionTo($perm);
        echo "<li>$perm: " . ($has ? '✓ YES' : '✗ NO') . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>⚠ No user with petugas role found!</p>";
}

echo "<br><hr><br>";
echo "<h2>✓ DONE! Clear cache dan coba login lagi:</h2>";
echo "<p><a href='/login-as-petugas.php' style='font-size: 18px; color: blue;'>→ Login as Petugas</a></p>";
