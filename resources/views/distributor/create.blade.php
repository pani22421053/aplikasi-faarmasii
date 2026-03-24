@extends('layouts.app')

@section('content')
<div class="box" style="max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 15px;">
    <h2 class="text-center mb-4">Daftar PT Distributor Baru</h2>
    
    <form action="{{ route('distributor.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama PT / Distributor</label>
            <input type="text" name="nama_distributor" class="form-control" placeholder="Contoh: PT. Kimia Farma" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap PT" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Telepon / WA</label>
            <input type="text" name="no_telp" class="form-control" placeholder="0812..." required>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Distributor</button>
        <a href="{{ route('distributor.index') }}" class="btn btn-light w-100 mt-2">Batal</a>
    </form>
</div>
@endsection