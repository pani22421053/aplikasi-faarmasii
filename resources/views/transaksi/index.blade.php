@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3 class="fw-bold">Daftar Transaksi Apotek Tanjung Sari Farma</h3>
            <hr>
            
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3 shadow-sm">
                <i class="fas fa-plus"></i> Tambah Transaksi Baru
            </a>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Obat</th>
                                <th>Tipe Pembeli</th>
                                <th class="text-center">Jumlah</th>
                                <th>Total Bayar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $key => $t)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $t->created_at->format('d-m-Y H:i') }}</td>
                                
                                {{-- Menampilkan List Nama Obat --}}
                                <td>
                                    @foreach($t->details as $item)
                                        <div>
                                            {{-- Cek apakah data obat ada, kalau tidak ada tampilkan teks manual --}}
                                            • {{ $item->obat->nama_obat ?? $item->nama_obat ?? 'Obat tidak ditemukan' }}
                                        </div>
                                    @endforeach
                                </td>
                                
                                <td>
                                    <span class="badge bg-light text-primary border">
                                        {{ ucfirst($t->kategori_pembeli ?? $t->tipe_pembeli) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $t->details->sum('jumlah') }}</td>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($t->total_harga ?? $t->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ url('/transaksi/'.$t->id) }}" class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection