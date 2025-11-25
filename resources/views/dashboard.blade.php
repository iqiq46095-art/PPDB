@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard SMK Bakti Nusantara 666')

@section('content')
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
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
        <div>Sudah Bayar</div>
        <a href="#" class="btn">Lihat</a>
    </div>
</div>

<div class="welcome" style="margin-top: 30px;">
    <h2>Ringkasan Harian - Data Pendaftaran</h2>
    <p>Monitoring pendaftar, verifikasi, dan pembayaran per jurusan dan gelombang</p>
</div>

<div class="chart-container">
    <div class="chart-card">
        <h3>Diagram Garis Pendaftar per Bulan</h3>
        <canvas id="pendaftarChart" width="400" height="200"></canvas>
    </div>
</div>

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
            @foreach($jurusans as $jurusan)
            <tr>
                <td><strong>{{ $jurusan->nama }}</strong></td>
                <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('gelombang_id', 1)->count() }}</td>
                <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('gelombang_id', 2)->count() }}</td>
                <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('gelombang_id', 3)->count() }}</td>
                <td><strong>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</strong></td>
                <td><span class="status-verified">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('status', 'DITERIMA')->count() }}</span></td>
                <td><span class="status-paid">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('bukti_transfer', '!=', null)->count() }}</span></td>
            </tr>
            @endforeach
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
                <th>Lokasi</th>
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
                <td>{{ $pendaftaran->jurusan->nama ?? 'Tidak Diketahui' }}</td>
                <td>
                    @if($pendaftaran->latitude && $pendaftaran->longitude)
                        <a href="https://maps.google.com/maps?q={{ $pendaftaran->latitude }},{{ $pendaftaran->longitude }}" target="_blank" class="btn btn-primary" style="padding: 4px 8px; font-size: 12px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </a>
                    @else
                        <span style="color: #6c757d;">-</span>
                    @endif
                </td>
                <td>Gelombang {{ $pendaftaran->gelombang_id }}<br><small>Rp {{ number_format($pendaftaran->gelombang->harga ?? 100000, 0, ',', '.') }}</small></td>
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
                <td colspan="9" style="text-align: center; padding: 40px; color: #6b7280;">
                    Belum ada pendaftar
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('styles')
<style>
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



/* Styles untuk tombol logout yang diperbaiki */
.logout-btn {
    background: linear-gradient(135deg, #dc2626, #ef4444);
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
    position: relative;
    overflow: hidden;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #b91c1c, #dc2626);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
}

.logout-btn:active {
    transform: translateY(0);
}

.logout-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.logout-btn:hover::before {
    left: 100%;
}

.logout-icon {
    width: 18px;
    height: 18px;
    transition: transform 0.3s ease;
}

.logout-btn:hover .logout-icon {
    transform: translateX(2px);
}

/* Container untuk tombol logout */
.logout-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
    padding: 0 10px;
}

/* Responsif untuk mobile */
@media (max-width: 768px) {
    .logout-container {
        justify-content: center;
    }
    
    .logout-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection

@section('scripts')
<script>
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

const ctx = document.getElementById('pendaftarChart').getContext('2d');
new Chart(ctx, config);


</script>
@endsection