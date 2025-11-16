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
        if (!Schema::hasColumn('reports', 'assigned_to')) {
            return;
        }

        // Bersihkan duplikasi agar penambahan unique index tidak gagal
        $dups = DB::table('reports')
            ->select('assigned_to', DB::raw('COUNT(*) as c'))
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->having('c', '>', 1)
            ->get();

        foreach ($dups as $row) {
            $ids = DB::table('reports')
                ->where('assigned_to', $row->assigned_to)
                ->orderBy('id') // pertahankan yang paling awal
                ->pluck('id')
                ->toArray();
            if (count($ids) > 1) {
                // Simpan yang pertama, kosongkan assignment sisanya
                $keepId = array_shift($ids);
                DB::table('reports')
                    ->whereIn('id', $ids)
                    ->update(['assigned_to' => null, 'assigned_at' => null]);
            }
        }

        Schema::table('reports', function (Blueprint $table) {
            // Tambahkan index unik agar 1 user hanya bisa memegang 1 laporan pada saat yang sama
            // Catatan: MySQL mengizinkan banyak NULL pada unique index, jadi laporan yang belum diassign aman.
            $table->unique('assigned_to', 'reports_assigned_to_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('reports', 'assigned_to')) {
            return;
        }
        Schema::table('reports', function (Blueprint $table) {
            // Hapus unique index jika ada
            $table->dropUnique('reports_assigned_to_unique');
        });
    }
};
