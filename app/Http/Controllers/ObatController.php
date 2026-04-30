<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\MedicineBatch;
use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pembelian;


class ObatController extends Controller
{
    /**
     * Menampilkan daftar obat dengan fitur Cari dan Filter
     */
    public function index(Request $request)
    {
        // 1. Ambil input dari form pencarian di index.blade.php
        $cari = $request->input('search');
        $kategori = $request->input('kategori');

        // 2. Query ke database dengan kondisi (When)
        $semua_obat = Obat::when($cari, function ($query, $cari) {
                return $query->where('nama_obat', 'like', '%' . $cari . '%');
            })
            ->when($kategori, function ($query, $kategori) {
                return $query->where('kategori', $kategori);
            })
            ->latest()
            ->get();

        // 3. Ambil daftar kategori unik untuk dropdown filter
        $daftar_kategori = Obat::select('kategori')->distinct()->pluck('kategori');

        return view('obat.index', compact('semua_obat', 'daftar_kategori'));
    }

    public function create()
    {
        $distributors = Distributor::all();
        
        // Ambil 5 riwayat barang masuk terbaru untuk ditampilkan di bawah form
        $riwayatMasuk = Pembelian::with('obat')->orderBy('created_at', 'desc')->take(5)->get();

        return view('obat.create', compact('distributors', 'riwayatMasuk'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required',
            'nama_obat'      => 'required',
            'kategori'       => 'required',
            'stok'           => 'required|numeric',
            'harga_modal'    => 'required|numeric',
            'tgl_kadaluarsa' => 'required|date',
            'no_batch'       => 'required', 
        ]);

        try {
            $modal = $request->harga_modal;

            // LOGIKA HARGA: Reseller +10%, Umum +25%, Bidan (Umum - 5%)
            $hargaReseller = ceil($modal + ($modal * 0.10)); 
            $hargaUmum     = ceil($modal + ($modal * 0.25)); 
            $hargaBidan    = ceil($hargaUmum - ($hargaUmum * 0.05)); 

            DB::transaction(function () use ($request, $modal, $hargaReseller, $hargaUmum, $hargaBidan) {
                
                // Simpan ke tabel OBATS
                $obat = Obat::create([
                    'barcode'        => $request->barcode,
                    'distributor_id' => $request->distributor_id,
                    'nama_obat'      => $request->nama_obat,
                    'kategori'       => $request->kategori,
                    'stok'           => $request->stok,
                    'harga_modal'    => $modal,
                    'harga_bidan'    => $hargaBidan,
                    'harga_retail'   => $hargaReseller,
                    'harga'          => $hargaUmum,
                    'tgl_kadaluarsa' => $request->tgl_kadaluarsa,
                ]);

                // Simpan ke tabel MEDICINE_BATCHES (Untuk FEFO/Stok)
                MedicineBatch::create([
                    'obat_id'         => $obat->id, 
                    'distributor_id'  => $request->distributor_id,
                    'no_batch'        => $request->no_batch,
                    'stok_masuk'      => $request->stok,
                    'sisa_stok'       => $request->stok,
                    'harga_beli'      => $modal,
                    'tgl_masuk'       => now(),
                    'tgl_kadaluarsa'  => $request->tgl_kadaluarsa,
                ]);
            });

            return redirect()->route('obat.index')->with('success', 'Data Obat Berhasil Disimpan!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Simpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        $distributors = Distributor::all();
        return view('obat.edit', compact('obat', 'distributors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_obat'      => 'required',
            'kategori'       => 'required',
            'stok'           => 'required|numeric',
            'harga_modal'    => 'required|numeric',
            'tgl_kadaluarsa' => 'required|date',
        ]);

        $obat = Obat::findOrFail($id);
        $modal = $request->harga_modal;

        // Hitung ulang harga otomatis
        $hargaReseller = ceil($modal + ($modal * 0.10)); 
        $hargaUmum     = ceil($modal + ($modal * 0.25)); 
        $hargaBidan    = ceil($hargaUmum - ($hargaUmum * 0.05)); 

        $obat->update([
            'nama_obat'      => $request->nama_obat,
            'kategori'       => $request->kategori,
            'stok'           => $request->stok,
            'harga_modal'    => $modal,
            'harga_bidan'    => $hargaBidan,
            'harga_retail'   => $hargaReseller,
            'harga'          => $hargaUmum,
            'tgl_kadaluarsa' => $request->tgl_kadaluarsa,
        ]);

        return redirect()->route('obat.index')->with('success', 'Berhasil Update Data!');
    }

    public function destroy($id)
    {
        Obat::findOrFail($id)->delete();
        return redirect()->route('obat.index')->with('success', 'Data Dihapus!');
    }
    // --- TAMBAHKAN INI DI BAGIAN BAWAH ---

    public function cekBarcode($barcode)
    {
        // Cari obat berdasarkan barcode
        $obat = Obat::where('barcode', $barcode)->first();

        if ($obat) {
            return response()->json([
                'success' => true,
                'data' => $obat
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Obat tidak ditemukan di sistem!'
            ]);
        }
    }
}