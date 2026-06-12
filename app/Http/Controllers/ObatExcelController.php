<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ObatImport;

class ObatExcelController extends Controller
{
    /**
     * 1. Menampilkan halaman daftar obat (mengarahkan langsung ke index utama)
     */
    public function index()
    {
        return redirect()->route('obat.index');
    }

    /**
     * 2. Memproses file Excel/CSV menggunakan mesin jembatan ObatImport
     */
    public function prosesExcel(Request $request)
    {
        // Validasi: Karena di index.blade.php kita meminta file CSV, kita pastikan tipenya aman
        $request->validate([
            'file' => 'required'
        ]);

        try {
            // Ambil file berkas dari form input HTML
            $file = $request->file('file');

            // JALANKAN PROSES IMPORT: Memanggil mesin ObatImport untuk membedah data
            Excel::import(new ObatImport, $file);

            // Jika sukses, kembalikan ke halaman daftar obat dengan pesan hijau
            return redirect()->route('obat.index')->with('success', 'Hebat! Seluruh data obat dan hitungan K-Means dari Excel berhasil di-import masuk ke database.');

        } catch (\Exception $e) {
            // Jika ada error (misal format kolom salah), tangkap errornya dan munculkan pesan merah
            return redirect()->route('obat.index')->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }
    }
}