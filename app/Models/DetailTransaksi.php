<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model // <--- PASTIKAN INI ADA KATA 'Detail'-nya!
{
    protected $table = 'detail_transaksis';

    protected $fillable = [
        'transaksi_id', 
        'obat_id', 
        'jumlah', 
        'harga_satuan', 
        'subtotal'
    ];

    // Relasi balik ke Transaksi Utama
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}