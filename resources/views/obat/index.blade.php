@extends('layouts.app')

@section('content')
<style>
    /* 🎨 HIGH-CONTRAST ACCESSIBLE DESIGN (RAMAH LANSIA & SANGAT USER FRIENDLY) */
    :root {
        --biru-figma: #00BFEE;
        --biru-gelap: #00769A;
        --putih-bg: #F0F2F5;
        --text-utama-pekat: #1a202c;
        --text-sekunder: #4a5568;
    }

    /* Card Pembungkus Utama - Dibuat Fleksibel Melebar */
    .table-wrapper-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02) !important;
        border: 1px solid #cbd5e1 !important;
        padding: 24px;
        margin-bottom: 25px;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* 🟢 PERBAIKAN: Diubah kembali ke 'auto' agar lebar kolom menyesuaikan isi secara alami */
    .table-modern-clean {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto; 
    }

    /* Kepala Tabel dengan Kontras Tinggi */
    .table-modern-clean thead tr {
        background-color: #e2e8f0 !important;
    }
    
    .table-modern-clean th {
        color: #005670 !important;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
        border-bottom: 3px solid #cbd5e1 !important;
        /* 🟢 TAMBAHAN: Mencegah judul kolom (seperti TANGGAL EXP) patah jadi dua baris */
        white-space: nowrap; 
    }

    /* Baris Data */
    .table-modern-clean tbody tr {
        border-bottom: 1px solid #cbd5e1;
        transition: background-color 0.2s ease;
    }

    .table-modern-clean tbody tr:hover {
        background-color: #f7fafc !important;
    }

    .table-modern-clean td {
        padding: 18px 16px;
        vertical-align: middle;
        color: var(--text-utama-pekat);
        font-size: 0.95rem;
    }

    /* BADGE STOK SUPER TEBAL */
    .stok-badge-danger {
        background-color: #e53e3e !important;
        color: #ffffff !important;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.9rem;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(229, 62, 62, 0.2);
    }

    .stok-badge-success {
        background-color: #2f855a !important;
        color: #ffffff !important;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.9rem;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(47, 133, 90, 0.2);
    }

    /* 🟢 PERBAIKAN: Kotak Ringkasan Harga Multi-Tier diberi min-width agar teks di dalamnya aman */
    .price-tier-card {
        background: #f8fafc;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.95rem;
        border: 1px solid #cbd5e1;
        width: 100%;
        min-width: 220px; 
    }

    /* 🟢 TAMBAHAN: Memastikan teks di dalam badge cluster tidak melipat/menabrak elemen lain */
    .badge-cluster-fix {
        white-space: nowrap;
        display: inline-block;
    }

    /* 🎨 TOMBOL AKSI IKONIK */
    .btn-edit-icon {
        background-color: #dd6b20 !important;
        color: #ffffff !important;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(221, 107, 32, 0.2);
        transition: 0.2s;
        text-decoration: none;
    }
    .btn-edit-icon:hover {
        background-color: #c05621 !important;
        transform: scale(1.05);
    }

    .btn-hapus-icon {
        background-color: #e53e3e !important;
        color: #ffffff !important;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(229, 62, 62, 0.2);
        transition: 0.2s;
    }
    .btn-hapus-icon:hover {
        background-color: #9b2c2c !important;
        transform: scale(1.05);
    }
</style>

