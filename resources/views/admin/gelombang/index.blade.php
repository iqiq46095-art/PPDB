@extends('layouts.admin')

@section('title', 'Kelola Gelombang')
@section('header', 'Kelola Gelombang Pendaftaran')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="card">
    <h3><i class="fas fa-plus"></i> Tambah Gelombang Baru</h3>
    <form method="POST" action="{{ route('admin.gelombang.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Nama Gelombang</label>
                <input type="text" name="nama" placeholder="Contoh: Gelombang 1" required>
            </div>
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="nonaktif">Non Aktif</option>
                    <option value="aktif">Aktif</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" placeholder="150000" min="0" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Simpan Gelombang
        </button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Gelombang</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gelombangs as $gelombang)
                <tr>
                    <td>{{ $gelombang->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($gelombang->tanggal_mulai)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($gelombang->tanggal_selesai)->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($gelombang->harga ?? 100000, 0, ',', '.') }}</td>
                    <td>
                        <span class="status status-{{ $gelombang->status }}">
                            {{ ucfirst($gelombang->status) }}
                        </span>
                    </td>
                    <td>
                        <button onclick="editGelombang({{ $gelombang->id }}, '{{ $gelombang->nama }}', '{{ $gelombang->tanggal_mulai }}', '{{ $gelombang->tanggal_selesai }}', '{{ $gelombang->status }}', {{ $gelombang->harga ?? 100000 }})" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="{{ route('admin.gelombang.destroy', $gelombang->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus gelombang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #6c757d;">
                        Belum ada gelombang pendaftaran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Edit Gelombang</h3>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Gelombang</label>
                <input type="text" id="editNama" name="nama" required>
            </div>
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" id="editTanggalMulai" name="tanggal_mulai" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" id="editTanggalSelesai" name="tanggal_selesai" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" id="editHarga" name="harga" min="0" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select id="editStatus" name="status" required>
                    <option value="nonaktif">Non Aktif</option>
                    <option value="aktif">Aktif</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update
                </button>
                <button type="button" onclick="closeModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
.card {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
}

.form-group input, .form-group select {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 1rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
}

.btn-primary { background: #3498db; color: white; }
.btn-success { background: #28a745; color: white; }
.btn-warning { background: #ffc107; color: #212529; }
.btn-danger { background: #dc3545; color: white; }
.btn-secondary { background: #6c757d; color: white; }

.btn:hover { transform: translateY(-2px); }

.btn-sm {
    font-size: 0.8rem;
    padding: 0.5rem;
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

.status-aktif { background: #d4edda; color: #155724; }
.status-nonaktif { background: #f8d7da; color: #721c24; }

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

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 2rem;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
}
</style>
@endsection

@section('scripts')
<script>
function editGelombang(id, nama, tanggalMulai, tanggalSelesai, status, harga) {
    document.getElementById('editForm').action = `/admin/gelombang/${id}`;
    document.getElementById('editNama').value = nama;
    document.getElementById('editTanggalMulai').value = tanggalMulai;
    document.getElementById('editTanggalSelesai').value = tanggalSelesai;
    document.getElementById('editHarga').value = harga;
    document.getElementById('editStatus').value = status;
    document.getElementById('editModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>
@endsection