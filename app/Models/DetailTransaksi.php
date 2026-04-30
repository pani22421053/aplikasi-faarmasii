<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';

    protected $fillable = [
        'transaksi_id', 
        'obat_id', 
        'jumlah', 
        'harga_satuan', 
        'subtotal'
    ];

    // Relasi ke Transaksi Utama
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    // Relasi ke tabel Obat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    // Accessor untuk hitung keuntungan per baris
    public function getUntungAttribute()
    {
        // KITA GANTI JADI harga_modal SESUAI DATABASE KAMU
        $modal = $this->obat->harga_modal ?? 0;
        
        // (Harga Jual - Harga Modal) x Jumlah
        return ($this->harga_satuan - $modal) * $this->jumlah;
    }
}