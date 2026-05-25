<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\MedicineBatch;
use Illuminate\Support\Facades\DB;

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
        // Ambil data obat yang stoknya masih ada
        $data_obat = Obat::where('stok', '>', 0)->get();
        return view('transaksi.create', compact('data_obat'));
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
            // 1. Simpan Header Transaksi (Tabel Utama)
            $transaksi = new Transaksi();
            $transaksi->kode_transaksi = 'TRX-' . date('YmdHis');
            $transaksi->kategori_pembeli = $request->kategori_pembeli;
            $transaksi->total_harga = $request->total_harga;
            $transaksi->save();

            foreach ($request->items as $item) {
                $sisa_kebutuhan = $item['jumlah'];

                // 2. LOGIKA FEFO: Cari batch obat yang mau expired duluan
                $batches = MedicineBatch::where('obat_id', $item['obat_id'])
                                        ->where('sisa_stok', '>', 0)
                                        ->orderBy('tgl_kadaluarsa', 'asc')
                                        ->get();

                foreach ($batches as $batch) {
                    if ($sisa_kebutuhan <= 0) break;

                    $ambil = min($batch->sisa_stok, $sisa_kebutuhan);
                    $hitung_subtotal = $ambil * $item['harga_satuan'];

                    // 3. Simpan Detail Transaksi
                    $detail = new DetailTransaksi();
                    $detail->transaksi_id = $transaksi->id;
                    $detail->obat_id = $item['obat_id'];
                    $detail->nama_obat = Obat::find($item['obat_id'])->nama_obat ?? 'Obat Terhapus';
                    $detail->medicine_batch_id = $batch->id;
                    $detail->jumlah = $ambil;
                    $detail->harga_satuan = $item['harga_satuan'];
                    $detail->subtotal = $hitung_subtotal;
                    $detail->total_bayar = $hitung_subtotal; 
                    $detail->save();

                    // 4. Potong Stok per Batch
                    $batch->sisa_stok -= $ambil;
                    $batch->save();

                    $sisa_kebutuhan -= $ambil;
                }

                // 5. Potong Stok Utama di Tabel Obats
                $obat_master = Obat::find($item['obat_id']);
                if ($obat_master) {
                    $obat_master->stok -= $item['jumlah'];
                    $obat_master->save();
                }

                // Cek jika stok batch ternyata tidak cukup
                if ($sisa_kebutuhan > 0) {
                    throw new \Exception("Stok Batch untuk " . ($obat_master->nama_obat ?? 'Obat') . " tidak mencukupi untuk logika FEFO!");
                }
            }

            DB::commit();
            
            // 🌟 PERUBAHAN DI SINI: Kirimkan redirect_url ke JavaScript agar browser tahu ke mana harus cetak
            return response()->json([
                'success' => true, 
                'message' => 'Transaksi Berhasil!',
                'redirect_url' => route('transaksi.cetak', $transaksi->id)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false, 
                'message' => 'Eror Terdeteksi: ' . $e->getMessage() . ' | Di File: ' . $e->getFile() . ' | Baris: ' . $e->getLine()
            ], 500);
        }
    }

    /**
     * 🌟 TAMBAHAN KODINGAN BARU DI SINI:
     * Fungsi untuk mengambil data struk yang akan dicetak oleh printer thermal
     */
    public function cetakStruk($id)
    {
        // Mengambil data transaksi beserta detail obatnya
        $transaksi = Transaksi::with('details.obat')->findOrFail($id);
        
        // Membuka halaman struk thermal polos (cetak_struk.blade.php)
        return view('transaksi.cetak_struk', compact('transaksi'));
    }
}