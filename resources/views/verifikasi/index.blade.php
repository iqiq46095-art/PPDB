@extends('layouts.panitia')

@section('title', 'Verifikasi Siswa')
@section('header', 'Verifikasi Data Siswa Pendaftar')

@section('content')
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
                    <option value="DITERIMA" {{ request('status') == 'DITERIMA' ? 'selected' : '' }}>Diterima</option>
                    <option value="DITOLAK" {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan_id">
                    <option value="">Semua Jurusan</option>
                    <option value="1" {{ request('jurusan_id') == '1' ? 'selected' : '' }}>PPLG</option>
                    <option value="2" {{ request('jurusan_id') == '2' ? 'selected' : '' }}>Animasi</option>
                    <option value="3" {{ request('jurusan_id') == '3' ? 'selected' : '' }}>Akuntansi</option>
                    <option value="4" {{ request('jurusan_id') == '4' ? 'selected' : '' }}>Pemasaran</option>
                    <option value="5" {{ request('jurusan_id') == '5' ? 'selected' : '' }}>DKV</option>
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
                <th>Status</th>
                <th>Tanggal Daftar</th>
                <th>Verifikasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $pendaftaran)
                <tr class="{{ $pendaftaran->status == 'MENUNGGU' ? 'highlight' : '' }}">
                    <td>{{ $pendaftaran->no_pendaftaran }}</td>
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
                    <td>
                        <span class="status status-{{ strtolower($pendaftaran->status) }}">
                            {{ $pendaftaran->status }}
                        </span>
                    </td>
                    <td>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('daftar-siswa.update-status', $pendaftaran->id) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="status-select">
                                <option value="MENUNGGU" {{ $pendaftaran->status == 'MENUNGGU' ? 'selected' : '' }}>Menunggu</option>
                                <option value="DITERIMA" {{ $pendaftaran->status == 'DITERIMA' ? 'selected' : '' }}>Terima</option>
                                <option value="DITOLAK" {{ $pendaftaran->status == 'DITOLAK' ? 'selected' : '' }}>Tolak</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('daftar-siswa.show', $pendaftaran->id) }}" class="btn-action btn-detail" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('daftar-siswa.edit', $pendaftaran->id) }}" class="btn-action btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('daftar-siswa.destroy', $pendaftaran->id) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 2rem; color: #6c757d;">
                        <i class="fas fa-inbox fa-3x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
                        <br>Tidak ada data siswa
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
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
    color: #1e3a8a;
}

.form-group input, .form-group select {
    padding: 0.75rem;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 1rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-primary { background: #1e3a8a; color: white; }
.btn-primary:hover { background: #2d4da8; }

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
    color: #1e3a8a;
}

.status {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-menunggu { background: #fff3cd; color: #856404; }
.status-diterima { background: #d4edda; color: #155724; }
.status-ditolak { background: #f8d7da; color: #721c24; }

.status-select {
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.875rem;
}

.highlight {
    background-color: #fff3cd;
}

.highlight:hover {
    background-color: #ffeaa7;
}

/* Styles untuk tombol aksi */
.action-buttons {
    display: flex;
    gap: 5px;
    justify-content: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 14px;
}

.btn-detail {
    background: #3b82f6;
    color: white;
}

.btn-detail:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

.btn-edit {
    background: #f59e0b;
    color: white;
}

.btn-edit:hover {
    background: #d97706;
    transform: translateY(-2px);
    color: white;
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-delete:hover {
    background: #dc2626;
    transform: translateY(-2px);
}
</style>
@endsection