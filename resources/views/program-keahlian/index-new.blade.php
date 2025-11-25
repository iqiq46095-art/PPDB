@extends('layouts.admin')

@section('title', 'Program Keahlian')
@section('header', 'Program Keahlian SMK Bakti Nusantara 666')

@section('content')
@if(session('success'))
<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="welcome">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div>
            <h2>Data Program Keahlian</h2>
            <p>Kelola program keahlian yang tersedia di SMK Bakti Nusantara 666</p>
        </div>
        <button onclick="openAddJurusanModal()" class="btn btn-primary" style="width: auto;">
            <i class="fas fa-plus"></i> Tambah Jurusan
        </button>
    </div>
</div>

<div class="table-container">
    <h3>Data Program Keahlian</h3>
    <table class="summary-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Deskripsi</th>
                <th>Kuota</th>
                <th>Pendaftar</th>
                <th>Diterima</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurusans as $jurusan)
            <tr>
                <td><strong>{{ str_pad($jurusan->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $jurusan->nama }}</td>
                <td>{{ $jurusan->deskripsi ?? '-' }}</td>
                <td>{{ $jurusan->kuota ?? 36 }} siswa</td>
                <td><span style="color: #1e3a8a; font-weight: bold;">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</span></td>
                <td><span style="color: #28a745; font-weight: bold;">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('status', 'DITERIMA')->count() }}</span></td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                        <a href="{{ route('daftar-siswa.index', ['jurusan_id' => $jurusan->id]) }}" class="btn btn-primary" style="padding: 8px 12px; font-size: 12px;">
                            <i class="fas fa-users"></i>
                        </a>
                        <button onclick="editJurusan({{ $jurusan->id }}, '{{ $jurusan->nama }}', '{{ $jurusan->deskripsi }}', {{ $jurusan->kuota ?? 36 }})" class="btn btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="{{ route('program-keahlian.destroy', $jurusan->id) }}" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jurusan {{ $jurusan->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">
                    Belum ada data jurusan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Jurusan -->
<div id="addJurusanModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddJurusanModal()">&times;</span>
        <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Tambah Jurusan Baru</h3>
        
        <form id="addJurusanForm" method="POST" action="{{ route('program-keahlian.store') }}">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Jurusan</label>
                <input type="text" id="nama" name="nama" required placeholder="Contoh: Teknik Komputer Jaringan">
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang jurusan"></textarea>
            </div>
            
            <div class="form-group">
                <label for="kuota">Kuota Siswa</label>
                <input type="number" id="kuota" name="kuota" required placeholder="36" min="1">
            </div>
            
            <div class="button-container" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Simpan Jurusan
                </button>
                <button type="button" onclick="closeAddJurusanModal()" class="btn btn-secondary" style="flex: 1;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jurusan -->
<div id="editJurusanModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEditJurusanModal()">&times;</span>
        <h3 style="color: #1e3a8a; margin-bottom: 1.5rem;">Edit Jurusan</h3>
        
        <form id="editJurusanForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="edit_nama">Nama Jurusan</label>
                <input type="text" id="edit_nama" name="nama" required>
            </div>
            
            <div class="form-group">
                <label for="edit_deskripsi">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="edit_kuota">Kuota Siswa</label>
                <input type="number" id="edit_kuota" name="kuota" required min="1">
            </div>
            
            <div class="button-container" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Update Jurusan
                </button>
                <button type="button" onclick="closeEditJurusanModal()" class="btn btn-secondary" style="flex: 1;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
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

.btn-warning {
    background: #ffc107 !important;
    color: #212529 !important;
    width: 40px !important;
    height: 40px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 8px 12px !important;
    border-radius: 6px !important;
}

.btn-danger {
    background: #dc3545 !important;
    color: white !important;
    width: 40px !important;
    height: 40px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 8px 12px !important;
    border-radius: 6px !important;
}

.btn-success {
    background: #28a745 !important;
    color: white !important;
    padding: 12px 20px !important;
    border-radius: 8px !important;
}

.btn-secondary {
    background: #6c757d !important;
    color: white !important;
    padding: 12px 20px !important;
    border-radius: 8px !important;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 2rem;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    position: relative;
}

.close {
    position: absolute;
    right: 1rem;
    top: 1rem;
    font-size: 1.5rem;
    cursor: pointer;
    color: #666;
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

.form-group input, .form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 1rem;
}

.button-container {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}
</style>
@endsection

@section('scripts')
<script>
function openAddJurusanModal() {
    document.getElementById('addJurusanModal').style.display = 'block';
}

function closeAddJurusanModal() {
    document.getElementById('addJurusanModal').style.display = 'none';
    document.getElementById('addJurusanForm').reset();
}

function editJurusan(id, nama, deskripsi, kuota) {
    document.getElementById('editJurusanModal').style.display = 'block';
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi || '';
    document.getElementById('edit_kuota').value = kuota || 36;
    document.getElementById('editJurusanForm').action = '/program-keahlian/' + id;
}

function closeEditJurusanModal() {
    document.getElementById('editJurusanModal').style.display = 'none';
    document.getElementById('editJurusanForm').reset();
}

window.onclick = function(event) {
    const addModal = document.getElementById('addJurusanModal');
    const editModal = document.getElementById('editJurusanModal');
    if (event.target == addModal) {
        closeAddJurusanModal();
    }
    if (event.target == editModal) {
        closeEditJurusanModal();
    }
}
</script>
@endsection