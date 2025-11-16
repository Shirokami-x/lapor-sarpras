<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

header('Content-Type: text/html; charset=utf-8');

// Get the petugas user
$petugas = User::whereHas('roles', function($q) {
    $q->where('name', 'petugas');
})->first();

if (!$petugas) {
    echo "<h1 style='color: red;'>❌ Tidak ada user dengan role petugas!</h1>";
    echo "<p>Cek hasil sebelumnya - user dengan email alifrazansetiawan123@gmail.com seharusnya punya role petugas.</p>";
    exit;
}

// Login as petugas
Auth::login($petugas);

echo "<h1 style='color: green;'>✓ Berhasil Login!</h1>";
echo "<p><strong>Name:</strong> {$petugas->name}</p>";
echo "<p><strong>Email:</strong> {$petugas->email}</p>";
echo "<p><strong>Role:</strong> Petugas</p>";

echo "<br><hr><br>";
echo "<h2>Silakan akses halaman Dashboard Petugas:</h2>";
echo "<p><a href='/dashboard/petugas' style='font-size: 18px; color: blue;'>→ Klik di sini untuk Dashboard Petugas</a></p>";
echo "<br>";
echo "<p><a href='/test-who-am-i.php'>→ Cek status login saya</a></p>";
