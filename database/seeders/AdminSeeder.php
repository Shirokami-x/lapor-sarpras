<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role; // pastikan package Spatie terpasang

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Pastikan role 'admin' ada
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Buat atau ambil user admin
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin Pertama',
                'username' => 'admin1',                  // isi field username jika kolom db wajib
                'password' => bcrypt('password123')
            ]
        );

        // Assign role admin
        if (! $user->hasRole('admin')) {
            $user->assignRole('admin');
        }
    }
}
