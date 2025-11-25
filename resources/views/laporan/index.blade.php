@extends('layouts.admin')

@section('title', 'Laporan PPDB')
@section('header', 'Laporan PPDB SMK Bakti Nusantara 666')

@section('styles')
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        
        .header {
            background: linear-gradient(135deg, #1e3a8a, #2d4da8);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border-left: 4px solid #1e3a8a;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 4px solid #1e3a8a;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .table th,
        .table td {
            padding: 12px 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #1e3a8a;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary { background: #1e3a8a; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-success { background: #28a745; color: white; }
        
        .btn:hover { transform: translateY(-2px); }
        
        .chart-container {
            height: 400px;
            margin: 2rem 0;
        }
</style>
@endsection

@section('content')
        <!-- Statistik Ringkasan -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->count() }}</div>
                <div>Total Pendaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('status', 'MENUNGGU')->count() }}</div>
                <div>Menunggu Verifikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</div>
                <div>Diterima</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
                <div>Sudah Bayar</div>
            </div>
        </div>

        <!-- Grafik Pendaftar per Jurusan -->
        <div class="card">
            <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Grafik Pendaftar per Jurusan</h3>
            <div class="chart-container">
                <canvas id="jurusanChart"></canvas>
            </div>
        </div>

        <!-- Tabel Detail Pendaftar -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="color: #1e3a8a;">Data Lengkap Pendaftar</h3>
                <button onclick="window.print()" class="btn btn-success">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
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
                        @forelse($pendaftarans as $index => $pendaftaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $pendaftaran->no_pendaftaran }}</strong></td>
                            <td>{{ $pendaftaran->user->name }}</td>
                            <td>{{ $pendaftaran->user->email }}</td>
                            <td>{{ $pendaftaran->nisn }}</td>
                            <td>{{ $pendaftaran->jurusan->nama ?? '-' }}</td>
                            <td>{{ $pendaftaran->gelombang->nama ?? 'Gelombang ' . $pendaftaran->gelombang_id }}</td>
                            <td>
                                @if($pendaftaran->status == 'MENUNGGU')
                                    <span style="color: #f59e0b; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @elseif($pendaftaran->status == 'DITERIMA')
                                    <span style="color: #10b981; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @else
                                    <span style="color: #ef4444; font-weight: bold;">{{ $pendaftaran->status }}</span>
                                @endif
                            </td>
                            <td>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px; color: #6b7280;">
                                Belum ada data pendaftar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
@endsection

@section('scripts')
<script>
        // Grafik Pendaftar per Jurusan
        const ctx = document.getElementById('jurusanChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [@foreach($jurusans as $jurusan)'{{ $jurusan->nama }}'{{ $loop->last ? '' : ',' }}@endforeach],
                datasets: [{
                    data: [
                        @foreach($jurusans as $jurusan){{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}{{ $loop->last ? '' : ',' }}@endforeach
                    ],
                    backgroundColor: [
                        @php
                            $colors = ['#3498db', '#e74c3c', '#f39c12', '#9b59b6', '#e67e22', '#2ecc71', '#f1c40f', '#e67e22', '#95a5a6', '#34495e'];
                        @endphp
                        @foreach($jurusans as $index => $jurusan)'{{ $colors[$index % count($colors)] }}'{{ $loop->last ? '' : ',' }}@endforeach
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
</script>
@endsection