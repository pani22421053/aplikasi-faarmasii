<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik | Apotek TS Farma</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --biru-figma: #00BFEE;
            --biru-gelap: #00769A;
            --putih-bg: #F0F2F5;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--putih-bg);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Modern */
        .sidebar {
            width: 280px;
            background-color: var(--biru-gelap);
            height: 100vh;
            position: fixed;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h4 {
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
        }

        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }

        .nav-link.active {
            background-color: var(--biru-figma);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 191, 238, 0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: calc(100% - 280px);
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--biru-figma), var(--biru-gelap));
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,118,154,0.2);
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: left;
            border: none;
            transition: 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .table-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .logout-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            margin-top: auto;
            font-weight: 600;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background-color: #e04444;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>Apotek TS Farma</h4>
        <nav class="mt-2">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large me-2"></i> Dashboard
            </a>
            
            <a href="{{ route('obat.index') }}" class="nav-link {{ request()->is('obat*') ? 'active' : '' }}">
                <i class="fas fa-pills me-2"></i> Data Obat
            </a>

            <a href="{{ route('distributor.index') }}" class="nav-link {{ request()->is('distributor*') ? 'active' : '' }}">
                <i class="fas fa-truck-moving me-2"></i> Distributor
            </a>

            <a href="{{ route('transaksi.create') }}" class="nav-link {{ request()->is('transaksi*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart me-2"></i> Kasir / Transaksi
            </a>

            <a href="{{ route('rekap.index') }}" class="nav-link {{ request()->is('rekap*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar me-2"></i> Rekapitulasi
            </a>
        </nav>

        <form action="/logout" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <h1 class="fw-bold">Halo, {{ $user->name }}! 👋</h1>
            <p class="mb-0 text-white-50">Selamat bekerja. Kamu login sebagai <strong>{{ strtoupper($user->role) }}</strong>.</p>
        </div>

        {{-- 🟢 PERBAIKAN 1: MEMBUNGKUS KOTAK DENGAN LINK REFRESH PARAMETER CLUSTER --}}
        <div class="row g-4">
            <div class="col-md-3">
                <a href="{{ route('dashboard', ['cluster' => 1]) }}" class="text-decoration-none">
                    <div class="stat-card shadow-sm {{ request('cluster') == '1' ? 'bg-danger text-white' : '' }}" style="border-left: 5px solid #dc3545; cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="{{ request('cluster') == '1' ? 'text-white' : 'text-danger' }}" style="font-size: 2rem;"><i class="fas fa-exclamation-triangle"></i></div>
                            <span class="badge bg-danger text-white small fw-bold">Cluster 1</span>
                        </div>
                        <h6 class="{{ request('cluster') == '1' ? 'text-white-50' : 'text-muted' }} fw-bold text-uppercase small" style="font-size: 0.75rem;">Hampir Kadaluwarsa</h6>
                        <h3 class="fw-bold {{ request('cluster') == '1' ? 'text-white' : 'text-dark' }} mt-2">{{ $totalCluster1 }} <span class="fs-6 opacity-75 font-weight-normal">Obat</span></h3>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('dashboard', ['cluster' => 2]) }}" class="text-decoration-none">
                    <div class="stat-card shadow-sm {{ request('cluster') == '2' ? 'bg-warning text-dark' : '' }}" style="border-left: 5px solid #ffc107; cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="{{ request('cluster') == '2' ? 'text-dark' : 'text-warning' }}" style="font-size: 2rem;"><i class="fas fa-hourglass-half"></i></div>
                            <span class="badge bg-warning text-dark small fw-bold">Cluster 2</span>
                        </div>
                        <h6 class="{{ request('cluster') == '2' ? 'text-dark-50' : 'text-muted' }} fw-bold text-uppercase small" style="font-size: 0.75rem;">Mendekati Kadaluwarsa</h6>
                        <h3 class="fw-bold text-dark mt-2">{{ $totalCluster2 }} <span class="fs-6 opacity-75 font-weight-normal">Obat</span></h3>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('dashboard', ['cluster' => 3]) }}" class="text-decoration-none">
                    <div class="stat-card shadow-sm {{ request('cluster') == '3' ? 'bg-success text-white' : '' }}" style="border-left: 5px solid #198754; cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="{{ request('cluster') == '3' ? 'text-white' : 'text-success' }}" style="font-size: 2rem;"><i class="fas fa-check-circle"></i></div>
                            <span class="badge bg-success text-white small fw-bold">Cluster 3</span>
                        </div>
                        <h6 class="{{ request('cluster') == '3' ? 'text-white-50' : 'text-muted' }} fw-bold text-uppercase small" style="font-size: 0.75rem;">Cluster 3 (Aman)</h6>
                        <h3 class="fw-bold {{ request('cluster') == '3' ? 'text-white' : 'text-dark' }} mt-2">{{ $totalCluster3 }} <span class="fs-6 opacity-75 font-weight-normal">Obat</span></h3>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('dashboard', ['cluster' => 'all']) }}" class="text-decoration-none">
                    <div class="stat-card shadow-sm {{ request('cluster') == 'all' || !request('cluster') ? 'bg-primary text-white' : '' }}" style="border-left: 5px solid var(--biru-figma); cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="text-primary style="font-size: 2rem;"><i class="fas fa-pills text-white"></i></div>
                            <span class="badge bg-info text-white small fw-bold">Semua</span>
                        </div>
                        <h6 class="fw-bold text-uppercase small opacity-75" style="font-size: 0.75rem;">Total Keseluruhan Obat</h6>
                        <h3 class="fw-bold mt-2">{{ $totalObat }} <span class="fs-6 opacity-75 font-weight-normal">Jenis</span></h3>
                    </div>
                </a>
            </div>
        </div>

        {{-- 🟢 PERBAIKAN 2: SATU TABEL UTAMA DINAMIS SESUAI KOTAK YANG DIKLIK --}}
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0" style="color: var(--biru-gelap)">
                    <i class="fas fa-table me-2"></i>
                    @if(request('cluster') == '1')
                        Daftar Hasil Analisis: Cluster 1 (Hampir Kadaluwarsa)
                    @elseif(request('cluster') == '2')
                        Daftar Hasil Analisis: Cluster 2 (Mendekati Kadaluwarsa)
                    @elseif(request('cluster') == '3')
                        Daftar Hasil Analisis: Cluster 3 (Aman)
                    @else
                        Daftar Hasil Analisis: Semua Data Master Obat
                    @endif
                </h5>
                
                <div class="search-box" style="width: 350px;">
                    <form action="{{ route('dashboard') }}" method="GET" class="input-group">
                        @if(request('cluster'))
                            <input type="hidden" name="cluster" value="{{ request('cluster') }}">
                        @endif
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama obat..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr class="small text-uppercase">
                            <th class="ps-3">Nama Obat</th>
                        
                            <th class="text-center">Stok Terkini</th>
                            <th>Tanggal Kadaluarsa</th>
                            <th class="text-center">Hasil K-Means</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataTabelObat as $obat)
                        <tr>
                            <td class="fw-bold text-dark ps-3 py-3">{{ $obat->nama_obat }}</td>
                            
                            <td class="text-center fw-bold">{{ $obat->stok }}</td>
                            <td class="fw-bold text-muted">
                                {{ !empty($obat->tgl_kadaluarsa) ? \Carbon\Carbon::parse($obat->tgl_kadaluarsa)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="text-center">
                                @if(($obat->hitungan_kmeans ?? 3) == 1)
                                    <span class="badge bg-danger px-3 py-1.5 fw-bold">Cluster 1</span>
                                @elseif(($obat->hitungan_kmeans ?? 3) == 2)
                                    <span class="badge bg-warning text-dark px-3 py-1.5 fw-bold">Cluster 2</span>
                                @else
                                    <span class="badge bg-success px-3 py-1.5 fw-bold">Cluster 3</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted small">
                                <i class="fas fa-folder-open d-block mb-2 fa-2x"></i> Tidak ada data obat ditemukan untuk kriteria ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>