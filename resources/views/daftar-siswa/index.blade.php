@extends('layouts.admin')

@section('title', 'Daftar Siswa')
@section('header', 'Daftar Siswa PPDB')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div class="filters">
    <form method="GET">
        <div class="filter-row">
            <div class="form-group">
                <label>Cari Siswa</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NISN, atau No. Pendaftaran">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="MENUNGGU" {{ request('status') == 'MENUNGGU' ? 'selected' : '' }}>Menunggu</option>
                    <option value="TERVERIFIKASI" {{ request('status') == 'TERVERIFIKASI' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="DITERIMA" {{ request('status') == 'DITERIMA' ? 'selected' : '' }}>Diterima</option>
                    <option value="DITOLAK" {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan_id">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" {{ request('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                            {{ $jurusan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </div>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No. Pendaftaran</th>
                <th>Nama Lengkap</th>
                <th>NISN</th>
                <th>Jurusan</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $pendaftaran)
                <tr>
                    <td>{{ $pendaftaran->no_pendaftaran }}</td>
                    <td>{{ $pendaftaran->user->name }}</td>
                    <td>{{ $pendaftaran->nisn }}</td>
                    <td>{{ $pendaftaran->jurusan->nama ?? 'Jurusan Tidak Valid' }}</td>
                    <td>
                        @if($pendaftaran->latitude && $pendaftaran->longitude)
                            <a href="https://maps.google.com/maps?q={{ $pendaftaran->latitude }},{{ $pendaftaran->longitude }}" target="_blank" class="btn btn-primary btn-sm">
                                <i class="fas fa-map-marker-alt"></i> Lihat
                            </a>
                        @else
                            <span style="color: #6c757d;">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="status status-{{ strtolower($pendaftaran->status) }}">
                            {{ $pendaftaran->status_lengkap }}
                        </span>
                    </td>
                    <td>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: #6c757d;">
                        <i class="fas fa-inbox fa-3x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                        <br>Tidak ada data siswa
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($pendaftarans->hasPages())
<div class="pagination">
    {{ $pendaftarans->appends(request()->query())->links() }}
</div>
@endif
@endsection

@section('styles')
<style>
.filters {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
}

.form-group input, .form-group select {
    padding: 0.75rem;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 1rem;
}

.btn-primary { background: #3498db; color: white; }
.btn-primary:hover { background: #2980b9; }
.btn-warning { background: #f39c12; color: white; }
.btn-warning:hover { background: #e67e22; }
.btn-danger { background: #e74c3c; color: white; }
.btn-danger:hover { background: #c0392b; }

.btn-sm {
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
}



.table-container {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.status {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-menunggu { background: #fff3cd; color: #856404; }
.status-terverifikasi { background: #d4edda; color: #155724; }
.status-diterima { background: #d1ecf1; color: #0c5460; }
.status-ditolak { background: #f8d7da; color: #721c24; }

.pagination {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>
@endsection