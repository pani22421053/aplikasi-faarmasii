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
        Schema::create('distributors', function (Blueprint $table) {
            $table->id();
            
            // --- TAMBAHKAN KOLOM DI SINI ---
            // Nama distributor (tambahkan unique biar gak ada data ganda)
$table->string('nama_distributor')->unique(); 

// Tambahan buat legalitas (Poin plus di mata dosen Farmasi!)
$table->string('no_ijin_pbf')->nullable(); 

// Alamat pakai text sudah benar
$table->text('alamat'); 

// Nomor telepon pakai string (panjang 20 karakter)
$table->string('no_telp', 20);
            // ------------------------------
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distributors');
    }
};
