@extends('layouts.keuangan')

@section('title', 'Dashboard Keuangan')
@section('header', 'Dashboard Keuangan PPDB')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="stats">
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->total() }}</div>
        <div>Total Pendaftar</div>
        <a href="{{ route('keuangan.index') }}" class="btn">Kelola</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('bukti_transfer', '!=', null)->count() }}</div>
        <div>Sudah Upload Bukti</div>
        <a href="{{ route('keuangan.index', ['payment_status' => 'paid']) }}" class="btn">Lihat</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendaftarans->where('payment_verified', true)->count() }}</div>
        <div>Pembayaran Terverifikasi</div>
        <a href="#" class="btn">Detail</a>
    </div>
    <div class="stat-card">
        <div class="stat-number">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div>Total Pemasukan</div>
        <a href="#" class="btn">Laporan</a>
    </div>
</div>

<div class="filters">
    <form method="GET">
        <div class="filter-row">
            <div class="form-group">
                <label>Cari Siswa</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau No. Pendaftaran">
            </div>
            <div class="form-group">
                <label>Status Pembayaran</label>
                <select name="payment_status">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                    <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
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
                <th>Nama Siswa</th>
                <th>Jurusan</th>
                <th>Metode Pembayaran</th>
                <th>Status Bayar</th>
                <th>Verifikasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $pendaftaran)
                <tr>
                    <td>{{ $pendaftaran->no_pendaftaran }}</td>
                    <td>{{ $pendaftaran->user->name }}</td>
                    <td>{{ $pendaftaran->jurusan->nama }}</td>
                    <td>{{ $pendaftaran->payment_method ?? '-' }}</td>
                    <td>
                        @if($pendaftaran->bukti_transfer)
                            <span class="status status-paid">Sudah Upload</span>
                        @else
                            <span class="status status-unpaid">Belum Upload</span>
                        @endif
                    </td>
                    <td>
                        @if($pendaftaran->payment_verified)
                            <span class="status status-verified">Terverifikasi</span>
                        @else
                            <span class="status status-pending">Belum Verifikasi</span>
                        @endif
                    </td>
                    <td>
                        @if($pendaftaran->bukti_transfer)
                            <button onclick="viewPayment('{{ $pendaftaran->id }}', '{{ asset('storage/' . $pendaftaran->bukti_transfer) }}', '{{ $pendaftaran->payment_verified }}', '{{ $pendaftaran->payment_notes }}')" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Lihat Bukti
                            </button>
                        @else
                            <span style="color: #6c757d;">Tidak ada bukti</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: #6c757d;">
                        Tidak ada data pembayaran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($pendaftarans->hasPages())
<div style="margin-top: 2rem; text-align: center;">
    {{ $pendaftarans->appends(request()->query())->links() }}
</div>
@endif

<!-- Modal Verifikasi Pembayaran -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <h3>Verifikasi Pembayaran</h3>
        <div style="margin: 1rem 0;">
            <img id="paymentImage" src="" alt="Bukti Pembayaran" style="width: 100%; max-height: 300px; object-fit: contain; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <form id="verifyForm" method="POST">
            @csrf
            <div class="form-group">
                <label>Status Verifikasi</label>
                <select id="verifyStatus" name="verified" required>
                    <option value="true">Terverifikasi</option>
                    <option value="false">Ditolak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea id="verifyNotes" name="notes" rows="3" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;" placeholder="Catatan verifikasi (opsional)"></textarea>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Simpan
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

.stat-card div:last-child {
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

.filters {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.filter-row {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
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

.btn-primary { 
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.btn-success { 
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.btn-danger { 
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.btn-secondary { 
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn:hover { transform: translateY(-2px); }

.btn-sm {
    font-size: 0.8rem;
    padding: 0.5rem;
}

.table-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #1e3a8a;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    background: white;
}

th, td {
    padding: 15px 12px;
    text-align: center;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

td:first-child {
    text-align: left;
    font-weight: 600;
    color: #1e40af;
}

tbody tr {
    transition: all 0.3s ease;
}

tbody tr:hover {
    background: rgba(30, 64, 175, 0.05);
    transform: scale(1.01);
}

th {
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

.status-paid { background: #d4edda; color: #155724; }
.status-unpaid { background: #f8d7da; color: #721c24; }
.status-verified { background: #d1ecf1; color: #0c5460; }
.status-pending { background: #fff3cd; color: #856404; }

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
function viewPayment(id, imageUrl, verified, notes) {
    document.getElementById('paymentImage').src = imageUrl;
    document.getElementById('verifyForm').action = `/keuangan/verify/${id}`;
    document.getElementById('verifyStatus').value = verified == '1' ? 'true' : 'false';
    document.getElementById('verifyNotes').value = notes || '';
    document.getElementById('paymentModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('paymentModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
@endsection