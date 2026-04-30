@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Transaksi #{{ $transaksi->id }}</h5>
            <a href="{{ route('transaksi.index') }}" class="btn btn-light btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6><strong>Informasi Transaksi</strong></h6>
                    <table class="table table-borderless">
                        <tr>
                            <td width="150">Tanggal</td>
                            <td>: {{ $transaksi->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Tipe Pembeli</td>
                            <td>: <span class="badge bg-info text-dark">{{ ucfirst($transaksi->tipe_pembeli) }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <h6><strong>Rincian Obat</strong></h6>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nama Obat</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->details as $item)
                    <tr>
                        <td>{{ $item->obat->nama_obat ?? 'Obat Terhapus' }}</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Bayar</th>
                        <th class="text-end text-success" style="font-size: 1.2rem;">
                            Rp {{ number_format($transaksi->total_bayar ?? $transaksi->total_harga, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection