<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController; 
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RekapPenjualanController;
use App\Http\Controllers\RekapStokController;
use App\Http\Controllers\ObatExcelController; 

// 1. Halaman awal LANGSUNG ke Login
Route::get('/', [LoginController::class, 'index'])->name('login');

// 2. Proses Kirim Data Login ke Controller
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

// 3. Grup Middleware (Hanya bisa dibuka kalau sudah LOGIN)
Route::middleware('auth')->group(function () {
    
    // Perbaikan Rute Logout Resmi Menggunakan Metode POST
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Rute Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pemilik/dashboard', [DashboardController::class, 'index']);
    Route::get('/kasir/dashboard', [DashboardController::class, 'index']);

    // ==========================================
    // 🛒 MANAJEMEN TRANSAKSI & KASIR (SATU PINTU)
    // ==========================================
    
    // 🟢 AMAN: Rute API ditaruh paling atas agar tidak tertabrak parameter dinamis {id}
    Route::get('/transaksi/get-batch-info', [TransaksiController::class, 'getBatchInfo'])->name('transaksi.batch-info');

    // Halaman Daftar Transaksi (Khusus Pemilik)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    
    // Halaman Kasir / Scan Barcode (Kasir & Pemilik)
    Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
    
    // Proses Simpan Transaksi ke Database
    Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
    
    // Halaman Detail Nota Transaksi (Sekarang aman di bawah)
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    
    // Fitur Cetak Struk Otomatis (Tab Baru)
    Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');

    // ==========================================
    // 📦 DATA MASTER LAINNYA
    // ==========================================
    Route::resource('distributor', DistributorController::class);
    Route::resource('obat', ObatController::class);
    
    Route::get('/rekap-penjualan', [RekapPenjualanController::class, 'index'])->name('rekap.index');
    Route::get('/obat/cek-barcode/{barcode}', [ObatController::class, 'cekBarcode'])->name('obat.cekBarcode');
    Route::get('/rekap-stok', [RekapStokController::class, 'index'])->name('rekap.stok');
    
    // ==========================================
    // 📂 FITUR IMPORT EXCEL BARU (DI DALAM GRUP AUTH)
    // ==========================================
    // Jalur untuk membuka halaman form upload
    Route::get('/import-obat', [ObatExcelController::class, 'index'])->name('obat.import-view');

    // Jalur untuk memproses file Excel saat tombol submit diklik
    Route::post('/proses-obat', [ObatExcelController::class, 'prosesExcel'])->name('obat.proses-excel');
});