@extends('layouts.kepsek')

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
        <h3 style="color: #1e3a8a;">Ringkasan Keuangan per Jurusan</h3>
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
                <tr>
                    <td><strong>PPLG</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', 1)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 1)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 1)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 1)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pendaftarans->where('jurusan_id', 1)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Animasi</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', 2)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 2)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 2)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 2)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pendaftarans->where('jurusan_id', 2)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Akuntansi</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', 3)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 3)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 3)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 3)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pendaftarans->where('jurusan_id', 3)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Pemasaran</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', 4)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 4)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 4)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 4)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pendaftarans->where('jurusan_id', 4)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>DKV</strong></td>
                    <td>{{ $pendaftarans->where('jurusan_id', 5)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 5)->where('bukti_transfer', '!=', null)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 5)->where('payment_verified', true)->count() }}</td>
                    <td>{{ $pendaftarans->where('jurusan_id', 5)->where('bukti_transfer', null)->count() }}</td>
                    <td>Rp {{ number_format($pendaftarans->where('jurusan_id', 5)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }), 0, ',', '.') }}</td>
                </tr>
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

<!-- Grafik Status Pembayaran -->
<div class="card">
    <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Status Pembayaran</h3>
    <div class="chart-container">
        <canvas id="statusChart"></canvas>
    </div>
</div>

<!-- Tabel Detail Pembayaran -->
<div class="card">
    <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Detail Pembayaran Siswa</h3>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Siswa</th>
                    <th>Jurusan</th>
                    <th>Gelombang</th>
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
                    <td>
                        @if($pendaftaran->jurusan_id == 1) PPLG
                        @elseif($pendaftaran->jurusan_id == 2) Animasi
                        @elseif($pendaftaran->jurusan_id == 3) Akuntansi
                        @elseif($pendaftaran->jurusan_id == 4) Pemasaran
                        @elseif($pendaftaran->jurusan_id == 5) DKV
                        @endif
                    </td>
                    <td>Gelombang {{ $pendaftaran->gelombang_id }}<br><small>Rp {{ number_format($pendaftaran->gelombang->harga ?? 100000, 0, ',', '.') }}</small></td>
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
                    <td colspan="9" style="text-align: center; padding: 40px; color: #6b7280;">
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

.chart-container {
    height: 350px;
    margin: 20px 0;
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

.total-row {
    background: #f0f9ff;
    font-weight: bold;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s;
    font-size: 14px;
}

.btn-success { background: #28a745; color: white; }
.btn-success:hover { 
    background: #218838;
    transform: translateY(-2px); 
}

.status {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-paid { background: #d4edda; color: #155724; }
.status-verified { background: #d1ecf1; color: #0c5460; }
.status-pending { background: #fff3cd; color: #856404; }
</style>
@endsection

@section('scripts')
<script>
// Grafik Pemasukan per Jurusan
const ctx1 = document.getElementById('pemasukanChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ['PPLG', 'Animasi', 'Akuntansi', 'Pemasaran', 'DKV'],
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: [
                {{ $pendaftarans->where('jurusan_id', 1)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }) }},
                {{ $pendaftarans->where('jurusan_id', 2)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }) }},
                {{ $pendaftarans->where('jurusan_id', 3)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }) }},
                {{ $pendaftarans->where('jurusan_id', 4)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }) }},
                {{ $pendaftarans->where('jurusan_id', 5)->where('payment_verified', true)->sum(function($p) use ($gelombangs) { $g = $gelombangs->find($p->gelombang_id); return $g ? $g->harga : 100000; }) }}
            ],
            backgroundColor: [
                '#3498db',
                '#e74c3c',
                '#f39c12',
                '#9b59b6',
                '#e67e22'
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

// Grafik Status Pembayaran
const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Terverifikasi', 'Sudah Upload', 'Belum Bayar'],
        datasets: [{
            data: [
                {{ $terverifikasi }},
                {{ $sudahBayar - $terverifikasi }},
                {{ $totalPendaftar - $sudahBayar }}
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107',
                '#dc3545'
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