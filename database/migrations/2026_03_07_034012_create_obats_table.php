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
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            
            // 1. Kunci tamu (Foreign Key)
            // nullable() supaya kalau distributor belum dipilih, data obat tetap bisa masuk (buat ngetes)
            $table->foreignId('distributor_id')->nullable()->constrained('distributors')->onDelete('cascade');
            
            // 2. Data detail obat
            $table->string('nama_obat');
            $table->string('kategori')->nullable(); // Ditambah nullable biar nggak gampang error
            $table->integer('stok')->default(0); // Default 0 supaya kalau lupa isi nggak crash
            
            // 3. Harga-harga
            $table->decimal('harga_modal', 15, 2)->default(0);
            $table->decimal('harga_bidan', 15, 2)->default(0);
            $table->decimal('harga_retail', 15, 2)->default(0);
            $table->decimal('harga', 15, 2)->default(0); 
            
            // 4. Tanggal
            $table->date('tgl_kadaluarsa')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};