{{-- 🟢 PERBAIKAN: Memakai container-fluid asli bootstrap namun dikombinasikan dengan w-100 --}}
<div class="container-fluid w-100 px-4 mt-3">
    <div class="card table-wrapper-card">
        <div class="card-body p-0">
            
            {{-- Bagian Atas: Header Informasi & Tombol Navigasi --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1" style="color: var(--biru-gelap) !important;"><i class="fas fa-boxes me-2"></i>Daftar Persediaan Obat</h2>
                    <p class="text-muted small mb-0">Manajemen stok dan pelacakan masa kedaluwarsa Apotek Tanjung Sari Farma</p>
                </div>
                
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <form action="{{ route('obat.index') }}" method="GET" class="m-0">
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden; width: 260px;">
                            <input type="text" name="search" class="form-control border-end-0 py-2" 
                                   placeholder="Cari obat..." 
                                   value="{{ request('search') }}" style="font-size: 0.9rem; border-color: #cbd5e1;">
                            <button class="btn btn-dark px-3" type="submit" style="background-color: var(--biru-gelap); border: none;">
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
                        <form action="{{ route('obat.kmeans') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark px-3 py-2 shadow-sm fw-bold" style="border-radius: 8px; font-size: 0.9rem; border: 1px solid var(--biru-gelap); color: var(--biru-gelap);">
                                <i class="fas fa-sync me-1"></i> Hitung K-Means
                            </button>
                        </form>

                        <a href="{{ route('obat.create') }}" class="btn btn-primary px-3 py-2 shadow-sm fw-bold text-nowrap" style="border-radius: 8px; font-size: 0.9rem; background-color: var(--biru-figma); border: none; color: #1a202c;">
                            <i class="fas fa-plus me-1"></i>Tambah Obat
                        </a>
                    @endif
                </div>
            </div>

            {{-- Fitur Unggah File CSV Excel --}}
            @if(auth()->user()->username === 'pemilik')
                <div class="card p-3 mb-4 bg-light border-0" style="border-radius: 12px; border-left: 4px solid #198754 !important; border: 1px solid #cbd5e1;">
                    <form action="{{ route('obat.proses-excel') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center">
                        @csrf
                        <div class="col-auto">
                            <label for="file" class="col-form-label fw-bold text-secondary" style="font-size: 0.85rem;">
                                <i class="fas fa-file-excel text-success me-1"></i> Import CSV:
                            </label>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <input type="file" name="file" class="form-control" id="file" required style="border-radius: 6px 0 0 6px; border-color: #cbd5e1;">
                                <button class="btn btn-success px-3 fw-bold" type="submit" style="border-radius: 0 6px 6px 0;">
                                    <i class="fas fa-upload me-1"></i> Proses
                                </button>
                            </div>
                        </div>
                        <div class="col-auto">
                            <small class="text-dark" style="font-size: 0.75rem;">Format wajib: <strong>CSV UTF-8</strong>.</small>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Flash Alert System --}}
            @if(session('success'))
                <div class="alert alert-success py-2 px-3 mb-3 border-0 bg-success-subtle text-success small" style="border-radius: 8px;">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3 border-0 bg-danger-subtle text-danger small" style="border-radius: 8px;">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Tabel Struktur Pintar --}}
            <div class="table-responsive">
                <table class="table-modern-clean align-middle">
                    <thead>
                        <tr>
                            {{-- 🟢 PERBAIKAN: Menghapus persentase % manual agar kolom membagi lebar secara otomatis --}}
                            <th class="ps-3">Nama Obat</th>
                            <th class="text-center">Stok</th>
                            <th>Tanggal Exp</th> 
                            <th>Status Klaster</th> 
                            <th>Detail Harga Multi-Tier (Per Unit)</th>
                            @if(auth()->user()->username === 'pemilik')
                                <th class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semua_obat as $item)
                        <tr>
                            {{-- Nama Obat --}}
                            <td class="fw-bold ps-3" style="color: #000000 !important; font-size: 1rem;">
                                {{ $item->nama_obat ?? $item->nama_barang ?? 'Nama Tidak Terbaca' }}
                            </td>
                            
                            {{-- Stok --}}
                            <td class="text-center">
                                @if($item->stok < 10)
                                    <span class="stok-badge-danger">{{ $item->stok }}</span>
                                @else
                                    <span class="stok-badge-success">{{ $item->stok }}</span>
                                @endif
                            </td>

                            {{-- Tanggal Expired --}}
                            <td class="fw-bold text-nowrap" style="color: #2d3748 !important;">
                                {{ $item->tgl_kadaluarsa ? \Carbon\Carbon::parse($item->tgl_kadaluarsa)->format('d-m-Y') : '-' }}
                            </td>

                            {{-- Cluster K-Means --}}
                            <td>
                                @if($item->tgl_kadaluarsa)
                                    @if($item->hitungan_kmeans == 1)
                                        <span class="badge bg-danger text-white px-2 py-1.5 fw-bold badge-cluster-fix" style="font-size: 0.8rem; border-radius: 6px; box-shadow: 0 2px 4px rgba(229,62,62,0.2);">Cluster 1: Kritis (Dekat Exp)</span>
                                    @elseif($item->hitungan_kmeans == 2)
                                        <span class="badge bg-warning text-dark px-2 py-1.5 fw-bold badge-cluster-fix" style="font-size: 0.8rem; border-radius: 6px; box-shadow: 0 2px 4px rgba(221,107,32,0.2);">Cluster 2: Waspada (Menengah)</span>
                                    @elseif($item->hitungan_kmeans == 3)
                                        <span class="badge bg-success text-white px-2 py-1.5 fw-bold badge-cluster-fix" style="font-size: 0.8rem; border-radius: 6px; box-shadow: 0 2px 4px rgba(47,133,90,0.2);">Cluster 3: Aman (Sangat Lama)</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2 py-1.5 fw-bold badge-cluster-fix" style="font-size: 0.8rem; border-radius: 6px;">Menunggu Perhitungan</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1.5 fw-bold badge-cluster-fix" style="font-size: 0.8rem; border-radius: 6px;">Tanpa Tanggal</span>
                                @endif
                            </td>

                            {{-- Detail Harga --}}
                            <td>
                                <div class="price-tier-card shadow-sm">
                                    <div class="d-flex justify-content-between mb-1 gap-4" style="color: #1a202c; white-space: nowrap;">
                                        <span class="fw-bold">Umum:</span>
                                        <span class="fw-bold text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </div>
                                    @if(auth()->user()->username === 'pemilik')
                                        <div class="d-flex justify-content-between mb-1 gap-4" style="color: #2d3748; white-space: nowrap;">
                                            <span class="fw-bold">Reseller:</span>
                                            <span class="fw-bold text-dark">Rp {{ number_format($item->harga_retail, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between gap-4" style="color: #2d3748; white-space: nowrap;">
                                            <span class="fw-bold">Bidan:</span>
                                            <span class="fw-bold text-primary">Rp {{ number_format($item->harga_bidan, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            
                            {{-- Tombol Aksi --}}
                            @if(auth()->user()->username === 'pemilik')
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center" style="white-space: nowrap;">
                                    <a href="{{ route('obat.edit', $item->id) }}" class="btn-edit-icon" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('obat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus obat ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-hapus-icon" type="submit" title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->username === 'pemilik' ? 6 : 5 }}" class="text-center py-5 text-dark fw-bold">
                                Data tidak ditemukan.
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