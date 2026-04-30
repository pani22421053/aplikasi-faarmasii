<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian; // Pastikan model Pembelian sudah ada

class RekapStokController extends Controller
{
    public function index(Request $request)
    {
        $tgl_mulai = $request->tgl_mulai;
        $tgl_selesai = $request->tgl_selesai;

        $query = Pembelian::with('obat');

        if ($tgl_mulai && $tgl_selesai) {
            $query->whereDate('created_at', '>=', $tgl_mulai)
                  ->whereDate('created_at', '<=', $tgl_selesai);
        }

        $stokMasuk = $query->orderBy('created_at', 'desc')->get();

        return view('rekap.stok', compact('stokMasuk'));
    }
}