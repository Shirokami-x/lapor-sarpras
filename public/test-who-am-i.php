<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Auth;

// Check if user is authenticated
$user = Auth::user();

header('Content-Type: text/html; charset=utf-8');
echo "<h1>Current User Info</h1>";

if ($user) {
    echo "<p><strong>Logged in:</strong> Yes</p>";
    echo "<p><strong>ID:</strong> {$user->id}</p>";
    echo "<p><strong>Name:</strong> {$user->name}</p>";
    echo "<p><strong>Email:</strong> {$user->email}</p>";
    
    echo "<h2>Roles</h2>";
    $roles = $user->roles;
    if ($roles->count() > 0) {
        echo "<ul>";
        foreach ($roles as $role) {
            echo "<li>{$role->name} (ID: {$role->id})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>⚠ No roles assigned!</p>";
    }
    
    echo "<h2>Role Checks</h2>";
    echo "<p>hasRole('admin'): " . ($user->hasRole('admin') ? 'YES' : 'NO') . "</p>";
    echo "<p>hasRole('petugas'): " . ($user->hasRole('petugas') ? 'YES' : 'NO') . "</p>";
    echo "<p>hasRole('resident'): " . ($user->hasRole('resident') ? 'YES' : 'NO') . "</p>";
} else {
    echo "<p style='color: red;'><strong>Not logged in</strong></p>";
}
