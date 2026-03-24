<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; 

class RekapPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil input filter
        $tglMulai = $request->get('tgl_mulai');
        $tglSelesai = $request->get('tgl_selesai');
        $kategori = $request->get('kategori');

        $query = Transaksi::query();

        // 2. Filter Tanggal
        if ($tglMulai && $tglSelesai) {
            $query->whereBetween('created_at', [$tglMulai . " 00:00:00", $tglSelesai . " 23:59:59"]);
        }

        // 3. Filter Kategori (Sudah disesuaikan ke kategori_pembeli)
        if ($kategori) {
            $query->where('kategori_pembeli', $kategori);
        }

        // 4. Ambil data terbaru
        $semuaRekap = $query->latest()->get();

        // 5. Hitung Total (Sudah disesuaikan ke total_harga)
        $totalOmzet = $semuaRekap->sum('total_harga');

        return view('rekap.index', compact('semuaRekap', 'totalOmzet'));
    }
}