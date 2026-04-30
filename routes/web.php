<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LoginController; 
use App\Http\Controllers\TransaksiController;// Pastikan ini terpanggil
use App\Http\Controllers\RekapPenjualanController;

// 1. Halaman awal LANGSUNG ke Login (Bukan welcome lagi!)
Route::get('/', [LoginController::class, 'index'])->name('login');

// 2. Proses Kirim Data Login ke Controller (Untuk cek password)
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

// 3. Grup Middleware (Hanya bisa dibuka kalau sudah LOGIN)
Route::middleware('auth')->group(function () {
    // Rute Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tambahkan dua baris ini agar alamat dari Controller di atas ketemu jalannya:
Route::get('/pemilik/dashboard', [DashboardController::class, 'index']);
Route::get('/kasir/dashboard', [DashboardController::class, 'index']);


// Artinya: Kalau ada yang buka alamat /transaksi, panggil fungsi 'index' di TransaksiController
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::resource('distributor', DistributorController::class);
Route::resource('obat', ObatController::class);
Route::post('/transaksi/simpan', [PenjualanController::class, 'store'])->name('transaksi.simpan');
Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');

Route::get('/rekap-penjualan', [RekapPenjualanController::class, 'index'])->name('rekap.index');
// Route untuk cek barcode obat secara otomatis
Route::get('/obat/cek-barcode/{barcode}', [App\Http\Controllers\ObatController::class, 'cekBarcode'])->name('obat.cekBarcode');
Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
Route::get('/rekap-stok', [App\Http\Controllers\RekapStokController::class, 'index'])->name('rekap.stok');
});



