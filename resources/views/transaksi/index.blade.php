@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            
            {{-- 🌟 PROTEKSI LEVEL VIEW: Pastikan Hanya Pemilik yang Bisa Melihat Daftar Transaksi Ini --}}
            @if(auth()->user()->role === 'pemilik')
                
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
                                    
                                    {{-- Menampilkan List Nama Obat secara Dinamis --}}
                                    <td>
                                        @foreach($t->details as $item)
                                            <div>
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

            {{-- 🌟 JIKA KASIR YANG MENCOBA MASUK, TAMPILKAN PESAN BLOKIR MODERN --}}
            @else
                <div class="text-center py-5 my-5">
                    <div class="display-1 text-danger fw-bold mb-3"><i class="fas fa-lock"></i> 403</div>
                    <h2 class="fw-bold text-secondary">Akses Ditolak!</h2>
                    <p class="text-muted fs-5">Maaf, halaman data master riwayat transaksi ini hanya boleh diakses oleh Pemilik Apotek.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary px-4 mt-2 shadow"><i class="fas fa-home me-2"></i> Kembali ke Dashboard Kasir</a>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection