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
        Schema::table('users', function (Blueprint $table) {
            // Hapus auto_increment dari id dulu
            $table->bigInteger('id')->unsigned()->change();
        });
        
        Schema::table('users', function (Blueprint $table) {
            // Drop primary key dari id
            $table->dropPrimary(['id']);
            
            // Set username sebagai primary key
            $table->primary('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kembalikan username dari primary key
            $table->dropPrimary(['username']);
            
            // Kembalikan id sebagai primary key auto increment
            $table->dropColumn('id');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->id()->first();
        });
    }
};
