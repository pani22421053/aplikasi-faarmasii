<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    // Kasih tahu Laravel kalau nama tabelnya adalah 'pembelians'
    protected $table = 'pembelians';

    protected $fillable = [
        'obat_id', 
        'distributor_id', 
        'jumlah_beli', 
        'harga_beli', 
        'stok_awal', 
        'no_batch', 
        'tgl_kadaluarsa'
    ];

    // Penting: Relasi ke tabel Obat supaya nama obatnya muncul di tabel riwayat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}