@extends('layouts.panitia')

@section('title', 'Data Siswa')
@section('header', 'Data Siswa Pendaftar')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->total() }}</div>
        <div>Total Pendaftar</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('status', 'MENUNGGU')->count() }}</div>
        <div>Menunggu</div>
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

<div class="card">
    @if(request()->get('status') == 'MENUNGGU')
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Menampilkan data siswa yang menunggu verifikasi
    </div>
    @endif
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>NISN</th>
                    <th>Jurusan</th>
                    <th>Gelombang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $index => $pendaftaran)
                <tr class="{{ $pendaftaran->status == 'MENUNGGU' ? 'highlight' : '' }}">
                    <td>{{ $pendaftarans->firstItem() + $index }}</td>
                    <td><strong>{{ $pendaftaran->no_pendaftaran }}</strong></td>
                    <td>{{ $pendaftaran->user->name }}</td>
                    <td>{{ $pendaftaran->nisn }}</td>
                    <td>
                        @if($pendaftaran->jurusan_id == 1) PPLG
                        @elseif($pendaftaran->jurusan_id == 2) Animasi
                        @elseif($pendaftaran->jurusan_id == 3) Akuntansi
                        @elseif($pendaftaran->jurusan_id == 4) Pemasaran
                        @elseif($pendaftaran->jurusan_id == 5) DKV
                        @endif
                    </td>
                    <td>Gelombang {{ $pendaftaran->gelombang_id }}<br><small>Rp {{ number_format($pendaftaran->gelombang->harga ?? 100000, 0, ',', '.') }}</small></td>
                    <td>
                        @if($pendaftaran->status == 'MENUNGGU')
                            <span class="status status-pending">{{ $pendaftaran->status }}</span>
                        @elseif($pendaftaran->status == 'DITERIMA')
                            <span class="status status-verified">{{ $pendaftaran->status }}</span>
                        @else
                            <span class="status status-rejected">{{ $pendaftaran->status }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">
                        Belum ada data pendaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        {{ $pendaftarans->links() }}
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

.status {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-verified { background: #d4edda; color: #155724; }
.status-rejected { background: #f8d7da; color: #721c24; }

.status-select {
    padding: 0.25rem 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.875rem;
}

.pagination-container {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.table tbody tr.highlight {
    background-color: #fff3cd;
}

.table tbody tr.highlight:hover {
    background-color: #ffeaa7;
}
</style>
@endsection