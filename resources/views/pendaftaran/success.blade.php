<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - SMK Bakti Nusantara 666</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-container {
            max-width: 600px;
            margin: 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
        }

        .success-header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 40px 30px;
        }

        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .success-body {
            padding: 40px 30px;
        }

        .no-pendaftaran {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .info-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .alert {
            background: #dbeafe;
            color: #1e40af;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Pendaftaran Berhasil!</h1>
            <p>Selamat! Data pendaftaran Anda telah berhasil disimpan</p>
        </div>

        <div class="success-body">
            <div class="no-pendaftaran">
                {{ $pendaftaran->no_pendaftaran }}
            </div>

            <div class="alert">
                <i class="fas fa-info-circle"></i>
                <strong>Penting!</strong> Simpan nomor pendaftaran ini untuk keperluan selanjutnya
            </div>

            <div class="info-card">
                <h3 style="color: #1e3a8a; margin-bottom: 15px;">
                    <i class="fas fa-user"></i> Detail Pendaftaran
                </h3>
                
                <div class="info-row">
                    <span><strong>Nama:</strong></span>
                    <span>{{ $pendaftaran->user->name }}</span>
                </div>
                
                <div class="info-row">
                    <span><strong>Email:</strong></span>
                    <span>{{ $pendaftaran->user->email }}</span>
                </div>
                
                <div class="info-row">
                    <span><strong>Jurusan:</strong></span>
                    <span>{{ $pendaftaran->jurusan->nama }}</span>
                </div>
                
                <div class="info-row">
                    <span><strong>Status:</strong></span>
                    <span style="color: #f59e0b; font-weight: 600;">{{ $pendaftaran->status }}</span>
                </div>
                
                <div class="info-row">
                    <span><strong>Tanggal Daftar:</strong></span>
                    <span>{{ $pendaftaran->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <div style="margin-top: 30px;">
                <h4 style="color: #1e3a8a; margin-bottom: 15px;">Langkah Selanjutnya:</h4>
                <ul style="text-align: left; color: #6b7280;">
                    <li>Tunggu informasi jadwal tes seleksi via email/SMS</li>
                    <li>Siapkan berkas-berkas yang diperlukan</li>
                    <li>Pantau pengumuman di website sekolah</li>
                    <li>Hubungi sekolah jika ada pertanyaan</li>
                </ul>
            </div>

            <div style="margin-top: 30px;">
                <a href="{{ route('landing') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </a>
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-secondary">
                    <i class="fas fa-user-plus"></i> Daftar Lagi
                </a>
            </div>
        </div>
    </div>
</body>
</html>