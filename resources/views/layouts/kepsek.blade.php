<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Kepala Sekolah') - SMK Bakti Nusantara 666</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f5f7fa; 
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #1e3a8a, #2d4da8);
            color: white;
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu .active {
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #ffc107;
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
        }
        
        .header { 
            background: #1e3a8a; 
            color: white; 
            padding: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        
        .logout { 
            background: #dc3545; 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 4px; 
        }
        
        .container { 
            max-width: 1200px; 
            margin: 20px auto; 
            padding: 0 20px; 
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            background: #1e3a8a;
            color: white;
            margin-top: 30px;
        }
        
        @yield('styles')
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Menu Kepala Sekolah</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard.kepsek') }}" class="{{ request()->routeIs('dashboard.kepsek') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.index') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            <li><a href="{{ route('laporan.keuangan') }}" class="{{ request()->routeIs('laporan.keuangan') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> Laporan Keuangan</a></li>
            <li><a href="{{ route('daftar-siswa.index') }}" class="{{ request()->routeIs('daftar-siswa.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Data Siswa</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>@yield('header', 'Dashboard Kepala Sekolah - SMK Bakti Nusantara 666')</h1>
            <a href="{{ route('logout') }}" class="logout">Logout</a>
        </div>

        <div class="container">
            @yield('content')
        </div>
        
        <div class="footer">
            <p>&copy; 2024 SMK Bakti Nusantara 666 - Dashboard Kepala Sekolah</p>
        </div>
    </div>
    
    @yield('scripts')
</body>
</html>