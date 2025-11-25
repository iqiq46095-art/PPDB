@extends('layouts.admin')

@section('title', 'Program Keahlian')
@section('header', 'Program Keahlian SMK Bakti Nusantara 666')

@section('content')
@if(session('success'))
<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

<div class="welcome">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div>
            <h2>Data Program Keahlian</h2>
            <p>Kelola program keahlian yang tersedia di SMK Bakti Nusantara 666</p>
        </div>
        <button onclick="openAddModal()" class="btn btn-primary" style="width: auto;">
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurusans as $jurusan)
            <tr>
                <td><strong>{{ str_pad($jurusan->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $jurusan->nama }}</td>
                <td>{{ $jurusan->deskripsi ?? '-' }}</td>
                <td>{{ $jurusan->kuota }} siswa</td>
                <td><span style="color: #1e3a8a; font-weight: bold;">{{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}</span></td>
                <td>
                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                        <button onclick="editJurusan({{ $jurusan->id }}, '{{ $jurusan->nama }}', '{{ $jurusan->deskripsi }}', {{ $jurusan->kuota }})" class="btn btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteJurusan({{ $jurusan->id }}, '{{ $jurusan->nama }}', {{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }})" class="btn btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                    Belum ada data jurusan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddModal()">&times;</span>
        <h3>Tambah Jurusan Baru</h3>
        
        <form method="POST" action="{{ route('program-keahlian.store') }}">
            @csrf
            <div class="form-group">
                <label>Nama Jurusan</label>
                <input type="text" name="nama" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label>Kuota Siswa</label>
                <input type="number" name="kuota" value="36" required min="1">
            </div>
            
            <div class="button-container">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h3>Edit Jurusan</h3>
        
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Jurusan</label>
                <input type="text" id="edit_nama" name="nama" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label>Kuota Siswa</label>
                <input type="number" id="edit_kuota" name="kuota" required min="1">
            </div>
            
            <div class="button-container">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update
                </button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Transfer -->
<div id="transferModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeTransferModal()">&times;</span>
        <h3>Transfer Siswa</h3>
        
        <div id="transferInfo" style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <p><strong>Jurusan:</strong> <span id="deleteJurusanName"></span></p>
            <p><strong>Jumlah siswa:</strong> <span id="deleteJumlahSiswa"></span> siswa</p>
            <p>Pilih jurusan tujuan untuk memindahkan siswa sebelum menghapus jurusan ini.</p>
        </div>
        
        <form id="transferForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Jurusan Tujuan</label>
                <select id="target_jurusan_id" name="target_jurusan_id" required>
                    <option value="">Pilih Jurusan Tujuan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="button-container">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-exchange-alt"></i> Transfer & Hapus
                </button>
                <button type="button" onclick="closeTransferModal()" class="btn btn-secondary">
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

.table-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 30px;
    border-left: 4px solid #1e3a8a;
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

.form-group input, .form-group textarea, .form-group select {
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
    display: flex;
    gap: 1rem;
}

.button-container .btn {
    flex: 1;
}
</style>
@endsection

@section('scripts')
<script>
function openAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function editJurusan(id, nama, deskripsi, kuota) {
    document.getElementById('editModal').style.display = 'block';
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi || '';
    document.getElementById('edit_kuota').value = kuota;
    document.getElementById('editForm').action = '/program-keahlian/' + id;
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function deleteJurusan(id, nama, jumlahSiswa) {
    if (jumlahSiswa > 0) {
        document.getElementById('deleteJurusanName').textContent = nama;
        document.getElementById('deleteJumlahSiswa').textContent = jumlahSiswa;
        document.getElementById('transferForm').action = '/program-keahlian/' + id + '/transfer-and-delete';
        
        // Hide current jurusan from options
        const select = document.getElementById('target_jurusan_id');
        Array.from(select.options).forEach(option => {
            option.style.display = option.value == id ? 'none' : 'block';
        });
        
        document.getElementById('transferModal').style.display = 'block';
        return;
    }
    
    if (confirm('Yakin ingin menghapus jurusan "' + nama + '"?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/program-keahlian/' + id;
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        
        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    }
}

function closeTransferModal() {
    document.getElementById('transferModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modals = ['addModal', 'editModal', 'transferModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
}
</script>
@endsection