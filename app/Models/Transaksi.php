<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Tambahkan 'total_harga' di sini agar diizinkan masuk ke database
    protected $fillable = ['kode_transaksi', 'kategori_pembeli', 'total_harga'];

    public function details() {
        return $this->hasMany(DetailTransaksi::class);
    }
    // public function details() {
    //return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
//}
    public function obat()
    {
    // Transaksi ini "Milik" (belongsTo) model Obat
    return $this->belongsTo(Obat::class, 'obat_id');
    }
}
