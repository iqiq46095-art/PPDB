@extends('layouts.keuangan')

@section('title', 'Laporan Keuangan')
@section('header', 'Laporan Keuangan PPDB')

@section('content')
<!-- Statistik Keuangan -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $totalPendaftar }}</div>
        <div>Total Pendaftar</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $sudahBayar }}</div>
        <div>Sudah Upload Bukti</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $terverifikasi }}</div>
        <div>Pembayaran Terverifikasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div>Total Pemasukan</div>
    </div>
</div>

<!-- Grafik Pemasukan per Jurusan -->
<div class="card">
    <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Grafik Pemasukan per Jurusan</h3>
    <div class="chart-container">
        <canvas id="pemasukanChart"></canvas>
    </div>
</div>

<!-- Tabel Ringkasan Keuangan per Jurusan -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3>Ringkasan Keuangan per Jurusan</h3>
        <button onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
    </div>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <th>Total Pendaftar</th>
                    <th>Sudah Upload</th>
                    <th>Terverifikasi</th>
                    <th>Belum Bayar</th>
                    <th>Pemasukan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurusans as $jurusan)
                @php
                    $pemasukanJurusan = 0;
                    foreach($pendaftarans->where('jurusan_id', $jurusan->id)->where('payment_verified', true) as $p) {
                        $gel = $gelombangs->find($p->gelombang_id);
                        $pemasukanJurusan += $gel ? $gel->harga : 100000;
                    }
                @endphp
                <tr>
                    <td><strong>{{ $jurusan->nama }}</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pemasukanJurusan, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ $totalPendaftar }}</strong></td>
                    <td><strong>{{ $sudahBayar }}</strong></td>
                    <td><strong>{{ $terverifikasi }}</strong></td>
                    <td><strong>{{ $totalPendaftar - $sudahBayar }}</strong></td>
                    <td><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Detail Pembayaran -->
<div class="card">
    <h3>Detail Pembayaran Siswa</h3>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Siswa</th>
                    <th>Jurusan</th>
                    <th>Metode Bayar</th>
                    <th>Status Bayar</th>
                    <th>Verifikasi</th>
                    <th>Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans->where('bukti_transfer', '!=', null) as $index => $pendaftaran)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $pendaftaran->no_pendaftaran }}</strong></td>
                    <td>{{ $pendaftaran->user->name }}</td>
                    <td>{{ $pendaftaran->jurusan->nama ?? '-' }}</td>
                    <td>{{ $pendaftaran->payment_method ?? '-' }}</td>
                    <td>
                        <span class="status status-paid">Sudah Upload</span>
                    </td>
                    <td>
                        @if($pendaftaran->payment_verified)
                            <span class="status status-verified">Terverifikasi</span>
                        @else
                            <span class="status status-pending">Belum Verifikasi</span>
                        @endif
                    </td>
                    <td>{{ $pendaftaran->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #6b7280;">
                        Belum ada pembayaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('styles')
<style>
.stats-grid {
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

.card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    border-left: 4px solid #1e3a8a;
}

.card h3 {
    color: #1e3a8a;
    margin-bottom: 20px;
    text-align: center;
}

.chart-container {
    height: 450px;
    margin: 2rem 0;
    background: rgba(255,255,255,0.8);
    border-radius: 15px;
    padding: 20px;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.1);
}

.table-container {
    overflow-x: auto;
    background: rgba(255,255,255,0.9);
    border-radius: 15px;
    padding: 20px;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);
}

.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    border-radius: 10px;
    overflow: hidden;
}

.table th,
.table td {
    padding: 15px 12px;
    text-align: center;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.table th {
    background: linear-gradient(135deg, #1e3a8a, #2d4da8);
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 12px;
}

.table td:first-child {
    text-align: left;
    font-weight: 700;
    color: #1e3a8a;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background: rgba(30, 58, 138, 0.05);
    transform: scale(1.01);
}

.total-row {
    background: #f0f9ff !important;
    font-weight: bold;
}

.total-row td {
    color: white !important;
    font-weight: 700 !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    min-width: 80px;
    text-align: center;
}

.status-paid { 
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    box-shadow: 0 2px 5px rgba(40, 167, 69, 0.3);
}

.status-verified { 
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    box-shadow: 0 2px 5px rgba(0, 123, 255, 0.3);
}

.status-pending { 
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: white;
    box-shadow: 0 2px 5px rgba(255, 193, 7, 0.3);
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-success { 
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.btn:hover { 
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}
</style>
@endsection

@section('scripts')
<script>
// Grafik Pemasukan per Jurusan
const ctx = document.getElementById('pemasukanChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [@foreach($jurusans as $index => $jurusan)'{{ $jurusan->nama }}'{{ $loop->last ? '' : ',' }}@endforeach],
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: [
                @php
                    $pemasukanChart = [];
                    foreach($jurusans as $jurusan) {
                        $pemasukan = 0;
                        foreach($pendaftarans->where('jurusan_id', $jurusan->id)->where('payment_verified', true) as $p) {
                            $gel = $gelombangs->find($p->gelombang_id);
                            $pemasukan += $gel ? $gel->harga : 100000;
                        }
                        $pemasukanChart[] = $pemasukan;
                    }
                @endphp
                {{ implode(',', $pemasukanChart) }}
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
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endsection