<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; 

class RekapPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil inputan dari form filter di Blade
        $tgl_mulai = $request->tgl_mulai;
        $tgl_selesai = $request->tgl_selesai;
        $kategori = $request->kategori;

        // 2. Mulai Query dengan Eager Loading agar tidak berat
        $query = Transaksi::with(['details.obat']);

        // 3. LOGIKA FILTER TANGGAL (Penting untuk Rekap Harian)
        if ($tgl_mulai && $tgl_selesai) {
            $query->whereDate('created_at', '>=', $tgl_mulai)
                  ->whereDate('created_at', '<=', $tgl_selesai);
        }

        // 4. LOGIKA FILTER KATEGORI (Umum/Bidan)
        if ($kategori) {
            $query->where('kategori_pembeli', $kategori);
        }

        // Eksekusi pengambilan data
        $semuaRekap = $query->orderBy('created_at', 'desc')->get();

        // 5. HITUNG TOTAL PENDAPATAN (OMZET)
        $totalOmzet = $semuaRekap->sum('total_harga');

        // 6. HITUNG TOTAL KEUNTUNGAN (LABA BERSIH)
        $totalKeuntungan = 0;
        foreach ($semuaRekap as $t) {
            foreach ($t->details as $detail) {
                // Memanggil fungsi 'untung' yang ada di Model DetailTransaksi
                $totalKeuntungan += $detail->untung;
            }
        }

        // 7. Kirim semua variabel ke view rekap/index
        return view('rekap.index', compact('semuaRekap', 'totalOmzet', 'totalKeuntungan'));
    }
}