<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah enum untuk menambahkan 'pending'
        DB::statement("ALTER TABLE report_statuses MODIFY COLUMN status ENUM('pending', 'delivered', 'in_progres', 'completed', 'rejected') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke enum lama
        DB::statement("ALTER TABLE report_statuses MODIFY COLUMN status ENUM('delivered', 'in_progres', 'completed', 'rejected') NOT NULL");
    }
};
