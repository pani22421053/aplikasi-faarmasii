@extends('layouts.app') 

@section('content')
<div class="box">
    <h2 class="text-center mb-4">Form Tambah Obat Baru</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('obat.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Distributor (PT)</label>
            <select name="distributor_id" class="form-control" required>
                <option value="">-- Pilih PT Penyuplai --</option>
                @foreach($distributors as $pt)
                    <option value="{{ $pt->id }}">{{ $pt->nama_distributor }}</option>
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

        <div class="mb-3">
            <label class="form-label">Tanggal Kadaluarsa</label>
            <input type="date" name="tgl_kadaluarsa" class="form-control" value="{{ old('tgl_kadaluarsa') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Batch</label>
            <input type="text" name="no_batch" class="form-control" required placeholder="Contoh: BATCH-001" value="{{ old('no_batch') }}">
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow">Simpan Data Obat</button>
        <a href="{{ route('obat.index') }}" class="btn btn-light w-100 mt-2">Batal</a>
    </form>
</div>

<style>
    .box { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        max-width: 600px; 
        margin: 50px auto; 
    }
    .form-label { font-weight: 600; color: #444; }
    .btn-primary { background-color: #00BFEE; border: none; }
    .btn-primary:hover { background-color: #00769A; }
</style>
@endsection