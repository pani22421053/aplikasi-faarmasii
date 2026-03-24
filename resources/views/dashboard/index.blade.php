<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Apotek TS Farma</title>
    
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
            text-align: center;
            border: none;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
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
            <h1 class="fw-bold">Halo, {{ Auth::user()->name }}! 👋</h1>
            <p class="mb-0 text-white-50">Selamat bekerja. Kamu login sebagai <strong>{{ strtoupper(Auth::user()->role) }}</strong>.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="mb-2 text-primary" style="font-size: 2.5rem;"><i class="fas fa-boxes"></i></div>
                    <h6 class="text-muted fw-bold text-uppercase small">Total Stok (Unit)</h6>
                    <h3 class="fw-bold text-dark">{{ number_format($totalStok, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="mb-2 text-warning" style="font-size: 2.5rem;"><i class="fas fa-exclamation-triangle"></i></div>
                    <h6 class="text-muted fw-bold text-uppercase small">Stok Menipis (< 10)</h6>
                    <h3 class="fw-bold text-dark">{{ $stokMenipis }} <small class="text-muted fs-6">Batch</small></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="mb-2 text-success" style="font-size: 2.5rem;"><i class="fas fa-money-bill-wave"></i></div>
                    <h6 class="text-muted fw-bold text-uppercase small">Omzet Hari Ini</h6>
                    <h3 class="fw-bold text-success">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0" style="color: var(--biru-gelap)">
                    <i class="fas fa-hourglass-half me-2"></i>Monitoring Stok FEFO
                </h5>
                
                <div class="search-box" style="width: 350px;">
                    <form action="{{ route('dashboard') }}" method="GET" class="input-group">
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
                            <td><span class="badge bg-light text-dark">{{ $batch->no_batch }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($batch->tgl_kadaluarsa)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <span class="fw-bold {{ $batch->sisa_stok < 10 ? 'text-danger' : 'text-dark' }}">
                                    {{ $batch->sisa_stok }}
                                </span>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>