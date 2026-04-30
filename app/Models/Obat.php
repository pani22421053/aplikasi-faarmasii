<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    // Pakai guarded kosong agar semua kolom bisa diisi otomatis (Mass Assignment)
    protected $guarded = [];

    // Relasi ke Distributor (PT)
    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    // Relasi ke Detail Pembelian (Buat riwayat stok masuk)
    public function detailPembelians()
    {
        return $this->hasMany(DetailPembelian::class);
    }

    // Relasi ke Detail Transaksi (Buat riwayat stok keluar/penjualan)
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}