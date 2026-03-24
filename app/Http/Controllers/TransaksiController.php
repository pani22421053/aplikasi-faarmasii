<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
     public function index()
    {
        // 1. Ambil semua data transaksi dari database
        // Kita pakai with('obat') supaya bisa memanggil nama obatnya nanti
        $transaksis = \App\Models\Transaksi::with('obat')->get();

        // 2. Kirim variabel $transaksis ke halaman view
        return view('transaksi.index', compact('transaksis'));
    }

    // 1. Fungsi untuk nampilin halaman input kasir
    public function create()
    {
    // Kita pakai nama 'data_obat' supaya cocok dengan kodingan Blade kamu
    $data_obat = \App\Models\Obat::where('stok', '>', 0)->get();
    
    return view('transaksi.create', compact('data_obat'));
    }

    // 2. Fungsi untuk proses simpan transaksi
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . date('YmdHis'),
                'kategori_pembeli' => $request->kategori_pembeli,
                'total_harga' => $request->total_bayar,
            ]);

            foreach ($request->items as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'obat_id'      => $item['obat_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $obat = Obat::find($item['obat_id']);
                if ($obat) {
                    $obat->stok = $obat->stok - $item['jumlah'];
                    $obat->save();
                }
            }

            DB::commit();
            return response()->json(['message' => 'Transaksi berhasil disimpan!']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }
}