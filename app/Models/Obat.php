<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $fillable = [
        'distributor_id', // <--- INI WAJIB DITAMBAHKAN, PANI!
        'nama_obat',
        'kategori',
        'stok',
        'harga_modal',
        'harga_bidan',
        'harga_retail',
        'harga',
        'tgl_kadaluarsa',
    ];

    // Opsional: Kalau kamu mau buat relasi ke Distributor
    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }
}