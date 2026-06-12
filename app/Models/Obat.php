<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    // Pakai guarded kosong agar semua kolom bisa diisi otomatis (Mass Assignment)
    protected $guarded = [];

    /**
     * 🟢 RELASI UTAMA: Satu Obat memiliki banyak Batch (hasMany)
     * Ini digunakan untuk mendukung pencarian data expired terdekat (Metode FEFO)
     */
    public function batches()
    {
        // Menyambungkan ke model MedicineBatch menggunakan Foreign Key 'obat_id'
        return $this->hasMany(MedicineBatch::class, 'obat_id', 'id');
    }

    // Relasi ke Distributor (PT)
    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    // Relasi ke Detail Pembelian (Buat riwayat stok masuk)
    public function detailPembelians()
    {
        return $this->hasMany(DetailPembelian::class, 'obat_id');
    }

    // Relasi ke Detail Transaksi (Buat riwayat stok keluar/penjualan)
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_obat');
    }
}