<?php

namespace App\Imports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\ToModel;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Support\Facades\Log;

class ObatImport implements ToModel
{
    // Variabel penanda indeks kolom otomatis
    private $kolomNama = null;
    private $kolomStok = null;
    private $kolomModal = null;
    private $kolomExpired = null;

    public function model(array $row)
    {
        // 1. Deteksi otomatis posisi kolom dasar berdasarkan judul di baris pertama
        if ($this->kolomNama === null) {
            foreach ($row as $index => $value) {
                $judul = strtoupper(trim($value));
                if (str_contains($judul, 'NAMA') || str_contains($judul, 'OBAT') || str_contains($judul, 'BARANG')) {
                    $this->kolomNama = $index;
                } elseif (str_contains($judul, 'STOK') || str_contains($judul, 'QTY') || str_contains($judul, 'JUMLAH')) {
                    $this->kolomStok = $index;
                } elseif (str_contains($judul, 'MODAL') || str_contains($judul, 'BELI') || str_contains($judul, 'HARGA')) {
                    $this->kolomModal = $index;
                } elseif (str_contains($judul, 'EXP') || str_contains($judul, 'KADALUARSA') || str_contains($judul, 'KADALUWARSA')) {
                    $this->kolomExpired = $index;
                }
            }
            return null; // Lewati baris judul agar tidak masuk database
        }

        // 2. Ambil data berdasarkan posisi kolom yang sudah dideteksi otomatis
        $namaObatRaw = isset($row[$this->kolomNama]) ? trim($row[$this->kolomNama]) : '';
        
        // Proteksi jika baris kosong atau bertuliskan 'Total' atau teks judul terulang
        if (empty($namaObatRaw) || strtoupper($namaObatRaw) == 'TOTAL' || $namaObatRaw == 'NAMA BARANG' || $namaObatRaw == 'NAMA OBAT') {
            return null;
        }

        $stokRaw  = isset($row[$this->kolomStok]) ? (int)filter_var($row[$this->kolomStok], FILTER_SANITIZE_NUMBER_INT) : 0;
        $modalRaw = isset($row[$this->kolomModal]) ? (float)str_replace('.', '', $row[$this->kolomModal]) : 0;
        $expRaw   = isset($row[$this->kolomExpired]) ? trim($row[$this->kolomExpired]) : '';

        // 3. Membuat kode barcode unik dari nama obat
        $barcodeUnik = 'BAR-' . substr(md5($namaObatRaw), 0, 6);

        // 4. LOGIKA PINTAR: Cari obat lama berdasarkan nama_obat atau barcode
        $obatLama = Obat::where('nama_obat', $namaObatRaw)
                        ->orWhere('barcode', $barcodeUnik)
                        ->first();

        // 5. Konversi format tanggal kadaluarsa (Dibuat Super Ketat & Otomatis)
        $tanggal_kadaluarsa = null;
        if (!empty($expRaw)) {
            try {
                // Menghapus spasi atau karakter aneh
                $expRawClean = trim($expRaw);

                if (str_contains($expRawClean, '/')) {
                    // Jika formatnya d/m/Y (misal 01/03/2027)
                    $tanggal_kadaluarsa = Carbon::createFromFormat('d/m/Y', $expRawClean)->format('Y-m-d');
                } elseif (str_contains($expRawClean, '-')) {
                    // Cek jika formatnya bawaan database Y-m-d (2027-03-01) atau d-m-Y (01-03-2027)
                    if (strlen($expRawClean) == 10 && substr($expRawClean, 4, 1) == '-') {
                        $tanggal_kadaluarsa = Carbon::parse($expRawClean)->format('Y-m-d');
                    } else {
                        $tanggal_kadaluarsa = Carbon::createFromFormat('d-m-Y', $expRawClean)->format('Y-m-d');
                    }
                } elseif (is_numeric($expRawClean)) {
                    // Jika Excel mengirim format serial number angka murni bawaan Excel
                    $tanggal_kadaluarsa = Carbon::instance(ExcelDate::excelToDateTimeObject($expRawClean))->format('Y-m-d');
                } else {
                    $tanggal_kadaluarsa = Carbon::parse($expRawClean)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                // JIKA GAGAL, catat log dan berikan nilai fallback (2 tahun dari sekarang) agar sistem tidak kosong
                Log::error("Gagal konversi tanggal obat [".$namaObatRaw."]: " . $expRaw . " | Error: " . $e->getMessage());
                $tanggal_kadaluarsa = now()->addYears(2)->format('Y-m-d'); 
            }
        } else {
            // Jika kolom exp di Excel kosong murni, set otomatis 2 tahun ke depan
            $tanggal_kadaluarsa = now()->addYears(2)->format('Y-m-d');
        }

        // 🟢 PROSES MEMBACA HASIL K-MEANS DARI EXCEL (SINKRONISASI COCOK DENGAN KOLOM 9 / KANAN AKHIR)
        // Menyisir seluruh isi baris kolom Excel untuk menemukan string klaster akhir skripsi kamu
        $clusterMurni = 0;
        foreach ($row as $cellValue) {
            $teksKolom = strtoupper(trim($cellValue));
            if (str_contains($teksKolom, 'CLUSTER 1')) {
                $clusterMurni = 1;
                break;
            } elseif (str_contains($teksKolom, 'CLUSTER 2')) {
                $clusterMurni = 2;
                break;
            } elseif (str_contains($teksKolom, 'CLUSTER 3')) {
                $clusterMurni = 3;
                break;
            }
        }

        // Jika obat lama ketemu, akumulasikan stok dan perbarui tanggal serta klaster K-Means terbarunya
        if ($obatLama) {
            $obatLama->stok += $stokRaw;
            $obatLama->tgl_kadaluarsa = $tanggal_kadaluarsa; 
            $obatLama->hitungan_kmeans = $clusterMurni; // Update hasil data mining murni
            $obatLama->save();
            return null; 
        }

        // 6. Hitung Otomatis Harga Jual Multi-Tier
        $hargaReseller = ceil($modalRaw + ($modalRaw * 0.10)); 
        $hargaUmum     = ceil($modalRaw + ($modalRaw * 0.25)); 
        $hargaBidan    = ceil($hargaUmum - ($hargaUmum * 0.05));

        // 7. Masukkan data ke database menggunakan susunan kolom yang sah di DB Anda
        return new Obat([
            'barcode'        => $barcodeUnik,          
            'distributor_id' => 1,            
            'nama_obat'      => $namaObatRaw, 
            'kategori'       => 'Umum',                  
            'stok'           => $stokRaw,           
            'harga_modal'    => $modalRaw,                 
            'harga_bidan'    => $hargaBidan,
            'harga_retail'   => $hargaReseller, // 🟢 SUDAH FIX: Diganti dari 'retail_harga' menjadi 'harga_retail'
            'harga'          => $hargaUmum,             
            'tgl_kadaluarsa' => $tanggal_kadaluarsa, 
            'hitungan_kmeans'=> $clusterMurni, // Menyimpan hasil data mining K-Means yang valid ke DB
        ]);
    }
}