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
    Route::get('/transaksi/get-batch-info', [TransaksiController::class, 'getBatchInfo'])->name('transaksi.batch-info');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');

    // ==========================================
    // 📦 DATA MASTER & K-MEANS SYSTEM
    // ==========================================
    Route::resource('distributor', DistributorController::class);
    
    // Rute Khusus Fitur K-Means Obat
    Route::post('/obat/hitung-kmeans', [ObatController::class, 'hitungKmeans'])->name('obat.kmeans');
    Route::get('/obat/cek-barcode/{barcode}', [ObatController::class, 'cekBarcode'])->name('obat.cekBarcode');
    Route::resource('obat', ObatController::class);
    
    Route::get('/rekap-penjualan', [RekapPenjualanController::class, 'index'])->name('rekap.index');
    Route::get('/rekap-stok', [RekapStokController::class, 'index'])->name('rekap.stok');
    
    // ==========================================
    // 📂 FITUR IMPORT EXCEL 
    // ==========================================
    Route::get('/import-obat', [ObatExcelController::class, 'index'])->name('obat.import-view');
    Route::post('/proses-obat', [ObatExcelController::class, 'prosesExcel'])->name('obat.proses-excel');
});