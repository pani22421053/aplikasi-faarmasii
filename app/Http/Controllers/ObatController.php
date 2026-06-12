<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\MedicineBatch;
use App\Models\Distributor;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('search');
        $kategori = $request->input('kategori');

        $semua_obat = Obat::when($cari, function ($query, $cari) {
                return $query->where('nama_obat', 'like', '%' . $cari . '%');
            })
            ->when($kategori, function ($query, $kategori) {
                return $query->where('kategori', $kategori);
            })
            ->latest()
            ->get();

        $daftar_kategori = Obat::select('kategori')->distinct()->pluck('kategori');

        return view('obat.index', compact('semua_obat', 'daftar_kategori'));
    }

    public function create()
    {
        $distributors = Distributor::all();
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

            $hargaReseller = ceil($modal + ($modal * 0.10)); 
            $hargaUmum     = ceil($modal + ($modal * 0.25)); 
            $hargaBidan    = ceil($hargaUmum - ($hargaUmum * 0.05)); 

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

            $this->hitungKmeans();

            return redirect()->route('obat.index')->with('success', 'Data Obat Berhasil Disimpan!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Simpan: ' . $e->getMessage());
        }
    }

    public function prosesExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        try {
            $file = $request->file('file');
            $fileData = fopen($file->getRealPath(), 'r');
            
            fgetcsv($fileData); 

            while (($row = fgetcsv($fileData, 1000, ',')) !== FALSE) {
                
                if (empty($row[0])) continue;

                $namaDistributorExcel = $row[3] ?? 'Distributor Umum';

                $distributor = Distributor::firstOrCreate([
                    'nama_distributor' => trim($namaDistributorExcel)
                ]);

                $modal = floatval($row[4]);

                $hargaReseller = ceil($modal + ($modal * 0.10)); 
                $hargaUmum     = ceil($modal + ($modal * 0.25)); 
                $hargaBidan    = ceil($hargaUmum - ($hargaUmum * 0.05));

                $tglExpired = !empty($row[2]) ? Carbon::parse($row[2])->format('Y-m-d') : now()->addYears(2)->format('Y-m-d');

                $obat = Obat::create([
                    'nama_obat'      => $row[0], 
                    'stok'           => intval($row[1]), 
                    'tgl_kadaluarsa' => $tglExpired,
                    'distributor_id' => $distributor->id, 
                    'harga_modal'    => $modal,
                    'harga_retail'   => $hargaReseller,
                    'harga'          => $hargaUmum,
                    'harga_bidan'    => $hargaBidan,
                    'kategori'       => $row[5] ?? 'Obat Bebas', 
                ]);

                MedicineBatch::create([
                    'obat_id'         => $obat->id,
                    'distributor_id'  => $distributor->id,
                    'no_batch'        => $row[6] ?? 'BATCH-' . rand(100,999), 
                    'stok_masuk'      => intval($row[1]),
                    'sisa_stok'       => intval($row[1]),
                    'harga_beli'      => $modal,
                    'tgl_masuk'       => now(),
                    'tgl_kadaluarsa'  => $tglExpired,
                ]);
            }

            fclose($fileData);

            $this->hitungKmeans();

            return redirect()->route('obat.index')->with('success', 'Hebat! Data Obat Berhasil di-import & Klastering Otomatis Berbasis Bulan Diperbarui!');

        } catch (\Exception $e) {
            return redirect()->route('obat.index')->with('error', 'Gagal Import Excel: ' . $e->getMessage());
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
            'tgl_kadaluarsa' => 'required',
        ]);

        $obat = Obat::findOrFail($id);
        $tanggalInput = $request->tgl_kadaluarsa;
        
        if (str_contains($tanggalInput, '/')) {
            $parts = explode('/', $tanggalInput);
            if (count($parts) === 3) {
                $tanggalDatabase = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            } else {
                $tanggalDatabase = Carbon::parse($tanggalInput)->format('Y-m-d');
            }
        } else {
            $tanggalDatabase = Carbon::parse($tanggalInput)->format('Y-m-d');
        }

        $obat->update([
            'tgl_kadaluarsa' => $tanggalDatabase,
        ]);

        $this->hitungKmeans();

        return redirect()->route('obat.index')->with('success', 'Tanggal kedaluwarsa obat ' . $obat->nama_obat . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Obat::findOrFail($id)->delete();
        return redirect()->route('obat.index')->with('success', 'Data Dihapus!');
    }

    public function cekBarcode($barcode)
    {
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

    public function hitungKmeans()
    {
        $daftar_obat = Obat::whereNotNull('tgl_kadaluarsa')->get();

        if ($daftar_obat->isEmpty()) {
            return redirect()->route('obat.index')->with('error', 'Data obat kosong atau tidak ada tanggal kadaluarsa.');
        }

        $c1 = 9;  
        $c2 = 22; 
        $c3 = 32; 

        foreach ($daftar_obat as $obat) {
            $tgl_exp = Carbon::parse($obat->tgl_kadaluarsa);
            $hari_ini = Carbon::today();
            
            $bulan_menuju_exp = $hari_ini->diffInMonths($tgl_exp, false); 
            
            $jarak_c1 = abs($bulan_menuju_exp - $c1);
            $jarak_c2 = abs($bulan_menuju_exp - $c2);
            $jarak_c3 = abs($bulan_menuju_exp - $c3);

            $jarak_terkecil = min($jarak_c1, $jarak_c2, $jarak_c3);

            if ($jarak_terkecil == $jarak_c1) {
                $cluster_terpilih = 1;
            } elseif ($jarak_terkecil == $jarak_c2) {
                $cluster_terpilih = 2;
            } else {
                $cluster_terpilih = 3;
            }

            Obat::where('id', $obat->id)->update([
                'hitungan_kmeans' => $cluster_terpilih
            ]);
        }

        return redirect()->route('obat.index')->with('success', 'Analisis Klaster Berhasil Diperbarui Berdasarkan Putaran Satuan Bulan (Centroid: 9, 22, 32)!');
    }
}