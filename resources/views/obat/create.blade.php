@extends('layouts.app') 

@section('content')
<div class="container pb-5">
    <div class="box">
        <h2 class="text-center mb-4 fw-bold" style="color: #00769A;">Form Tambah Obat Baru</h2>
        
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
        @endif

        <form action="{{ route('obat.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Barcode Obat</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-barcode"></i></span>
                    <input type="text" name="barcode" class="form-control border-start-0" placeholder="Scan atau ketik barcode di sini" value="{{ old('barcode') }}" required autofocus>
                </div>
                <small class="text-muted">Gunakan alat scanner atau ketik manual kode barcodenya.</small>
            </div>    

            <div class="mb-3">
                <label class="form-label">Pilih Distributor (PT)</label>
                <select name="distributor_id" class="form-select" required>
                    <option value="">-- Pilih PT Penyuplai --</option>
                    @foreach($distributors as $pt)
                        <option value="{{ $pt->id }}" {{ old('distributor_id') == $pt->id ? 'selected' : '' }}>
                            {{ $pt->nama_distributor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Obat</label>
                <input type="text" name="nama_obat" class="form-control" placeholder="Contoh: Panadol" value="{{ old('nama_obat') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Sirup/Tablet" value="{{ old('kategori') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" placeholder="0" value="{{ old('stok') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Modal (Rp)</label>
                <input type="number" name="harga_modal" class="form-control" placeholder="5000" value="{{ old('harga_modal') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" name="tgl_kadaluarsa" class="form-control" value="{{ old('tgl_kadaluarsa') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Batch</label>
                    <input type="text" name="no_batch" class="form-control" required placeholder="BATCH-001" value="{{ old('no_batch') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm mb-2">
                <i class="fas fa-save me-1"></i> Simpan Data Obat
            </button>
            <a href="{{ route('obat.index') }}" class="btn btn-light w-100 border text-muted">Batal</a>
        </form>
    </div>

    {{-- TABLE REKAP BARANG MASUK TERBARU --}}
    <div class="mt-5 mx-auto" style="max-width: 800px;">
        <h4 class="mb-3 fw-bold text-dark"><i class="fas fa-history me-2 text-primary"></i>5 Riwayat Barang Masuk Terakhir</h4>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-3">Tanggal</th>
                                <th>Nama Obat</th>
                                <th class="text-center">Stok Awal</th>
                                <th class="text-center">Jumlah Masuk</th>
                                <th class="text-center">Stok Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatMasuk ?? [] as $riwayat)
                            <tr>
                                <td class="px-3 small">{{ $riwayat->created_at->format('d/m/Y H:i') }}</td>
                                <td class="fw-bold text-secondary">{{ $riwayat->obat->nama_obat ?? '-' }}</td>
                                <td class="text-center">{{ $riwayat->stok_awal ?? 0 }}</td>
                                <td class="text-center text-success fw-bold">+ {{ $riwayat->jumlah_beli }}</td>
                                <td class="text-center bg-light fw-bold">
                                    {{ ($riwayat->stok_awal ?? 0) + $riwayat->jumlah_beli }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">Belum ada riwayat barang masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .box { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        max-width: 600px; 
        margin: 30px auto; 
    }
    .form-label { font-weight: 600; color: #555; font-size: 0.9rem; }
    .btn-primary { background-color: #00BFEE; border: none; }
    .btn-primary:hover { background-color: #00769A; transition: 0.3s; }
    .table thead th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
</style>
@endsection