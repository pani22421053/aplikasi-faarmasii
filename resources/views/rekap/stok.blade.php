@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold text-success"><i class="fas fa-boxes me-2"></i>Rekap Barang Masuk (Stok)</h3>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light">
            <form action="{{ route('rekap.stok') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold small text-muted">DARI TANGGAL</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
                </div>
                <div class="col-md-4">
                    <label class="fw-bold small text-muted">SAMPAI TANGGAL</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ request('tgl_selesai') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100 fw-bold">Cari Data Stok</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Tanggal Masuk</th>
                        <th>Nama Obat</th>
                        <th class="text-center">Stok Awal</th>
                        <th class="text-center">Barang Masuk (+)</th>
                        <th class="text-center">Stok Setelah Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMasuk as $key => $item)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td class="fw-bold">{{ $item->obat->nama_obat ?? 'Obat Terhapus' }}</td>
                        <td class="text-center bg-light">{{ $item->stok_awal }}</td>
                        <td class="text-center text-primary fw-bold">+ {{ $item->jumlah_beli }}</td>
                        <td class="text-center bg-info text-white fw-bold">
                            {{ $item->stok_awal + $item->jumlah_beli }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada data barang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection