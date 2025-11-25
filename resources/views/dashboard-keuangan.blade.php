@extends('layouts.keuangan')

@section('title', 'Dashboard Keuangan')
@section('header', 'Dashboard Keuangan SMK Bakti Nusantara 666')

@section('styles')
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f5f7fa; 
            display: flex;
            min-height: 100vh;
        }
        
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
        
        .footer {
            text-align: center;
            padding: 20px;
            background: #1e3a8a;
            color: white;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                padding: 10px 0;
                position: relative;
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
@endsection

@section('content')
            <div class="welcome">
                <h2>Dashboard Keuangan PPDB</h2>
                <p>Monitoring dan pengelolaan keuangan penerimaan peserta didik baru</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->count() }}</div>
                    <div>Total Pendaftar</div>
                    <a href="{{ route('keuangan.index') }}" class="btn">Kelola</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
                    <div>Sudah Upload Bukti</div>
                    <a href="{{ route('keuangan.index', ['payment_status' => 'paid']) }}" class="btn">Lihat</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendaftarans->where('payment_verified', true)->count() }}</div>
                    <div>Terverifikasi</div>
                    <a href="#" class="btn">Detail</a>
                </div>
                <div class="stat-card">
                    <div class="stat-number">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                    <div>Total Pemasukan</div>
                    <a href="{{ route('laporan.keuangan') }}" class="btn">Laporan</a>
                </div>
            </div>

            <div class="table-container">
                <h3>Ringkasan Pembayaran per Jurusan</h3>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Jurusan</th>
                            <th>Total Pendaftar</th>
                            <th>Sudah Upload</th>
                            <th>Terverifikasi</th>
                            <th>Pemasukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jurusans as $jurusan)
                        <tr>
                            <td><strong>{{ $jurusan->nama }}</strong></td>
                            <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</td>
                            <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('bukti_transfer', '!=', null)->count() }}</span></td>
                            <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('payment_verified', true)->count() }}</span></td>
                            <td>Rp {{ number_format($pemasukanPerJurusan[$jurusan->id] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr class="total-row">
                            <td><strong>TOTAL</strong></td>
                            <td><strong>{{ $pendaftarans->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</strong></td>
                            <td><strong>{{ $pendaftarans->where('payment_verified', true)->count() }}</strong></td>
                            <td><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
@endsection