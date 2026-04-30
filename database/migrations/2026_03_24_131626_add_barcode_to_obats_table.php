<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::table('obats', function (Blueprint $table) {
        // Kita pakai string karena nomor barcode bisa panjang
        // unique() supaya satu barcode cuma buat satu obat
        // nullable() supaya obat lama yang belum ada barcodenya nggak error
        $table->string('barcode')->unique()->nullable()->after('id');
    });
    }

public function down()
    {
    Schema::table('obats', function (Blueprint $table) {
        $table->dropColumn('barcode');
    });
    }
};
