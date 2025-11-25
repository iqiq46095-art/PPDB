<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SMK Bakti Nusantara 666</title>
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
            position: relative;
            overflow: hidden;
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
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }
        
        .header:hover::before {
            transform: translateX(100%);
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
            position: relative;
            overflow: hidden;
        }
        
        .welcome::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(30, 58, 138, 0.05) 0%, transparent 50%, rgba(30, 58, 138, 0.05) 100%);
            z-index: 0;
        }
        
        .welcome h2 { 
            color: #1e3a8a; 
            margin-bottom: 10px; 
            font-size: 28px;
            position: relative;
            z-index: 1;
        }
        
        .welcome p {
            color: #666;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }
        
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
        }
        
        .stat-card { 
            background: white; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            text-align: center; 
            transition: all 0.3s;
            border-top: 4px solid #1e3a8a;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .stat-card:hover::before {
            left: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-number { 
            font-size: 32px; 
            font-weight: bold; 
            color: #1e3a8a; 
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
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
            position: relative;
            z-index: 1;
        }
        
        .btn:hover {
            background: #2d4da8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30, 58, 138, 0.3);
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: #1e3a8a;
            color: white;
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }
        
        .footer:hover::before {
            transform: translateX(100%);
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
            position: relative;
            overflow: hidden;
        }
        
        .chart-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(30, 58, 138, 0.05) 0%, transparent 50%, rgba(30, 58, 138, 0.05) 100%);
            z-index: 0;
        }
        
        .chart-card h3 {
            color: #1e3a8a;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            z-index: 1;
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
            position: relative;
            overflow: hidden;
        }
        
        .table-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(30, 58, 138, 0.05) 0%, transparent 50%, rgba(30, 58, 138, 0.05) 100%);
            z-index: 0;
        }
        
        .table-container h3 {
            color: #1e3a8a;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }
        
        .summary-table th,
        .summary-table td {
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #ddd;
            transition: all 0.2s;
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
        
        .summary-table tr:hover td {
            background-color: rgba(30, 58, 138, 0.05);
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

        /* Animasi tambahan untuk efek loading */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .welcome, .stat-card, .chart-card, .table-container {
            animation: fadeIn 0.6s ease-out;
        }
        
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .stat-card:nth-child(4) { animation-delay: 0.3s; }
        
        /* Efek hover untuk tabel */
        .summary-table tr {
            transition: all 0.2s;
        }
        
        .summary-table tr:hover {
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Menu Dashboard</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('daftar-siswa.index') }}"><i class="fas fa-users"></i> Data Pendaftar</a></li>
            <li><a href="{{ route('program-keahlian.index') }}"><i class="fas fa-book"></i> Program Keahlian</a></li>
            <li><a href="{{ route('admin.gelombang.index') }}"><i class="fas fa-calendar-alt"></i> Gelombang</a></li>
            <li><a href="{{ route('keuangan.index') }}"><i class="fas fa-money-bill-wave"></i> Keuangan</a></li>
            <li><a href="{{ route('laporan.index') }}"><i class="fas fa-chart-bar"></i> Laporan</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Dashboard SMK Bakti Nusantara 666</h1>
            <a href="{{ route('logout') }}" class="logout">Logout</a>
        </div>

        <div class="container">
            <div class="welcome">
                <h2>Selamat Datang di Dashboard PPDB</h2>
                <p>Sistem Penerimaan Peserta Didik Baru SMK Bakti Nusantara 666</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">5</div>
                    <div>Program Keahlian</div>
                    <a href="#" class="btn">Lihat Detail</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->count() }}</div>
                    <div>Total Pendaftar</div>
                    <a href="#" class="btn">Kelola Data</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('status', 'MENUNGGU')->count() }}</div>
                    <div>Menunggu Verifikasi</div>
                    <a href="#" class="btn">Verifikasi</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
                    <div>Sudah Bayar</div>
                    <a href="#" class="btn">Lihat</a>
                </div>
            </div>

            <!-- Ringkasan Harian Admin -->
            <div class="welcome" style="margin-top: 30px;">
                <h2>Ringkasan Harian - Data Pendaftaran</h2>
                <p>Monitoring pendaftar, verifikasi, dan pembayaran per jurusan dan gelombang</p>
            </div>

            <!-- Diagram Garis -->
            <div class="chart-container">
                <div class="chart-card">
                    <h3>Diagram Garis Pendaftar per Bulan</h3>
                    <canvas id="pendaftarChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Tabel Ringkas -->
            <div class="table-container">
                <h3>Tabel Ringkas - Status Pendaftaran</h3>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Jurusan</th>
                            <th>Gelombang 1</th>
                            <th>Gelombang 2</th>
                            <th>Gelombang 3</th>
                            <th>Total</th>
                            <th>Terverifikasi</th>
                            <th>Terbayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>PPLG</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', 1)->where('gelombang_id', 1)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 1)->where('gelombang_id', 2)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 1)->where('gelombang_id', 3)->count() }}</td>
                            <td><strong>{{ $pendaftarans->where('jurusan_id', 1)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', 1)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', 1)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Animasi</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', 2)->where('gelombang_id', 1)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 2)->where('gelombang_id', 2)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 2)->where('gelombang_id', 3)->count() }}</td>
                            <td><strong>{{ $pendaftarans->where('jurusan_id', 2)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', 2)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', 2)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Akuntansi</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', 3)->where('gelombang_id', 1)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 3)->where('gelombang_id', 2)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 3)->where('gelombang_id', 3)->count() }}</td>
                            <td><strong>{{ $pendaftarans->where('jurusan_id', 3)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', 3)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', 3)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Pemasaran</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', 4)->where('gelombang_id', 1)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 4)->where('gelombang_id', 2)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 4)->where('gelombang_id', 3)->count() }}</td>
                            <td><strong>{{ $pendaftarans->where('jurusan_id', 4)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', 4)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', 4)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>DKV</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', 5)->where('gelombang_id', 1)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 5)->where('gelombang_id', 2)->count() }}</td>
                            <td>{{ $pendaftarans->where('jurusan_id', 5)->where('gelombang_id', 3)->count() }}</td>
                            <td><strong>{{ $pendaftarans->where('jurusan_id', 5)->count() }}</strong></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', 5)->where('status', 'DITERIMA')->count() }}</span></td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', 5)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                        </tr>
                        <tr class="total-row">
                            <td><strong>TOTAL</strong></td>
                            <td><strong>{{ $pendaftarans->where('gelombang_id', 1)->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('gelombang_id', 2)->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('gelombang_id', 3)->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tabel Detail Pendaftar -->
            <div class="table-container">
                <h3>Data Pendaftar Terbaru</h3>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>No. Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>NISN</th>
                            <th>Jurusan</th>
                            <th>Gelombang</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftarans->take(10) as $pendaftaran)
                        <tr>
                            <td><strong>{{ $pendaftaran->no_pendaftaran }}</strong></td>
                            <td>{{ $pendaftaran->user->name }}</td>
                            <td>{{ $pendaftaran->user->email }}</td>
                            <td>{{ $pendaftaran->nisn }}</td>
                            <td>
                                @if($pendaftaran->jurusan_id == 1) PPLG
                                @elseif($pendaftaran->jurusan_id == 2) Animasi
                                @elseif($pendaftaran->jurusan_id == 3) Akuntansi
                                @elseif($pendaftaran->jurusan_id == 4) Pemasaran
                                @elseif($pendaftaran->jurusan_id == 5) DKV
                                @endif
                            </td>
                            <td>Gelombang {{ $pendaftaran->gelombang_id }}</td>
                            <td>
                                @if($pendaftaran->status == 'MENUNGGU')
                                    <span style="color: #f59e0b; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @elseif($pendaftaran->status == 'DITERIMA')
                                    <span style="color: #10b981; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @else
                                    <span style="color: #ef4444; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @endif
                            </td>
                            <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #6b7280;">
                                Belum ada pendaftar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 SMK Bakti Nusantara 666 - Sistem PPDB</p>
        </div>
    </div>
    <script>
        // Data pendaftaran per bulan
        const monthlyData = {
            @php
                $monthlyStats = [];
                for($i = 1; $i <= 12; $i++) {
                    $count = $pendaftarans->filter(function($item) use ($i) {
                        return $item->created_at->month == $i;
                    })->count();
                    $monthlyStats[] = $count;
                }
            @endphp
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: [{{ implode(',', $monthlyStats) }}],
                borderColor: '#1e3a8a',
                backgroundColor: 'rgba(30, 58, 138, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        };

        // Konfigurasi chart
        const config = {
            type: 'line',
            data: monthlyData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        };

        // Render chart
        const ctx = document.getElementById('pendaftarChart').getContext('2d');
        new Chart(ctx, config);
    </script>
</body>
</html>