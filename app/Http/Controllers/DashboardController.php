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
        // 1. Mengambil data user yang sedang login saat ini
        $user = Auth::user();
        $search = $request->query('search');
        $filterCluster = $request->query('cluster'); 

        // 2. MENGHITUNG ANGKA RINGKASAN CARD CLUSTER (Pasti Dinamis & Real-time dari Database)
        $totalCluster1 = Obat::where('hitungan_kmeans', 1)->count();
        $totalCluster2 = Obat::where('hitungan_kmeans', 2)->count();
        $totalCluster3 = Obat::where('hitungan_kmeans', 3)->count();
        $totalObat     = Obat::count();

        // 3. LOGIKA UNTUK MENAMPILKAN DATA TABEL OBAT DI BAWAH CARD
        $dataTabelObat = Obat::query()
            ->when($search, function($query, $search) {
                return $query->where('nama_obat', 'like', '%' . $search . '%');
            })
            ->when($filterCluster, function($query, $filterCluster) {
                if($filterCluster !== 'all') {
                    return $query->where('hitungan_kmeans', $filterCluster);
                }
            })
            ->orderBy('tgl_kadaluarsa', 'asc')
            ->get();

        // 4. LOGIKA DATA OBAT RENTANG EXPIRED (Untuk acuan data grafik/notifikasi jika diperlukan)
        $tahunSekarang = 2026; 
        $tahunDepan = 2027; 
        $obatRentangExpired = Obat::whereYear('tgl_kadaluarsa', '>=', $tahunSekarang)
            ->whereYear('tgl_kadaluarsa', '<=', $tahunDepan)
            ->orderBy('tgl_kadaluarsa', 'asc')
            ->get();

        // Standarisasi role user menjadi huruf kecil agar pengecekan if tidak sensitif (anti-error)
        $roleUser = strtolower($user->role ?? $user->username ?? '');

        // ==========================================
        // JIKA YANG LOGIN ADALAH KASIR
        // ==========================================
        if ($roleUser === 'kasir') {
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

        // ==========================================
        // JIKA YANG LOGIN ADALAH PEMILIK (DEFAULT)
        // ==========================================
        $batches = []; 
        $totalStok = MedicineBatch::sum('sisa_stok');
        $stokMenipis = MedicineBatch::where('sisa_stok', '<', 10)->count();
        
        // Menghitung omzet penjualan hari ini
        $omzetHariIni = Transaksi::whereDate('created_at', date('Y-m-d'))->sum('total_harga');
        
        // Menghitung keuntungan bersih hari ini berdasarkan harga jual dikurangi harga modal
        $keuntunganHariIni = DetailTransaksi::whereHas('transaksi', function($q) {
                $q->whereDate('created_at', date('Y-m-d'));
            })
            ->get()
            ->sum(function($detail) {
                $batchObat = MedicineBatch::find($detail->medicine_batch_id);
                $hargaModal = $batchObat->harga_beli ?? 0; 
                return ($detail->harga_satuan - $hargaModal) * $detail->jumlah;
            });

        // Mengirimkan semua data ke halaman dashboard milik
        return view('dashboard.pemilik', compact(
            'user', 'batches', 'totalStok', 'stokMenipis', 'omzetHariIni', 'keuntunganHariIni', 'obatRentangExpired',
            'totalCluster1', 'totalCluster2', 'totalCluster3', 'totalObat', 'dataTabelObat'
        ));
    }
}