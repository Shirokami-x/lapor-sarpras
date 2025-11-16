<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{

    private $permissions = [
        'dashboard' => [
            'view',
        ],

        'user' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'resident' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report-category' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report' => [
            'view',
            'create',
            'edit',
            'delete'
        ],

        'report-status' => [
            'view',
            'create',
            'edit',
            'delete'
        ],
    ];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->permissions as $key => $value) {
            foreach ($value as $permission) {
                Permission::firstOrCreate([
                    'name' => $key . '-' . $permission,
                    'guard_name' => 'web'
                ]);
            }
        }

        // Role admin: semua permission
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ])->givePermissionTo(Permission::all());

        // Role resident: hanya permission tertentu
        Role::firstOrCreate([
            'name' => 'resident',
            'guard_name' => 'web',
        ])->givePermissionTo([
            'report-category-view',
            'report-view',
            'report-create',
            'report-edit',
            'report-delete',
            'report-status-view',
        ]);

        // Role petugas: permissions untuk mengelola laporan
        Role::firstOrCreate([
            'name' => 'petugas',
            'guard_name' => 'web',
        ])->givePermissionTo([
            'dashboard-view',
            'report-category-view',
            'report-view',
            'report-edit',
            'report-status-view',
            'report-status-create',
        ]);
    }
}
