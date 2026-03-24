@extends('layouts.app') {{-- Sesuaikan dengan layout kamu --}}

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-primary">Rekapitulasi Penjualan</h3>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('rekap.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ request('tgl_selesai') }}">
                </div>
                <div class="col-md-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="bidan" {{ request('kategori') == 'bidan' ? 'selected' : '' }}>Bidan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Cari Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="alert alert-success shadow">
        <h5>Total Pendapatan: <strong>Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong></h5>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Nota</th>
                        <th>Kategori</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semuaRekap as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>
                            <span class="badge {{ $item->kategori_pembeli== 'bidan' ? 'bg-success' : 'bg-primary' }}">
                                {{ strtoupper($item->kategori_pelanggan) }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection