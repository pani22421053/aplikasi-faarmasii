<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Farmasi - Apotek Tanjung Sari Farma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        .wrapper { display: flex; width: 100%; height: 100vh; }
        
        /* 🎨 SIDEBAR: Warna disamakan dengan Dashboard Asli (Biru Toska Gelap) */
        .sidebar { 
            width: 260px; 
            background-color: #0b7696; 
            color: white; 
            padding: 25px 20px; 
            flex-shrink: 0; 
            display: flex; 
            flex-direction: column; 
            height: 100vh;
        }
        
        /* Identitas Apotek di Sidebar (Minimalis tanpa kotak putih kaku) */
        .sidebar-brand { 
            font-size: 1.35rem; 
            font-weight: 700; 
            margin-bottom: 3px; 
            padding-left: 5px;
            letter-spacing: 0.5px;
        }
        .sidebar-role {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 35px;
            padding-left: 5px;
            font-weight: bold;
        }
        
        /* 🔓 MENU SIDEBAR: Gaya Transparan & Minimalis Khas Dashboard */
        .sidebar-menu { width: 100%; flex-grow: 1; }
        .sidebar-menu a { 
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.85); 
            text-decoration: none; 
            padding: 12px 15px; 
            margin-bottom: 8px; 
            border-radius: 10px; 
            font-weight: 500; 
            transition: all 0.2s ease;
        }
        .sidebar-menu a i { width: 28px; font-size: 1.1rem; }
        
        /* Efek Hover saat didekati mouse */
        .sidebar-menu a:hover { 
            color: white; 
            background-color: rgba(255, 255, 255, 0.1); 
        }
        
        /* 🌟 MENU AKTIF: Kotak Biru Menyala Bulat Melengkung */
        .sidebar-menu a.active { 
            background-color: #00b4d8; 
            color: white; 
            font-weight: 600;
        }

        /* TOMBOL LOGOUT */
        .logout-btn { 
            background-color: #ff4d4d !important; 
            color: white !important; 
            border: none; 
            padding: 12px; 
            border-radius: 10px; 
            font-weight: bold;
        }
        .logout-btn:hover { background-color: #cc0000 !important; }

        /* 🎨 AREA KONTEN UTAMA: Pakai Abu-abu Sejuk (#f8fafc) Biar Gak Biru Ngejreng */
        .main-content { 
            flex-grow: 1; 
            background-color: #f8fafc; 
            padding: 40px; 
            overflow-y: auto; 
            height: 100vh; 
        }
    </style>
</head>
<body>

    <div class="wrapper">

        <div class="sidebar">
            <div class="sidebar-brand">Apotek TS Farma</div>
            <div class="sidebar-role">
                {{ auth()->user()->username === 'pemilik' ? 'Pemilik Area' : 'Staff Kasir Area' }}
            </div>
            
            <div class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
                <a href="{{ route('obat.index') }}" class="{{ request()->is('obat*') ? 'active' : '' }}">
                    <i class="fa-solid fa-capsules"></i> Data Obat
                </a>
                <a href="{{ route('transaksi.create') }}" class="{{ request()->is('transaksi/create') ? 'active' : '' }}">
                    <i class="fa-solid fa-barcode"></i> Kasir (Scan Barcode)
                </a>

                @if(auth()->user()->username === 'pemilik')
                    <a href="#" class="{{ request()->is('distributor*') ? 'active' : '' }}">
                        <i class="fa-solid fa-truck"></i> Distributor
                    </a>
                    <a href="{{ route('transaksi.index') }}" class="{{ request()->is('transaksi') ? 'active' : '' }}">
                        <i class="fa-solid fa-receipt"></i> Transaksi
                    </a>
                    <a href="#" class="{{ request()->is('rekapitulasi*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Rekapitulasi Penjualan
                    </a>
                @endif
            </div>

            <form action="/logout" method="POST" class="w-100 mt-auto">
                @csrf
                <button type="submit" class="btn logout-btn w-100 fw-bold">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                </button>
            </form>
        </div>

        <div class="main-content">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>