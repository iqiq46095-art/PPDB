@extends('layouts.panitia')

@section('title', 'Dashboard Panitia')
@section('header', 'Dashboard Panitia - SMK Bakti Nusantara 666')

@section('content')
<div class="welcome">
    <h2>Dashboard Panitia</h2>
    <p>Kelola dan verifikasi data pendaftar peserta didik baru</p>
</div>

<div class="stats">
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->count() }}</div>
        <div>Total Pendaftar</div>
        <a href="{{ route('daftar-siswa.index') }}" class="btn">Kelola</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('status', 'MENUNGGU')->count() }}</div>
        <div>Menunggu Verifikasi</div>
        <a href="{{ route('daftar-siswa.index') }}" class="btn">Verifikasi</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</div>
        <div>Siswa Diterima</div>
        <a href="{{ route('daftar-siswa.index') }}" class="btn">Detail</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
        <div>Sudah Bayar</div>
        <a href="{{ route('daftar-siswa.index') }}" class="btn">Lihat</a>
    </div>
</div>

<div class="table-container">
    <h3>Ringkasan Data per Jurusan dan Periode</h3>
    <table class="summary-table">
        <thead>
            <tr>
                <th>Jurusan</th>
                @foreach($gelombangs as $gelombang)
                <th>{{ $gelombang->nama ?? 'Gelombang ' . $gelombang->id }}</th>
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

<div class="table-container">
    <h3>Data Pendaftar Terbaru - Verifikasi</h3>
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
                <th>Aksi</th>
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
                <td>{{ $pendaftaran->gelombang->nama ?? 'Gelombang ' . $pendaftaran->gelombang_id }}<br><small>Rp {{ number_format($pendaftaran->gelombang->harga ?? 100000, 0, ',', '.') }}</small></td>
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
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('daftar-siswa.show', ['id' => $pendaftaran->id, 'from' => 'panitia']) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('daftar-siswa.edit', $pendaftaran->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center; padding: 40px; color: #6b7280;">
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

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-sm {
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
}

.btn-warning { 
    background: #f39c12; 
    color: white; 
}

.btn-warning:hover { 
    background: #e67e22; 
}

</style>
@endsection