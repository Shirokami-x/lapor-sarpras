<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // The original migration referenced `user_id` which doesn't exist on the `reports` table
            // (this project uses `resident_id`), so place the new columns after `resident_id`.
            if (!Schema::hasColumn('reports', 'assigned_to')) {
                $table->unsignedBigInteger('assigned_to')->nullable()->after('resident_id')->index();
            }
            if (!Schema::hasColumn('reports', 'assigned_at')) {
                $table->timestamp('assigned_at')->nullable()->after('assigned_to');
            }
            // Optional: add FK if you want constraints (commented to avoid issues in existing DBs)
            // $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            if (Schema::hasColumn('reports', 'assigned_at')) {
                $table->dropColumn('assigned_at');
            }
            if (Schema::hasColumn('reports', 'assigned_to')) {
                $table->dropIndex(['assigned_to']);
                $table->dropColumn('assigned_to');
            }
        });
    }
};
