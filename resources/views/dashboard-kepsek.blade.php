<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - SMK Bakti Nusantara 666</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f5f7fa; 
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #1e3a8a, #2d4da8);
            color: white;
            padding: 20px 0;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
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
        
        .sidebar-header h2 {
            font-size: 18px;
            font-weight: 600;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #ffc107;
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .sidebar-menu .active {
            background: rgba(255,255,255,0.15);
            border-left: 4px solid #ffc107;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 250px;
        }
        
        .header { 
            background: #1e3a8a; 
            color: white; 
            padding: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 { 
            font-size: 24px; 
            font-weight: 600;
        }
        
        .logout { 
            background: #dc3545; 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 4px; 
            transition: all 0.3s;
        }
        
        .logout:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .container { 
            max-width: 1200px; 
            margin: 20px auto; 
            padding: 0 20px; 
            flex: 1;
        }
        
        .welcome { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            text-align: center; 
            margin-bottom: 30px; 
            border-left: 4px solid #1e3a8a;
        }
        
        .welcome h2 { 
            color: #1e3a8a; 
            margin-bottom: 10px; 
            font-size: 28px;
        }
        
        .welcome p {
            color: #666;
            font-size: 16px;
        }
        
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px;
        }
        
        .stat-card { 
            background: white; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            text-align: center; 
            transition: all 0.3s;
            border-top: 4px solid #1e3a8a;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-number { 
            font-size: 32px; 
            font-weight: bold; 
            color: #1e3a8a; 
            margin-bottom: 10px;
        }
        
        .btn { 
            background: #1e3a8a; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 4px; 
            display: inline-block; 
            margin-top: 10px; 
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn:hover {
            background: #2d4da8;
            transform: translateY(-2px);
        }

        /* Chart Styles */
        .chart-container {
            margin: 30px 0;
        }
        
        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #1e3a8a;
        }
        
        .chart-card h3 {
            color: #1e3a8a;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .line-chart {
            width: 100%;
            height: 250px;
        }
        
        .chart-grid {
            display: flex;
            height: 100%;
        }
        
        .y-axis {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 40px;
            padding-right: 10px;
            height: 200px;
        }
        
        .y-label {
            font-size: 12px;
            color: #6b7280;
            text-align: right;
        }
        
        .chart-area {
            flex: 1;
            position: relative;
        }
        
        .x-axis {
            display: flex;
            justify-content: space-around;
            margin-top: 10px;
        }
        
        .x-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
            text-align: center;
        }

        /* Table Styles */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 30px;
            border-left: 4px solid #1e3a8a;
        }
        
        .table-container h3 {
            color: #1e3a8a;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .summary-table th,
        .summary-table td {
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        .summary-table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #1e3a8a;
        }
        
        .summary-table td:first-child {
            text-align: left;
            font-weight: 600;
        }
        
        .total-row {
            background: #f0f9ff;
            font-weight: bold;
        }
        
        .status-verified {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-paid {
            color: #007bff;
            font-weight: bold;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: #1e3a8a;
            color: white;
            margin-top: 30px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                padding: 10px 0;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
            }
            
            .sidebar-menu li {
                flex: 1;
                min-width: 120px;
            }
            
            .sidebar-menu a {
                padding: 10px 15px;
                justify-content: center;
                flex-direction: column;
                text-align: center;
                font-size: 14px;
            }
            
            .sidebar-menu i {
                margin-right: 0;
                margin-bottom: 5px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Menu Kepala Sekolah</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('laporan.index') }}"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            <li><a href="{{ route('laporan.keuangan') }}"><i class="fas fa-money-bill-wave"></i> Laporan Keuangan</a></li>
            <li><a href="{{ route('daftar-siswa.index') }}"><i class="fas fa-users"></i> Data Siswa</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Dashboard Kepala Sekolah - SMK Bakti Nusantara 666</h1>
            <a href="{{ route('logout') }}" class="logout">Logout</a>
        </div>

        <div class="container">
            <div class="welcome">
                <h1>Dashboard Kepala Sekolah</h1>
                <p>Monitoring dan laporan penerimaan peserta didik baru</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->count() }}</div>
                    <div>Total Pendaftar</div>
                    <a href="#" class="btn">Laporan</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</div>
                    <div>Siswa Diterima</div>
                    <a href="#" class="btn">Detail</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
                    <div>Sudah Bayar</div>
                    <a href="#" class="btn">Keuangan</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $jurusans->count() }}</div>
                    <div>Program Keahlian</div>
                    <a href="{{ route('program-keahlian.index') }}" class="btn">Evaluasi</a>
                </div>
            </div>

            <!-- Diagram Garis -->
            <div class="chart-container">
                <div class="chart-card">
                    <h3>Grafik Pendaftar per Bulan</h3>
                    <div class="line-chart">
                        <div class="chart-grid">
                            <div class="y-axis">
                                <div class="y-label">20</div>
                                <div class="y-label">15</div>
                                <div class="y-label">10</div>
                                <div class="y-label">5</div>
                                <div class="y-label">0</div>
                            </div>
                            <div class="chart-area">
                                <svg width="100%" height="200" viewBox="0 0 400 200">
                                    <defs>
                                        <pattern id="grid" width="80" height="40" patternUnits="userSpaceOnUse">
                                            <path d="M 80 0 L 0 0 0 40" fill="none" stroke="#e5e7eb" stroke-width="1"/>
                                        </pattern>
                                    </defs>
                                    <rect width="100%" height="100%" fill="url(#grid)" />
                                    
                                    <polyline fill="none" stroke="#3498db" stroke-width="3" 
                                              points="40,180 120,180 200,180 280,180 360,180" />
                                    
                                    <circle cx="40" cy="180" r="4" fill="#3498db" />
                                    <circle cx="120" cy="180" r="4" fill="#3498db" />
                                    <circle cx="200" cy="180" r="4" fill="#3498db" />
                                    <circle cx="280" cy="180" r="4" fill="#3498db" />
                                    <circle cx="360" cy="180" r="4" fill="#3498db" />
                                </svg>
                                <div class="x-axis">
                                    <div class="x-label">Jan</div>
                                    <div class="x-label">Feb</div>
                                    <div class="x-label">Mar</div>
                                    <div class="x-label">Apr</div>
                                    <div class="x-label">Mei</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Ringkas -->
            <div class="table-container">
                <h3>Ringkasan Data per Jurusan dan Periode</h3>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Jurusan</th>
                            @foreach($gelombangs as $gelombang)
                            <th>{{ $gelombang->nama }}</th>
                            @endforeach
                            <th>Total</th>
                            <th>Diterima</th>
                            <th>Sudah Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jurusans as $jurusan)
                        <tr>
                            <td><strong>{{ $jurusan->nama }}</strong></td>
                            @foreach($gelombangs as $gelombang)
                            <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('gelombang_id', $gelombang->id)->count() }}</td>
                            @endforeach
                            <td><strong>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        @endforeach
                        <tr class="total-row">
                            <td><strong>TOTAL</strong></td>
                            @foreach($gelombangs as $gelombang)
                            <td><strong>{{ $pendaftarans->where('gelombang_id', $gelombang->id)->count() }}</strong></td>
                            @endforeach
                            <td><strong>{{ $pendaftarans->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 SMK Bakti Nusantara 666 - Dashboard Kepala Sekolah</p>
        </div>
    </div>
</body>
</html>