<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SMK Bakti Nusantara 666</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .container {
            max-width: 800px;
            margin: -50px auto 2rem;
            padding: 0 1rem;
            position: relative;
            z-index: 1;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .status-card {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        
        .status-menunggu {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
        }
        
        .status-terverifikasi {
            background: linear-gradient(135deg, #d4edda, #a8e6cf);
            color: #155724;
        }
        
        .status-diterima {
            background: linear-gradient(135deg, #d1ecf1, #74b9ff);
            color: #0c5460;
        }
        
        .status-ditolak {
            background: linear-gradient(135deg, #f8d7da, #ff7675);
            color: #721c24;
        }
        
        .status-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .status-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .status-desc {
            font-size: 1.1rem;
            opacity: 0.8;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            border-left: 4px solid #3b82f6;
        }
        
        .info-label {
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        
        .info-value {
            color: #555;
            font-size: 1.1rem;
        }
        
        .btn {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .timeline {
            position: relative;
            padding-left: 2rem;
            margin-top: 2rem;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 1rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -1.5rem;
            top: 0.5rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: #6c757d;
        }
        
        .timeline-item.active::before {
            background: #28a745;
        }
        
        .timeline-item.current::before {
            background: #ffc107;
        }
        
        .timeline-content {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .timeline-title {
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        
        .timeline-desc {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container { margin: -30px auto 2rem; padding: 0 0.5rem; }
            .card-body { padding: 1rem; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-graduation-cap"></i> Dashboard Siswa</h1>
        <p>SMK Bakti Nusantara 666</p>
    </div>

    <div class="container">
        @if($pendaftaran)
        <div class="card">
            <div class="card-header">
                <h2>Status Pendaftaran Anda</h2>
                <p>No. Pendaftaran: <strong>{{ $pendaftaran->no_pendaftaran }}</strong></p>
            </div>
            
            <div class="card-body">
                <div class="status-card status-{{ strtolower($pendaftaran->status) }}">
                    <div class="status-icon">
                        @if($pendaftaran->status == 'MENUNGGU')
                            <i class="fas fa-clock"></i>
                        @elseif($pendaftaran->status == 'TERVERIFIKASI')
                            <i class="fas fa-check-circle"></i>
                        @elseif($pendaftaran->status == 'DITERIMA')
                            <i class="fas fa-trophy"></i>
                        @else
                            <i class="fas fa-times-circle"></i>
                        @endif
                    </div>
                    <div class="status-title">{{ $pendaftaran->status_lengkap }}</div>
                    <div class="status-desc">
                        @if($pendaftaran->status == 'MENUNGGU')
                            Pendaftaran Anda sedang dalam proses verifikasi
                        @elseif($pendaftaran->status == 'TERVERIFIKASI')
                            Berkas Anda telah diverifikasi, menunggu keputusan akhir
                        @elseif($pendaftaran->status == 'DITERIMA')
                            Selamat! Anda diterima di SMK Bakti Nusantara 666
                        @else
                            Mohon maaf, pendaftaran Anda belum dapat kami terima
                        @endif
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $pendaftaran->user->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">NISN</div>
                        <div class="info-value">{{ $pendaftaran->nisn }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jurusan Pilihan</div>
                        <div class="info-value">{{ $pendaftaran->jurusan->nama }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Gelombang</div>
                        <div class="info-value">{{ $pendaftaran->gelombang->nama ?? 'Gelombang ' . $pendaftaran->gelombang_id }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pendaftaran</div>
                        <div class="info-value">{{ $pendaftaran->created_at->format('d F Y') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Asal Sekolah</div>
                        <div class="info-value">{{ $pendaftaran->asal_sekolah }}</div>
                    </div>
                </div>

                <div class="timeline">
                    <div class="timeline-item {{ $pendaftaran->status != 'MENUNGGU' ? 'active' : 'current' }}">
                        <div class="timeline-content">
                            <div class="timeline-title">Pendaftaran Diterima</div>
                            <div class="timeline-desc">{{ $pendaftaran->created_at->format('d F Y, H:i') }}</div>
                        </div>
                    </div>
                    
                    <div class="timeline-item {{ in_array($pendaftaran->status, ['TERVERIFIKASI', 'DITERIMA']) ? 'active' : ($pendaftaran->status == 'MENUNGGU' ? 'current' : '') }}">
                        <div class="timeline-content">
                            <div class="timeline-title">Verifikasi Berkas</div>
                            <div class="timeline-desc">
                                @if(in_array($pendaftaran->status, ['TERVERIFIKASI', 'DITERIMA']))
                                    Berkas telah diverifikasi
                                @else
                                    Menunggu verifikasi berkas
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="timeline-item {{ $pendaftaran->status == 'DITERIMA' ? 'active' : ($pendaftaran->status == 'TERVERIFIKASI' ? 'current' : '') }}">
                        <div class="timeline-content">
                            <div class="timeline-title">Keputusan Akhir</div>
                            <div class="timeline-desc">
                                @if($pendaftaran->status == 'DITERIMA')
                                    Selamat! Anda diterima
                                @elseif($pendaftaran->status == 'DITOLAK')
                                    Pendaftaran tidak dapat diterima
                                @else
                                    Menunggu keputusan akhir
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 3rem;">
                <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: #ffc107; margin-bottom: 1rem;"></i>
                <h2 style="color: #1e3a8a; margin-bottom: 1rem;">Data Pendaftaran Tidak Ditemukan</h2>
                <p style="color: #6c757d; margin-bottom: 2rem;">Anda belum melakukan pendaftaran atau data tidak ditemukan.</p>
                <a href="{{ route('pendaftaran.daftar') }}" class="btn">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </a>
            </div>
        </div>
        @endif

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('landing') }}" class="btn btn-secondary">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>