<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel obats (Pastikan nama tabelnya 'obats' atau 'medicines' sesuai di phpMyAdmin kamu)
            $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
            
            // Relasi ke tabel distributors
            $table->foreignId('distributor_id')->constrained('distributors')->onDelete('cascade');
            
            $table->string('no_batch');
            $table->integer('stok_masuk');
            $table->integer('sisa_stok');
            $table->decimal('harga_beli', 12, 2); 
            $table->date('tgl_masuk');
            $table->date('tgl_kadaluarsa'); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
    }
};