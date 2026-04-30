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
            // 1. Simpan Header Transaksi
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . date('YmdHis'),
                'kategori_pembeli' => $request->kategori_pembeli,
                'total_harga' => $request->total_bayar,
            ]);

            foreach ($request->items as $item) {
                $sisa_kebutuhan = $item['jumlah'];

                // 2. LOGIKA FEFO: Cari batch obat dari yang paling mau expired (ASC)
                // 2. LOGIKA FEFO: Cari batch obat yang mau expired duluan
                $batches = MedicineBatch::where('obat_id', $item['obat_id'])
                            ->where('sisa_stok', '>', 0) // Pakai sisa_stok sesuai Model
                            ->orderBy('tgl_kadaluarsa', 'asc') // Pakai tgl_kadaluarsa sesuai Model
                            ->get();

                foreach ($batches as $batch) {
                    if ($sisa_kebutuhan <= 0) break;

                    $ambil = min($batch->sisa_stok, $sisa_kebutuhan);

                    // 3. Simpan Detail
                    DetailTransaksi::create([
                        'transaksi_id'      => $transaksi->id,
                        'obat_id'           => $item['obat_id'],
                        'nama_obat'         => Obat::find($item['obat_id'])->nama_obat ?? 'Obat Terhapus', 
                        'medicine_batch_id' => $batch->id,
                        'jumlah'            => $ambil,
                        'harga_satuan'      => $item['harga_satuan'],
                        'subtotal'          => $ambil * $item['harga_satuan'],
                    ]);

                    // 4. Potong Stok per Batch
                    $batch->sisa_stok -= $ambil; // Pakai sisa_stok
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
                    throw new \Exception("Stok Batch untuk " . $obat_master->nama_obat . " tidak mencukupi untuk logika FEFO!");
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaksi Berhasil!']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }
}