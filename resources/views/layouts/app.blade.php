<!DOCTYPE html>
<html>
<head>
    <title>Apotek Tanjung Sari Farma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; display: flex; height: 100vh; }
        
        /* 1. Sidebar (Warna Biru Tua) */
        .sidebar { width: 250px; background-color: #007bff; color: white; padding: 20px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; }
        .sidebar-logo { background-color: white; padding: 10px; border-radius: 5px; margin-bottom: 30px; text-align: center; color: #333; width: 100%; }
        .sidebar-menu { width: 100%; }
        .sidebar-menu a { display: block; background-color: white; color: #333; text-decoration: none; padding: 10px 15px; margin-bottom: 10px; border-radius: 5px; text-align: left; font-weight: bold; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: #eee; border-left: 5px solid #0056b3; }
        .logout-btn { margin-top: auto; background-color: #ff4d4d !important; color: white !important; }

        /* 2. Main Content (Warna Biru Cerah) */
        .main-content { flex-grow: 1; background-color: #33ccff; padding: 40px; overflow-y: auto; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-logo">
            <h6 class="mb-0">APOTEK</h6>
            <small>Tanjung Sari Farma</small>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('obat.index') }}" class="{{ request()->is('obat*') ? 'active' : '' }}">Data Obat</a>
            <a href="{{ route('distributor.index') }}" class="{{ request()->is('distributor*') ? 'active' : '' }}">Distributor</a>
            <a href="{{ route('transaksi.index') }}" class="{{ request()->is('transaksi*') ? 'active' : '' }}">Transaksi</a>
            
            <a href="{{ route('rekap.index') }}" class="{{ request()->is('rekap-penjualan*') ? 'active' : '' }}">Rekapitulasi Penjualan</a>
            
            <a href="#" class="logout-btn">Logout</a>
        </div>
    </div>
    <div class="main-content">
        @yield('content')
    </div>
    </body>
</html>