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
            if (!Schema::hasColumn('reports', 'occurred_at')) {
                $table->dateTime('occurred_at')->nullable()->after('description');
            }
            if (!Schema::hasColumn('reports', 'location_text')) {
                $table->string('location_text')->nullable()->after('occurred_at');
            }
            if (!Schema::hasColumn('reports', 'institution_target')) {
                $table->string('institution_target')->nullable()->after('location_text');
            }
            if (!Schema::hasColumn('reports', 'is_anonymous')) {
                $table->boolean('is_anonymous')->default(0)->after('institution_target');
            }
            if (!Schema::hasColumn('reports', 'classification')) {
                $table->string('classification')->default('pengaduan')->after('is_anonymous');
            }
            
            // Make some columns nullable
            $table->string('image')->nullable()->change();
            $table->string('latitude')->nullable()->change();
            $table->string('longitude')->nullable()->change();
            $table->string('address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn([
                'occurred_at',
                'location_text',
                'institution_target',
                'is_anonymous',
                'classification'
            ]);
        });
    }
};
