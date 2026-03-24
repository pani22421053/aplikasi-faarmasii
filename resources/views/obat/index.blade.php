@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-4">Daftar Persediaan Obat</h2>

            <div class="row mb-4 align-items-end">
                <div class="col-md-3">
                    <a href="{{ route('obat.create') }}" class="btn btn-primary w-100 shadow-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Obat
                    </a>
                </div>
                <div class="col-md-9">
                    <form action="{{ route('obat.index') }}" method="GET" class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama obat..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($daftar_kategori as $kat)
                                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-dark w-100">Cari</button>
                            @if(request('search') || request('kategori'))
                                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NAMA OBAT</th>
                            <th>KATEGORI</th>
                            <th class="text-center">STOK</th>
                            <th>DETAIL HARGA (PER UNIT)</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semua_obat as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->nama_obat }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item->kategori }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item->stok < 10 ? 'bg-danger' : 'bg-success' }} px-3">
                                    {{ $item->stok }}
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-muted d-block">Reseller (10%): <strong>Rp {{ number_format($item->harga_retail, 0, ',', '.') }}</strong></span>
                                    <span class="text-info d-block">Bidan (Disc 5%): <strong>Rp {{ number_format($item->harga_bidan, 0, ',', '.') }}</strong></span>
                                    <span class="text-success fw-bold">Umum: Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('obat.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('obat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection