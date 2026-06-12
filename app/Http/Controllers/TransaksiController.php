<?php

namespace App\Http\Controllers;
use App\Http\Controllers\TransaksiController;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        // Ambil transaksi terbaru di posisi paling atas
        $transaksis = Transaksi::orderBy('created_at', 'desc')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // 🟢 DIKEMBALIKAN KE KOLOM ASLI: Menggunakan tgl_kadaluarsa agar tidak eror 1054 lagi
        $data_objeto = Obat::where('stok', '>', 0)
                         ->orderBy('tgl_kadaluarsa', 'asc')
                         ->get();

        return view('transaksi.create', ['data_obat' => $data_objeto]);
    }
    
    public function show($id)
    {
        $transaksi = Transaksi::with('details.obat')->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function store(Request $request)
    {
        // Cek apakah keranjang kosong
        if (!$request->items || count($request->items) == 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang masih kosong!'], 400);
        }

        DB::beginTransaction();
        try {
            // Simpan Header Transaksi
            $transaksi = new Transaksi();
            $transaksi->kode_transaksi = 'TRX-' . date('YmdHis');
            $transaksi->kategori_pembeli = $request->kategori_pembeli;
            $transaksi->total_harga = $request->total_harga;
            $transaksi->save();

            // Loop data item belanjaan dari JSON keranjang
            foreach ($request->items as $item) {
                $obat = Obat::find($item['obat_id']);
                
                if (!$obat) {
                    throw new \Exception("Obat dengan ID tersebut tidak ditemukan!");
                }

                // Cek Validasi Stok Utama
                if ($obat->stok < $item['jumlah']) {
                    throw new \Exception("Stok untuk obat " . $obat->nama_obat . " tidak mencukupi!");
                }

                $hitung_subtotal = $item['jumlah'] * $item['harga_satuan'];

                // Simpan Ke Detail Transaksi
                $detail = new DetailTransaksi();
                $detail->transaksi_id = $transaksi->id;
                $detail->obat_id = $item['obat_id'];
                $detail->nama_obat = $obat->nama_obat ?? 'Obat Terhapus';
                $detail->jumlah = $item['jumlah'];
                $detail->harga_satuan = $item['harga_satuan'];
                $detail->subtotal = $hitung_subtotal;
                $detail->total_bayar = $hitung_subtotal; 
                $detail->save();

                // Potong Stok Utama di tabel obats
                $obat->stok -= $item['jumlah'];
                $obat->save();
            }

            DB::commit();
            
            return response()->json([
                'success' => true, 
                'message' => 'Transaksi Berhasil!',
                'redirect_url' => route('transaksi.cetak', $transaksi->id)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => 'Eror Terdeteksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fitur Cetak Struk Thermal
     */
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with('details.obat')->findOrFail($id);
        return view('transaksi.cetak_struk', compact('transaksi'));
    }

    /**
     * 🟢 DIKEMBALIKAN KE ASLI: Menggunakan tgl_kadaluarsa dan hitungan_kmeans
     * Sekarang jalur datanya dijamin sinkron dan langsung terbaca oleh AJAX halaman kasir
     */
    /**
     * 🟢 FIX FINAL: Mengambil data langsung dari tabel master 'obats'
     * Solusi instan agar tidak memicu eror akibat tabel medicine_batches yang kosong
     */
    /**
     * 🟢 FIX TERBARU: Mengambil tanggal EXPIRED langsung dari tabel utama 'obats'
     * Dijamin tanggalnya sinkron dan sama persis dengan halaman Data Obat!
     */
    public function getBatchInfo(Request $request)
    {
        try {
            $idObat = $request->query('id_obat');
            if (!$idObat) {
                return response()->json(['success' => false, 'message' => 'ID Obat tidak boleh kosong.'], 200);
            }

            // 1. Ambil data obat langsung dari tabel master obats berdasarkan ID
            $obat = \App\Models\Obat::find($idObat);
            if (!$obat) {
                return response()->json(['success' => false, 'message' => 'Obat tidak ditemukan di sistem.'], 200);
            }

            $sisaHari = 0;
            $expiredFormatted = '-';
            
            // 2. Baca tanggal kadaluarsa dari kolom yang dipakai di tabel obats
            // Kita cek tgl_kadaluarsa atau tgl_expired (menyesuaikan kolom database kamu)
            $tanggalDb = $obat->tgl_kadaluarsa ?? $obat->tgl_expired ?? null;

            if (!empty($tanggalDb)) {
                // Gunakan library Carbon untuk membaca tanggal dari database
                $tglKadaluarsa = \Carbon\Carbon::parse($tanggalDb);
                $hariIni = \Carbon\Carbon::today();
                
                // Menghitung selisih hari (Hari Ini - Tanggal Kadaluarsa) sesuai konsep sistem kamu
                $sisaHari = $tglKadaluarsa->diffInDays($hariIni, false); 
                
                // Format tampilan tanggal menjadi Hari-Bulan-Tahun (Contoh: 01-04-2027)
                $expiredFormatted = $tglKadaluarsa->format('d-m-Y');
            }

            // 3. Membaca data klaster K-Means dari tabel obat
            $clusterCode = $obat->hitungan_kmeans ?? $obat->cluster_id ?? 3; 
            $clusterName = 'Aman';
            
            if ($clusterCode == 1) {
                $clusterName = 'Hampir Kedaluwarsa';
            } elseif ($clusterCode == 2) {
                $clusterName = 'Mendekati Kedaluwarsa';
            }

            return response()->json([
                'success' => true,
                'nama_obat' => $obat->nama_obat ?? $obat->nama_barang ?? 'Nama Tidak Valid',
                'cluster_id' => $clusterCode,
                'cluster_name' => $clusterName,
                'stok' => $obat->stok ?? 0,
                'expired_formatted' => $expiredFormatted, // Ini yang dikirim ke tampilan kasir
                'sisa_hari' => $sisaHari
            ], 200);

        } catch (\Exception $e) {
            // Jika ada kendala sistem, kirim pesan eror aslinya agar mudah dilacak
            return response()->json([
                'success' => false,
                'message' => 'Eror Sistem: ' . $e->getMessage()
            ], 200);
        }
    }
}