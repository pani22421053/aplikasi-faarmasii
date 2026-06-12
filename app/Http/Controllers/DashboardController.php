<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MedicineBatch;
use App\Models\Transaksi; 
use App\Models\DetailTransaksi;
use App\Models\Obat;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        
        // 🟢 1. TANGKAP INPUT KLIK DARI KOTAK ATAS (Query Parameter: ?cluster=1, 2, 3, atau all)
        $filterCluster = $request->query('cluster'); 

        // 🟢 2. HITUNG TOTAL UNTUK KOTAK INDIKATOR ATAS (Nilainya konstan/tetap)
        $totalCluster1 = Obat::where('hitungan_kmeans', 1)->count();
        $totalCluster2 = Obat::where('hitungan_kmeans', 2)->count();
        $totalCluster3 = Obat::where('hitungan_kmeans', 3)->count();
        $totalObat     = Obat::count();

        // 🟢 3. TUGAS UTAMA: Ambil data obat dari database secara fleksibel sesuai kotak yang diklik
        $dataTabelObat = Obat::query()
            ->when($search, function($query, $search) {
                // Jika ada pencarian nama obat di kolom search
                return $query->where('nama_obat', 'like', '%' . $search . '%');
            })
            ->when($filterCluster, function($query, $filterCluster) {
                // Jika salah satu dari 3 kotak klaster diklik, filter data berdasarkan angkanya
                if($filterCluster !== 'all') {
                    return $query->where('hitungan_kmeans', $filterCluster);
                }
            })
            ->orderBy('tgl_kadaluarsa', 'asc')
            ->get();

        // Rentang tahun kedaluwarsa bawaan sistem skripsi sebelumnya (dijaga agar tidak error)
        $tahunSekarang = 2026; 
        $tahunDepan = 2027; 
        $obatRentangExpired = Obat::whereYear('tgl_kadaluarsa', '>=', $tahunSekarang)
                            ->whereYear('tgl_kadaluarsa', '<=', $tahunDepan)
                            ->orderBy('tgl_kadaluarsa', 'asc')
                            ->get();

        // =========================================================================
        // JIKA YANG LOGIN ADALAH KASIR
        // =========================================================================
        if ($user->role === 'kasir') {
            $query = MedicineBatch::with('medicine');

            if ($search) {
                $query->whereHas('medicine', function($q) use ($search) {
                    $q->where('nama_obat', 'like', '%' . $search . '%');
                })->orWhere('no_batch', 'like', '%' . $search . '%');
            }

            $batches = $query->orderBy('tgl_kadaluarsa', 'asc')->get();
            $totalStok = MedicineBatch::sum('sisa_stok');
            $stokMenipis = MedicineBatch::where('sisa_stok', '<', 10)->count();

            return view('dashboard.kasir', compact(
                'user', 'batches', 'totalStok', 'stokMenipis', 'obatRentangExpired',
                'totalCluster1', 'totalCluster2', 'totalCluster3', 'totalObat', 'dataTabelObat'
            ));
        }

        // =========================================================================
        // JIKA YANG LOGIN ADALAH PEMILIK
        // =========================================================================
        if ($user->role === 'pemilik') {
            // Dibuat array kosong agar looping $batches lama di view tidak memicu error 'undefined variable'
            $batches = []; 

            // 1. Hitung ringkasan stok finansial bawaan lama
            $totalStok = MedicineBatch::sum('sisa_stok');
            $stokMenipis = MedicineBatch::where('sisa_stok', '<', 10)->count();
            
            // 2. Hitung Omzet Hari Ini
            $omzetHariIni = Transaksi::whereDate('created_at', date('Y-m-d'))->sum('total_harga');
            
            // 3. Hitung Keuntungan Hari Ini
            $keuntunganHariIni = DetailTransaksi::whereHas('transaksi', function($q) {
                    $q->whereDate('created_at', date('Y-m-d'));
                })
                ->get()
                ->sum(function($detail) {
                    $batchObat = MedicineBatch::find($detail->medicine_batch_id);
                    $hargaModal = $batchObat->harga_beli ?? 0; 
                    
                    return ($detail->harga_satuan - $hargaModal) * $detail->jumlah;
                });

            // 🟢 Kirimkan $dataTabelObat ke view pemilik agar tabel berganti isinya saat kotak diklik
            return view('dashboard.pemilik', compact(
                'user', 'batches', 'totalStok', 'stokMenipis', 'omzetHariIni', 'keuntunganHariIni', 'obatRentangExpired',
                'totalCluster1', 'totalCluster2', 'totalCluster3', 'totalObat', 'dataTabelObat'
            ));
        }
    }
}