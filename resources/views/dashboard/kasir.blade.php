@extends('layouts.kasir_layout')

@section('content')
<style>
    .welcome-card { background: linear-gradient(135deg, #00BFEE, #00769A); color: white; border-radius: 20px; padding: 30px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(0,118,154,0.2); }
    .stat-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; border: none; transition: 0.3s; }
    .stat-card:hover { transform: translateY(-5px); }
    .table-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 30px; }
</style>

<div class="welcome-card">
    <h1 class="fw-bold">Halo, {{ Auth::user()->name }}! 👋</h1>
    <p class="mb-0 text-white-50">Selamat bekerja. Anda login sebagai <span class="badge bg-light text-dark fw-bold">STAFF KASIR AREA</span>.</p>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="mb-2 text-primary" style="font-size: 2.5rem;"><i class="fas fa-boxes"></i></div>
            <h6 class="text-muted fw-bold text-uppercase small">Total Stok (Unit)</h6>
            <h3 class="fw-bold text-dark">{{ number_format($totalStok, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="mb-2 text-warning" style="font-size: 2.5rem;"><i class="fas fa-exclamation-triangle"></i></div>
            <h6 class="text-muted fw-bold text-uppercase small">Stok Menipis (< 10)</h6>
            <h3 class="fw-bold text-dark">{{ $stokMenipis }} <small class="text-muted fs-6">Batch</small></h3>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h5 class="fw-bold mb-0" style="color: #00769A">
            <i class="fas fa-hourglass-half me-2"></i>Monitoring Stok FEFO
        </h5>
        
        <div class="search-box" style="width: 350px; max-width: 100%;">
            <form action="{{ route('dashboard') }}" method="GET" class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama obat atau no batch..." 
                       value="{{ request('search') }}" style="border-radius: 10px 0 0 10px;">
                <button class="btn btn-primary" type="submit" style="border-radius: 0 10px 10px 0;">
                    <i class="fas fa-search"></i>
                </button>
                @if(request('search'))
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2" style="border-radius: 10px;">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-muted small">
                    <th>NAMA OBAT</th>
                    <th>NO. BATCH</th>
                    <th>TGL. KADALUARSA</th>
                    <th class="text-center">SISA STOK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $batch)
                <tr>
                    <td class="fw-bold">{{ $batch->medicine->nama_obat }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $batch->no_batch }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($batch->tgl_kadaluarsa)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <span class="fw-bold {{ $batch->sisa_stok < 10 ? 'text-danger' : 'text-dark' }}">{{ $batch->sisa_stok }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection