@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            {{-- Kotak form dibuat lebih ramping (col-md-6) agar pas di layar monitor/HP --}}
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-danger text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2"></i>Masukkan Tanggal Kedaluwarsa</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- 1. Menampilkan Nama Obat (Dikunci / Readonly agar tidak bisa diubah) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nama Obat / Barang</label>
                            <input type="text" class="form-control bg-light fw-bold text-dark" value="{{ $obat->nama_barang ?? $obat->nama_obat }}" readonly>
                        </div>

                        {{-- 2. INPUT UTAMA: KALENDER EXPIRED (Menggunakan 'expired' agar singkron dengan DB dan Controller) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-danger">Tanggal Kadaluarsa (EXP)</label>
                            <input type="date" name="expired" class="form-control form-control-lg border-danger shadow-sm" value="{{ old('expired', $obat->expired) }}" required>
                            <small class="text-muted d-block mt-1">Klik ikon kalender di atas untuk memilih tanggal kedaluwarsa obat.</small>
                        </div>

                        {{-- 3. Tombol Aksi --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('obat.index') }}" class="btn btn-light px-4 border">Batal</a>
                            <button type="submit" class="btn btn-danger px-4 shadow-sm fw-bold">Simpan Tanggal</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection