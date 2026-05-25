<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MedicineBatch;
use App\Models\Transaksi; 
use App\Models\DetailTransaksi;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');

        // =========================================================================
        // JIKA YANG LOGIN ADALAH KASIR (Tampilan Khusus Kasir - Tanpa Data Keuangan)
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

            return view('dashboard.kasir', compact('user', 'batches', 'totalStok', 'stokMenipis'));
        }

        // =========================================================================
        // JIKA YANG LOGIN ADALAH PEMILIK (Tampilan Lengkap + Omzet + Keuntungan)
        // =========================================================================
        if ($user->role === 'pemilik') {
            $query = MedicineBatch::with('medicine');

            if ($search) {
                $query->whereHas('medicine', function($q) use ($search) {
                    $q->where('nama_obat', 'like', '%' . $search . '%');
                })->orWhere('no_batch', 'like', '%' . $search . '%');
            }

            $batches = $query->orderBy('tgl_kadaluarsa', 'asc')->get();
            
            // 1. Hitung ringkasan stok
            $totalStok = MedicineBatch::sum('sisa_stok');
            $stokMenipis = MedicineBatch::where('sisa_stok', '<', 10)->count();
            
            // 2. Hitung Omzet Hari Ini
            $omzetHariIni = Transaksi::whereDate('created_at', date('Y-m-d'))->sum('total_harga');
            
            // 3. Hitung Keuntungan Hari Ini (Sengaja dibuat manual mencari ID Batch agar BYPASS eror relasi model)
            $keuntunganHariIni = DetailTransaksi::whereHas('transaksi', function($q) {
                    $q->whereDate('created_at', date('Y-m-d'));
                })
                ->get()
                ->sum(function($detail) {
                    // Bypass relasi: Langsung tembak nyari ke model MedicineBatch berdasarkan ID-nya
                    $batchObat = MedicineBatch::find($detail->medicine_batch_id);
                    $hargaModal = $batchObat->harga_beli ?? 0; 
                    
                    return ($detail->harga_satuan - $hargaModal) * $detail->jumlah;
                });

            // Dilempar ke file views/dashboard/pemilik.blade.php
            return view('dashboard.pemilik', compact(
                'user', 'batches', 'totalStok', 'stokMenipis', 'omzetHariIni', 'keuntunganHariIni'
            ));
        }
    }
}