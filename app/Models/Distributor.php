<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = [
        'nama_distributor',
        'no_ijin_pbf', // Tambahkan ini biar sinkron sama database!
        'alamat',
        'no_telp',
    ];

    /**
     * Relasi: Satu distributor bisa punya banyak batch obat
     * Ini penting buat laporan "Pembelian per Distributor" nanti.
     */
    public function batches()
    {
        return $this->hasMany(MedicineBatch::class, 'distributor_id');
    }
}