<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\MedicineBatch;
use App\Models\Distributor;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ObatController extends Controller
{
    /**
     * Menampilkan daftar obat dengan fitur Cari dan Filter
     */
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

    /**
     * Menampilkan form tambah obat baru
     */
    public function create()
    {
        $distributors = Distributor::all();
        $riwayatMasuk = Pembelian::with('obat')->orderBy('created_at', 'desc')->take(5)->get();

        return view('obat.create', compact('distributors', 'riwayatMasuk'));
    }
    
    /**
     * Menyimpan data obat baru dari form tambah data manual
     */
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

            // 🟢 FIX TOTAL TANDA KURUNG: Rantai DB Transaction ditutup dengan sempurna pada baris akhir
            DB::transaction(function () use ($request, $modal, $hargaReseller, $hargaUmum, $hargaBidan) {
                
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

    /**
     * FITUR AUTOMATION: IMPOR EXCEL PINTAR
     * Otomatis membuat data distributor baru jika belum terdaftar di database
     */
    public function prosesExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        try {
            $file = $request->file('file');
            $fileData = fopen($file->getRealPath(), 'r');
            
            fgetcsv($fileData); 

            DB::transaction(function () use ($fileData) {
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
            });

            fclose($fileData);
            return redirect()->route('obat.index')->with('success', 'Hebat! Data Obat & Distributor Baru Berhasil Di-import Otomatis dari Excel!');

        } catch (\Exception $e) {
            return redirect()->route('obat.index')->with('error', 'Gagal Import Excel: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit tanggal expired minimalis
     */
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        $distributors = Distributor::all();
        return view('obat.edit', compact('obat', 'distributors'));
    }

    /**
     * FIX UTAMA EDIT TANGGAL: Mengubah format inputan web ke format database MySQL
     */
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

        return redirect()->route('obat.index')->with('success', 'Tanggal kedaluwarsa obat ' . $obat->nama_obat . ' berhasil diperbarui!');
    }

    /**
     * Menghapus data obat
     */
    public function destroy($id)
    {
        Obat::findOrFail($id)->delete();
        return redirect()->route('obat.index')->with('success', 'Data Dihapus!');
    }

    /**
     * API Cek Barcode untuk transaksi kasir
     */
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
}