<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran - {{ $pendaftaran->user->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            text-align: center;
        }

        .header h1 {
            color: #2d3748;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: #718096;
            font-size: 1.1rem;
        }

        .status-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .status-header {
            padding: 1.5rem;
            text-align: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .status-menunggu { background: linear-gradient(135deg, #f6ad55, #ed8936); }
        .status-terverifikasi { background: linear-gradient(135deg, #48bb78, #38a169); }
        .status-diterima { background: linear-gradient(135deg, #4299e1, #3182ce); }
        .status-ditolak { background: linear-gradient(135deg, #f56565, #e53e3e); }

        .status-icon {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .info-content h4 {
            color: #2d3748;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-content p {
            color: #4a5568;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .timeline {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .timeline h3 {
            color: #2d3748;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            margin-right: 1rem;
            z-index: 2;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-content h4 {
            color: #2d3748;
            margin-bottom: 0.25rem;
        }

        .timeline-content p {
            color: #718096;
            font-size: 0.9rem;
        }

        .timeline-line {
            position: absolute;
            left: 19px;
            top: 40px;
            width: 2px;
            height: calc(100% - 20px);
            background: #e2e8f0;
        }

        .timeline-item:last-child .timeline-line {
            display: none;
        }

        .completed { background: #48bb78; }
        .current { background: #f6ad55; }
        .pending { background: #cbd5e0; }

        .actions {
            text-align: center;
            margin-top: 2rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .timeline-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .timeline-icon {
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Status Pendaftaran PPDB</h1>
            <p>{{ $pendaftaran->user->name }}</p>
        </div>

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

        <div class="status-card">
            <div class="status-header status-{{ strtolower($pendaftaran->status) }}">
                <div class="status-icon">
                    @if($pendaftaran->status == 'MENUNGGU')
                        <i class="fas fa-clock"></i>
                    @elseif($pendaftaran->status == 'TERVERIFIKASI')
                        <i class="fas fa-check-circle"></i>
                    @elseif($pendaftaran->status == 'DITERIMA')
                        <i class="fas fa-thumbs-up"></i>
                    @else
                        <i class="fas fa-times-circle"></i>
                    @endif
                </div>
                <div>{{ $pendaftaran->status_lengkap }}</div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="info-content">
                        <h4>No. Pendaftaran</h4>
                        <p>{{ $pendaftaran->no_pendaftaran }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="info-content">
                        <h4>NISN</h4>
                        <p>{{ $pendaftaran->nisn }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="info-content">
                        <h4>Jurusan</h4>
                        <p>{{ $pendaftaran->jurusan->nama }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="info-content">
                        <h4>Tanggal Daftar</h4>
                        <p>{{ $pendaftaran->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-wave-square"></i>
                    </div>
                    <div class="info-content">
                        <h4>Gelombang</h4>
                        <p>{{ $pendaftaran->gelombang ? $pendaftaran->gelombang->nama : 'Gelombang ' . $pendaftaran->gelombang_id }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>{{ $pendaftaran->user->email }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="info-content">
                        <h4>Nama Ayah</h4>
                        <p>{{ $pendaftaran->nama_ayah ?? '-' }}</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="info-content">
                        <h4>Nama Ibu</h4>
                        <p>{{ $pendaftaran->nama_ibu ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($pendaftaran->status == 'DITERIMA')
        <div class="timeline">
            <h3><i class="fas fa-credit-card"></i> Informasi Pembayaran</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-money-bill"></i>
                    </div>
                    <div class="info-content">
                        <h4>Biaya Pendaftaran</h4>
                        <p>Rp {{ number_format($pendaftaran->gelombang ? $pendaftaran->gelombang->harga : 100000, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-{{ $pendaftaran->bukti_transfer ? 'check-circle' : 'exclamation-triangle' }}"></i>
                    </div>
                    <div class="info-content">
                        <h4>Status Pembayaran</h4>
                        <p>{{ $pendaftaran->bukti_transfer ? 'Sudah Bayar' : 'Belum Bayar' }}</p>
                    </div>
                </div>
                @if($pendaftaran->bukti_transfer)
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Bukti Transfer</h4>
                        <p><a href="{{ asset('storage/' . $pendaftaran->bukti_transfer) }}" target="_blank" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.9rem;">Lihat Bukti</a></p>
                    </div>
                </div>
                @endif
            </div>
            
            @if(!$pendaftaran->bukti_transfer)
            <div style="margin-top: 2rem; padding: 2rem; background: #f0f9ff; border-radius: 10px; border: 2px solid #3b82f6;">
                <h4 style="color: #1e40af; margin-bottom: 1.5rem; text-align: center;"><i class="fas fa-credit-card"></i> Informasi Pembayaran</h4>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 2rem;">
                    <div style="background: white; padding: 15px; border-radius: 8px; text-align: center; border: 2px solid #3b82f6;">
                        <div style="color: #1e40af; font-size: 24px; margin-bottom: 8px;"><i class="fas fa-university"></i></div>
                        <strong style="color: #1e40af;">Bank BCA</strong><br>
                        <span style="font-size: 18px; font-weight: bold; color: #2d3748;">1234567890</span><br>
                        <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                    </div>
                    <div style="background: white; padding: 15px; border-radius: 8px; text-align: center; border: 2px solid #dc2626;">
                        <div style="color: #dc2626; font-size: 24px; margin-bottom: 8px;"><i class="fas fa-university"></i></div>
                        <strong style="color: #dc2626;">Bank Mandiri</strong><br>
                        <span style="font-size: 18px; font-weight: bold; color: #2d3748;">0987654321</span><br>
                        <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                    </div>
                    <div style="background: white; padding: 15px; border-radius: 8px; text-align: center; border: 2px solid #059669;">
                        <div style="color: #059669; font-size: 24px; margin-bottom: 8px;"><i class="fas fa-university"></i></div>
                        <strong style="color: #059669;">Bank BNI</strong><br>
                        <span style="font-size: 18px; font-weight: bold; color: #2d3748;">1122334455</span><br>
                        <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                    </div>
                    <div style="background: white; padding: 15px; border-radius: 8px; text-align: center; border: 2px solid #7c3aed;">
                        <div style="color: #7c3aed; font-size: 24px; margin-bottom: 8px;"><i class="fas fa-qrcode"></i></div>
                        <strong style="color: #7c3aed;">QRIS</strong><br>
                        <div style="margin: 10px 0;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=00020101021226670016COM.NOBUBANK.WWW01189360050300000898240214540123456789030208QRIS520400005303360540{{ $pendaftaran->gelombang ? $pendaftaran->gelombang->harga : 100000 }}5802ID5925SMK BAKTI NUSANTARA 6666009INDONESIA6105123456304" alt="QR Code QRIS" style="width: 80px; height: 80px; border: 1px solid #e2e8f0;">
                        </div>
                        <small style="color: #6b7280;">Scan dengan e-wallet</small>
                    </div>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 2rem; text-align: center; border: 2px solid #10b981;">
                    <h5 style="color: #10b981; margin-bottom: 10px;"><i class="fas fa-money-bill-wave"></i> Total Pembayaran</h5>
                    <div style="font-size: 32px; font-weight: bold; color: #1e3a8a;">Rp {{ number_format($pendaftaran->gelombang ? $pendaftaran->gelombang->harga : 100000, 0, ',', '.') }}</div>
                    <p style="color: #6b7280; margin-top: 8px;">Biaya Pendaftaran {{ $pendaftaran->gelombang ? $pendaftaran->gelombang->nama : 'Gelombang ' . $pendaftaran->gelombang_id }}</p>
                </div>
            </div>
            
            <div style="margin-top: 1rem; padding: 2rem; background: #f8f9fa; border-radius: 10px;">
                <h4 style="color: #2d3748; margin-bottom: 1rem;"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h4>
                <form action="{{ route('cek-status.upload-payment', $pendaftaran->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Bukti Transfer/Pembayaran:</label>
                        <input type="file" name="bukti_transfer" accept="image/*,.pdf" required style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px;">
                        <small style="color: #718096;">Format: JPG, PNG, PDF (Max: 5MB)</small>
                    </div>
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #48bb78, #38a169); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 600; width: 100%;">
                        <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                    </button>
                </form>
            </div>
            @endif
        </div>
        @endif

        <div class="timeline">
            <h3><i class="fas fa-list-ol"></i> Tahapan Pendaftaran</h3>
            
            <div class="timeline-item">
                <div class="timeline-icon completed">
                    <i class="fas fa-check"></i>
                </div>
                <div class="timeline-content">
                    <h4>Pendaftaran Berhasil</h4>
                    <p>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="timeline-line"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-icon {{ $pendaftaran->status == 'MENUNGGU' ? 'current' : 'completed' }}">
                    <i class="fas fa-{{ $pendaftaran->status == 'MENUNGGU' ? 'clock' : 'check' }}"></i>
                </div>
                <div class="timeline-content">
                    <h4>Verifikasi Berkas</h4>
                    <p>
                        @if($pendaftaran->status == 'MENUNGGU')
                            Sedang dalam proses verifikasi
                        @else
                            Berkas telah diverifikasi
                        @endif
                    </p>
                </div>
                <div class="timeline-line"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-icon {{ in_array($pendaftaran->status, ['DITERIMA', 'DITOLAK']) ? 'completed' : 'pending' }}">
                    <i class="fas fa-{{ in_array($pendaftaran->status, ['DITERIMA', 'DITOLAK']) ? 'check' : 'clock' }}"></i>
                </div>
                <div class="timeline-content">
                    <h4>Pengumuman Hasil</h4>
                    <p>
                        @if($pendaftaran->status == 'DITERIMA')
                            Selamat! Anda diterima
                        @elseif($pendaftaran->status == 'DITOLAK')
                            Mohon maaf, Anda belum diterima
                        @else
                            Menunggu pengumuman hasil
                        @endif
                    </p>
                </div>
                @if($pendaftaran->status == 'DITERIMA')
                <div class="timeline-line"></div>
                @endif
            </div>

            @if($pendaftaran->status == 'DITERIMA')
            <div class="timeline-item">
                <div class="timeline-icon {{ $pendaftaran->bukti_transfer ? 'completed' : 'current' }}">
                    <i class="fas fa-{{ $pendaftaran->bukti_transfer ? 'check' : 'credit-card' }}"></i>
                </div>
                <div class="timeline-content">
                    <h4>Pembayaran</h4>
                    <p>
                        @if($pendaftaran->bukti_transfer)
                            Pembayaran telah dikonfirmasi
                        @else
                            Silakan lakukan pembayaran sebesar Rp {{ number_format($pendaftaran->gelombang ? $pendaftaran->gelombang->harga : 100000, 0, ',', '.') }}
                        @endif
                    </p>
                </div>
            </div>
            @endif
        </div>

        <div class="actions">
            <a href="{{ route('cek-status.login') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <a href="{{ route('landing') }}" class="btn btn-primary">
                <i class="fas fa-home"></i>
                Beranda
            </a>
        </div>
    </div>
</body>
</html>