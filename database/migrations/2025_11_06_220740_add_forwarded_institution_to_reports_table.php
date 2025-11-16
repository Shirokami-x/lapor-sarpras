<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('forwarded_to_institution_id')->nullable()->after('assigned_to')->constrained('institutions')->onDelete('set null');
            $table->timestamp('forwarded_at')->nullable()->after('forwarded_to_institution_id');
            $table->text('forwarding_notes')->nullable()->after('forwarded_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['forwarded_to_institution_id']);
            $table->dropColumn(['forwarded_to_institution_id', 'forwarded_at', 'forwarding_notes']);
        });
    }
};
