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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel transaksis (Tabel Utama/Parent)
            $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
            
            // Menghubungkan ke tabel obats (Biar tahu obat apa yang dibeli)
            $table->foreignId('obat_id')->constrained('obats');
            
            $table->integer('jumlah');          // Jumlah botol/tablet yang dibeli
            $table->integer('harga_satuan');    // Harga setelah diskon (Bidan/Reseller)
            $table->integer('subtotal'); 
            $table->integer('total_bayar');
       // harga_satuan x jumlah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
