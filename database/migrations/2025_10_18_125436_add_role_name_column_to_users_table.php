<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hapus VIEW jika ada
        DB::statement("DROP VIEW IF EXISTS users_with_roles");
        
        // Tambahkan kolom role_name di tabel users (kolom biasa, bukan virtual)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_name', 50)->nullable()->after('avatar');
        });
        
        // Update kolom role_name dengan data dari join
        DB::statement("
            UPDATE users u
            LEFT JOIN model_has_roles mhr 
                ON u.id = mhr.model_id 
                AND mhr.model_type = 'App\\\\Models\\\\User'
            LEFT JOIN roles r 
                ON mhr.role_id = r.id
            SET u.role_name = r.name
        ");
        
        // Buat trigger untuk auto-update role_name saat data di model_has_roles berubah
        
        // Trigger saat INSERT ke model_has_roles
        DB::unprepared("
            DROP TRIGGER IF EXISTS update_user_role_after_insert;
            CREATE TRIGGER update_user_role_after_insert
            AFTER INSERT ON model_has_roles
            FOR EACH ROW
            BEGIN
                IF NEW.model_type = 'App\\\\Models\\\\User' THEN
                    UPDATE users 
                    SET role_name = (
                        SELECT name FROM roles WHERE id = NEW.role_id
                    )
                    WHERE id = NEW.model_id;
                END IF;
            END;
        ");
        
        // Trigger saat UPDATE di model_has_roles
        DB::unprepared("
            DROP TRIGGER IF EXISTS update_user_role_after_update;
            CREATE TRIGGER update_user_role_after_update
            AFTER UPDATE ON model_has_roles
            FOR EACH ROW
            BEGIN
                IF NEW.model_type = 'App\\\\Models\\\\User' THEN
                    UPDATE users 
                    SET role_name = (
                        SELECT name FROM roles WHERE id = NEW.role_id
                    )
                    WHERE id = NEW.model_id;
                END IF;
            END;
        ");
        
        // Trigger saat DELETE dari model_has_roles
        DB::unprepared("
            DROP TRIGGER IF EXISTS update_user_role_after_delete;
            CREATE TRIGGER update_user_role_after_delete
            AFTER DELETE ON model_has_roles
            FOR EACH ROW
            BEGIN
                IF OLD.model_type = 'App\\\\Models\\\\User' THEN
                    UPDATE users 
                    SET role_name = NULL
                    WHERE id = OLD.model_id;
                END IF;
            END;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus triggers
        DB::unprepared("DROP TRIGGER IF EXISTS update_user_role_after_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS update_user_role_after_update");
        DB::unprepared("DROP TRIGGER IF EXISTS update_user_role_after_delete");
        
        // Hapus kolom role_name
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role_name');
        });
        
        // Kembalikan VIEW (optional)
        DB::statement("
            CREATE OR REPLACE VIEW users_with_roles AS
            SELECT 
                u.*,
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
};
