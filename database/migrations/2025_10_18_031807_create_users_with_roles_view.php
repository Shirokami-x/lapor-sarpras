<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Buat VIEW untuk menampilkan users dengan role-nya
        DB::statement("
            CREATE OR REPLACE VIEW users_with_roles AS
            SELECT 
                u.id,
                u.username,
                u.email,
                u.name,
                u.avatar,
                u.email_verified_at,
                u.remember_token,
                u.created_at,
                u.updated_at,
                u.deleted_at,
                r.id as role_id,
                r.name as role_name
            FROM users u
            LEFT JOIN model_has_roles mhr 
                ON u.id = mhr.model_id 
                AND mhr.model_type = 'App\\\\Models\\\\User'
            LEFT JOIN roles r 
                ON mhr.role_id = r.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus VIEW
        DB::statement("DROP VIEW IF EXISTS users_with_roles");
    }
};
