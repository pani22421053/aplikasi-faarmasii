<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $fillable = [
    'kode_transaksi', 
    'kategori_pembeli', 
    'total_harga'
    ];
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // Contoh: TR-001
            $table->string('kategori_pembeli'); // Umum, Bidan, atau Reseller
            $table->integer('total_harga'); 
            $table->timestamps(); // Ini otomatis buat kolom created_at (tanggal transaksi)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
