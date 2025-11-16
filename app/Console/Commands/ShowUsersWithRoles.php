<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ShowUsersWithRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:show-roles {--format=table : Output format (table|json|sql)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tampilkan semua user beserta role-nya';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $format = $this->option('format');

        // Query untuk mendapatkan users dengan role
        $users = DB::select("
            SELECT 
                u.id,
                u.username,
                u.email,
                u.name,
                r.name as role_name,
                r.id as role_id,
                u.created_at
            FROM users u
            LEFT JOIN model_has_roles mhr ON u.id = mhr.model_id AND mhr.model_type = 'App\\\\Models\\\\User'
            LEFT JOIN roles r ON mhr.role_id = r.id
            WHERE u.deleted_at IS NULL
            ORDER BY u.id
        ");

        if (empty($users)) {
            $this->warn('Tidak ada user yang ditemukan.');
            return 0;
        }

        switch ($format) {
            case 'json':
                $this->line(json_encode($users, JSON_PRETTY_PRINT));
                break;

            case 'sql':
                $this->info('Query SQL untuk melihat user dengan role:');
                $this->line("
SELECT 
    u.id,
    u.username,
    u.email,
    u.name,
    r.name as role_name
FROM users u
LEFT JOIN model_has_roles mhr ON u.id = mhr.model_id AND mhr.model_type = 'App\\\\Models\\\\User'
LEFT JOIN roles r ON mhr.role_id = r.id
WHERE u.deleted_at IS NULL
ORDER BY u.id;
                ");
                break;

            case 'table':
            default:
                $this->info('📋 Daftar User dengan Role:');
                $this->newLine();

                // Konversi ke array untuk tabel
                $data = array_map(function($user) {
                    return [
                        'ID' => $user->id,
                        'Username' => $user->username,
                        'Email' => $user->email,
                        'Nama' => $user->name,
                        'Role' => $user->role_name ?? '❌ Tidak ada role',
                    ];
                }, $users);

                $this->table(
                    ['ID', 'Username', 'Email', 'Nama', 'Role'],
                    $data
                );

                $this->newLine();
                $this->info('Total: ' . count($users) . ' user(s)');
                break;
        }

        return 0;
    }
}
