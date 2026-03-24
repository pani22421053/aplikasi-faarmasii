<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MedicineBatch;
use App\Models\Transaksi; 
use App\Models\DetailTransaksi; // <-- WAJIB ADA INI BIAR GAK MERAH

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');

        // 1. Ambil data untuk tabel FEFO
        $query = MedicineBatch::with('medicine');

        if ($search) {
            $query->whereHas('medicine', function($q) use ($search) {
                $q->where('nama_obat', 'like', '%' . $search . '%');
            })->orWhere('no_batch', 'like', '%' . $search . '%');
        }

        $batches = $query->orderBy('tgl_kadaluarsa', 'asc')->get();

        // 2. Hitung Ringkasan Stok
        $totalStok = MedicineBatch::sum('sisa_stok');
        $stokMenipis = MedicineBatch::where('sisa_stok', '<', 10)->count();

        // 3. Hitung Omzet (Uang Masuk)
        $omzetHariIni = Transaksi::whereDate('created_at', date('Y-m-d'))->sum('total_harga');

        // 4. Hitung Keuntungan (Profit)
        $keuntunganHariIni = DetailTransaksi::whereHas('transaksi', function($q) {
                $q->whereDate('created_at', date('Y-m-d'));
            })
            ->get()
            ->sum(function($detail) {
                // Pastikan relasi 'batch' ada di model DetailTransaksi
                $hargaModal = $detail->batch->harga_beli ?? 0; 
                return ($detail->harga_satuan - $hargaModal) * $detail->jumlah;
            });

        // CUMA BOLEH ADA SATU RETURN DI SINI
        return view('dashboard.index', compact(
            'user', 
            'batches', 
            'totalStok', 
            'stokMenipis', 
            'omzetHariIni', 
            'keuntunganHariIni'
        ));
    }
}