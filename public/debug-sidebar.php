<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Auth;

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Debug Sidebar Link</h1>";

$user = Auth::user();

if (!$user) {
    echo "<p style='color: red;'><strong>❌ Not logged in</strong></p>";
    echo "<p><a href='/login-as-petugas.php'>→ Login as Petugas</a></p>";
    exit;
}

echo "<h2>Current User</h2>";
echo "<p><strong>ID:</strong> {$user->id}</p>";
echo "<p><strong>Name:</strong> {$user->name}</p>";
echo "<p><strong>Email:</strong> {$user->email}</p>";

echo "<h2>Role Checks (Blade Variables)</h2>";
$isAdmin = $user->hasRole('admin');
$isPetugas = $user->hasRole('petugas');

echo "<p>\$isAdmin = " . ($isAdmin ? 'true' : 'false') . "</p>";
echo "<p>\$isPetugas = " . ($isPetugas ? 'true' : 'false') . "</p>";

echo "<h2>Expected Dashboard Link</h2>";
if ($isAdmin) {
    echo "<p>Should link to: <strong>/dashboard/admin</strong> (route: dashboard.admin)</p>";
    echo "<p style='color: orange;'>⚠ User is ADMIN, not petugas!</p>";
} elseif ($isPetugas) {
    echo "<p>Should link to: <strong>/dashboard/petugas</strong> (route: dashboard.petugas)</p>";
    echo "<p style='color: green;'>✓ User is PETUGAS</p>";
} else {
    echo "<p>Should link to: <strong>/dashboard</strong> (route: dashboard.user)</p>";
    echo "<p style='color: red;'>⚠ User is RESIDENT or no role</p>";
}

echo "<h2>Test Links</h2>";
echo "<ul>";
echo "<li><a href='/dashboard/admin'>Try accessing /dashboard/admin</a></li>";
echo "<li><a href='/dashboard/petugas'>Try accessing /dashboard/petugas</a></li>";
echo "<li><a href='/dashboard'>Try accessing /dashboard</a></li>";
echo "</ul>";

echo "<h2>All Roles for This User</h2>";
$roles = $user->roles;
if ($roles->count() > 0) {
    echo "<ul>";
    foreach ($roles as $role) {
        echo "<li><strong>{$role->name}</strong> (ID: {$role->id})</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>No roles assigned!</p>";
}
