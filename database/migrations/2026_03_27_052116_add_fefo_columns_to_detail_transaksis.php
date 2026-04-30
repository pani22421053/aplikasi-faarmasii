<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_transaksis', function (Blueprint $table) {
            // Kita tambahkan 2 kolom penting ini
            $table->string('nama_obat')->after('obat_id')->nullable(); 
            $table->unsignedBigInteger('medicine_batch_id')->after('nama_obat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('detail_transaksis', function (Blueprint $table) {
            $table->dropColumn(['nama_obat', 'medicine_batch_id']);
        });
    }
};