@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold text-primary"><i class="fas fa-file-invoice-dollar me-2"></i>Rekapitulasi Penjualan</h3>

    {{-- Form Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light">
            <form action="{{ route('rekap.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="fw-bold small text-muted text-uppercase">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold small text-muted text-uppercase">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ request('tgl_selesai') }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold small text-muted text-uppercase">Kategori Pembeli</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="bidan" {{ request('kategori') == 'bidan' ? 'selected' : '' }}>Bidan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                        <i class="fas fa-search me-1"></i> Cari Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Pendapatan & Keuntungan (WARNA DIPERBAIKI) --}}
    <div class="row mb-4 text-center">
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm" style="background-color: #0dcaf0;">
                <div class="card-body py-4">
                    {{-- Tulisan kecil dibuat warna hitam (text-dark) agar kontras --}}
                    <h6 class="text-uppercase small mb-2 fw-bold text-dark" style="opacity: 0.7;">
                        Total Pendapatan (Omzet)
                    </h6>
                    <h2 class="fw-bold mb-0 text-dark">
                        Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="background-color: #198754;">
                <div class="card-body py-4">
                    {{-- Tulisan kecil dibuat warna putih terang agar kontras di bg hijau tua --}}
                    <h6 class="text-uppercase small mb-2 fw-bold text-white" style="opacity: 0.9;">
                        Total Keuntungan Periode 
                        <span style="color: #ffc107;">
                            ({{ request('tgl_mulai') ? \Carbon\Carbon::parse(request('tgl_mulai'))->format('d/m/Y') : 'Awal' }} 
                            s/d 
                            {{ request('tgl_selesai') ? \Carbon\Carbon::parse(request('tgl_selesai'))->format('d/m/Y') : 'Sekarang' }})
                        </span>
                    </h6>
                    <h2 class="fw-bold mb-0 text-white">
                        Rp {{ number_format($totalKeuntungan ?? 0, 0, ',', '.') }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center py-3">No</th>
                            <th>Tanggal</th>
                            <th>No. Nota</th>
                            <th style="width: 30%;">Rincian Obat</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-end pe-4">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaRekap as $key => $item)
                        <tr>
                            <td class="text-center text-muted">{{ $key + 1 }}</td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold text-secondary">{{ $item->kode_transaksi ?? $item->no_nota }}</td>
                            <td>
                                @foreach($item->details as $detail)
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="small">• {{ $detail->obat->nama_obat ?? 'Obat Terhapus' }}</span>
                                        <span class="badge bg-light text-dark border small">{{ $detail->jumlah }} item</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $item->kategori_pembeli == 'bidan' ? 'bg-success' : 'bg-primary' }} rounded-pill px-3">
                                    {{ strtoupper($item->kategori_pelanggan ?? $item->kategori_pembeli) }}
                                </span>
                            </td>
                            <td class="text-end pe-4 fw-bold text-dark">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block text-light"></i>
                                Belum ada data transaksi untuk periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection