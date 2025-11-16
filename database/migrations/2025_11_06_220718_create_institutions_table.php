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
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama instansi
            $table->string('type'); // Jenis: pusat, provinsi, kota, kecamatan
            $table->string('category')->nullable(); // Kategori: Dinas PU, Kesehatan, Pendidikan, dll
            $table->string('province')->nullable(); // Provinsi
            $table->string('city')->nullable(); // Kota/Kabupaten
            $table->string('district')->nullable(); // Kecamatan
            $table->text('address')->nullable(); // Alamat lengkap
            $table->string('phone')->nullable(); // Nomor telepon
            $table->string('email')->nullable(); // Email
            $table->string('website')->nullable(); // Website
            $table->text('description')->nullable(); // Deskripsi
            $table->boolean('is_active')->default(true); // Status aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
