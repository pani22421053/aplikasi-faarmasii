@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3>Daftar Transaksi Apotek Tanjung Sari Farma</h3>
            <hr>
            
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3">
                + Tambah Transaksi Baru
            </a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Obat</th>
                        <th>Tipe Pembeli</th>
                        <th>Jumlah</th>
                        <th>Total Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $key => $t)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $t->created_at->format('d-m-Y') }}</td>
                        <td>{{ $t->obat?->nama_obat ?? 'Obat Terhapus' }}</td>                        
                        <td>{{ $t->tipe_pembeli }}</td>
                        <td>{{ $t->jumlah }}</td>
                        <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn btn-info btn-sm">Detail</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data transaksi hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection