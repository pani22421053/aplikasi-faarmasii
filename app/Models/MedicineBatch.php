<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MedicineBatch extends Model
{
    protected $table = 'medicine_batches';

    protected $fillable = [
        'obat_id', 
        'distributor_id', 
        'no_batch', 
        'stok_masuk', 
        'sisa_stok', 
        'harga_beli', 
        'tgl_masuk', 
        'tgl_kadaluarsa'
    ];

    // Relasi ke tabel obats
    public function medicine()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    // Fitur Pintar buat Dashboard
    public function getStatusKadaluarsaAttribute()
    {
        if (!$this->tgl_kadaluarsa) return 'Data Kosong';
        $tglExp = Carbon::parse($this->tgl_kadaluarsa);
        if ($tglExp->isPast()) return 'Sudah Kadaluarsa';
        if ($tglExp->diffInMonths(now()) <= 6) return 'Hampir Kadaluarsa';
        return 'Aman';
    }

    public function getStatusStokAttribute()
    {
        if ($this->sisa_stok <= 0) return 'Habis';
        if ($this->sisa_stok <= 10) return 'Menipis';
        return 'Tersedia';
    }
}