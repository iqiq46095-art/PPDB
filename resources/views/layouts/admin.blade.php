<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - SMK Bakti Nusantara 666</title>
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
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout:hover {
            background: linear-gradient(135deg, #b91c1c, #dc2626);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
            color: white;
        }
        
        .logout:active {
            transform: translateY(0);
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
            <h2>Menu Dashboard</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('daftar-siswa.index') }}" class="{{ request()->routeIs('daftar-siswa.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Data Pendaftar</a></li>
            <li><a href="{{ route('program-keahlian.index') }}" class="{{ request()->routeIs('program-keahlian.*') ? 'active' : '' }}"><i class="fas fa-book"></i> Program Keahlian</a></li>
            <li><a href="{{ route('admin.gelombang.index') }}" class="{{ request()->routeIs('admin.gelombang.*') ? 'active' : '' }}"><i class="fas fa-calendar-alt"></i> Gelombang</a></li>

            <li><a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.index') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Laporan</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>@yield('header', 'Dashboard SMK Bakti Nusantara 666')</h1>
            <a href="{{ route('logout') }}" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>

        <div class="container">
            @yield('content')
        </div>
        
        <div class="footer">
            <p>&copy; 2024 SMK Bakti Nusantara 666 - Sistem PPDB</p>
        </div>
    </div>
    
    @yield('scripts')
</body>
</html>