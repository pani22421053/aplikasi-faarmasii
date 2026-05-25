@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow border-0 mb-4" style="border-radius: 12px; background-color: #ffffff;">
        <div class="card-body p-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Daftar Persediaan Obat</h2>
                    <p class="text-muted small mb-0">Manajemen stok dan multi-tier pricing Apotek Tanjung Sari Farma</p>
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('obat.index') }}" method="GET" class="m-0">
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden; width: 280px;">
                            <input type="text" name="search" class="form-control border-end-0 py-2" 
                                   placeholder="Cari obat atau kategori..." 
                                   value="{{ request('search') }}" style="border-color: #dee2e6; font-size: 0.9rem;">
                            <button class="btn btn-dark px-3" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @if(request('search'))
                                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-2.5" title="Reset">
                                    <i class="fas fa-undo"></i>
                                </a>
                            @endif
                        </div>
                    </form>

                    @if(auth()->user()->username === 'pemilik')
                        <a href="{{ route('obat.create') }}" class="btn btn-primary px-3 py-2 shadow-sm fw-bold text-nowrap" style="border-radius: 8px; font-size: 0.9rem;">
                            <i class="fas fa-plus me-1"></i>Tambah Obat
                        </a>
                    @endif
                </div>
            </div>

            @if(request('search'))
                <div class="alert alert-info py-2 px-3 mb-3 border-0 bg-info-subtle text-info d-inline-block small" style="border-radius: 8px;">
                    Menampilkan hasil untuk kata kunci: <strong>"{{ request('search') }}"</strong>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle border-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">NAMA OBAT</th>
                            <th>KATEGORI</th>
                            <th class="text-center">STOK</th>
                            <th>DETAIL HARGA MULTI-TIER (PER UNIT)</th>
                            @if(auth()->user()->username === 'pemilik')
                                <th class="text-center" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">AKSI</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semua_obat as $item)
                        <tr class="border-bottom">
                            <td class="fw-bold text-secondary ps-3 py-3">{{ $item->nama_obat }}</td>
                            <td><span class="badge bg-info-subtle text-info px-2 py-1 border border-info-subtle">{{ $item->kategori }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item->stok < 10 ? 'bg-danger' : 'bg-success' }} px-3 py-1.5 fw-bold" style="border-radius: 20px;">
                                    {{ $item->stok }}
                                </span>
                            </td>
                            <td>
                                <div class="p-2 bg-light rounded" style="font-size: 0.85rem; max-width: 320px;">
                                    <div class="d-flex justify-content-between {{ auth()->user()->username === 'pemilik' ? 'mb-1' : '' }}">
                                        <span class="text-muted">Umum:</span>
                                        <span class="fw-bold text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    @if(auth()->user()->username === 'pemilik')
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Reseller (10%):</span>
                                            <span class="fw-bold text-dark">Rp {{ number_format($item->harga_retail, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Bidan (Disc 5%):</span>
                                            <span class="fw-bold text-primary">Rp {{ number_format($item->harga_bidan, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            
                            @if(auth()->user()->username === 'pemilik')
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('obat.edit', $item->id) }}" class="btn btn-sm btn-warning fw-bold text-white px-3">Edit</a>
                                    <form action="{{ route('obat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus obat ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger fw-bold px-3">Hapus</button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->username === 'pemilik' ? 5 : 4 }}" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-2x d-block mb-2 text-muted"></i> Data obat tidak ditemukan atau belum tersedia.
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