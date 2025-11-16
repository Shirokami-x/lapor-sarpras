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
        // Hapus primary key dari username
        Schema::table('users', function (Blueprint $table) {
            $table->dropPrimary(['username']);
        });
        
        // Set id sebagai primary key (tanpa auto_increment dulu)
        Schema::table('users', function (Blueprint $table) {
            $table->primary('id');
        });
        
        // Sekarang ubah id menjadi auto_increment
        DB::statement('ALTER TABLE users MODIFY id BIGINT UNSIGNED AUTO_INCREMENT');
        
        // Hapus unique constraint dari username agar bisa duplikat
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_username_unique');
        });
        
        // Tambahkan index biasa untuk username (untuk performa pencarian)
        Schema::table('users', function (Blueprint $table) {
            $table->index('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus index username
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['username']);
        });
        
        // Drop primary key dari id
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('id')->unsigned()->change();
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropPrimary(['id']);
        });
        
        // Kembalikan username sebagai unique dan primary
        Schema::table('users', function (Blueprint $table) {
            $table->unique('username');
            $table->primary('username');
        });
    }
};
