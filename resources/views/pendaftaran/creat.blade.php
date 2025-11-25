<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran - SMK Bakti Nusantara 666</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS sama dengan landing page, ditambah styling form */
        .form-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e3a8a;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
        }
    </style>
</head>
<body>
    <!-- Header sama dengan landing page -->
    <header>
        <div class="logo-container">
            <div class="logo">BN</div>
            <h1>PPDB SMK Bakti Nusantara 666</h1>
        </div>
        <div class="nav-menu">
            <a href="{{ route('landing') }}">Beranda</a>
            <a href="{{ route('landing') }}#jurusan">Jurusan</a>
            <a href="{{ route('landing') }}#info">Info</a>
            <a href="{{ route('login') }}" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </div>
    </header>

    <!-- Form Pendaftaran -->
    <div class="form-container">
        <h2 style="text-align: center; color: #1e3a8a; margin-bottom: 30px;">Form Pendaftaran Siswa Baru</h2>
        
        <form action="{{ route('pendaftaran.store') }}" method="POST">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Nomor HP/WhatsApp *</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">NISN *</label>
                    <input type="text" name="nisn" class="form-control" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Agama *</label>
                    <select name="agama" class="form-control" required>
                        <option value="">Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap *</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Asal Sekolah *</label>
                    <input type="text" name="asal_sekolah" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tahun Lulus *</label>
                    <input type="number" name="tahun_lulus" class="form-control" min="2020" max="2025" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Program Keahlian *</label>
                    <select name="jurusan_id" class="form-control" required>
                        <option value="">Pilih Jurusan</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Gelombang Pendaftaran *</label>
                    <select name="gelombang_id" class="form-control" required>
                        <option value="">Pilih Gelombang</option>
                        @foreach($gelombangs as $gelombang)
                            <option value="{{ $gelombang->id }}">{{ $gelombang->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Daftar Sekarang
                </button>
            </div>
        </form>
    </div>

    <!-- Footer sama dengan landing page -->
    <footer>
        <div class="footer-content">
            <h3>SMK Bakti Nusantara 666</h3>
            <p>Jl. Pendidikan No. 666, Kota Cerdas, Indonesia</p>
            <div class="footer-links">
                <a href="{{ route('landing') }}#sejarah">Tentang Kami</a>
                <a href="{{ route('landing') }}#jurusan">Program Keahlian</a>
                <a href="{{ route('landing') }}#info">Informasi</a>
                <a href="{{ route('login') }}">Login Admin</a>
            </div>
            <div class="copyright">
                &copy; {{ date('Y') }} PPDB Online SMK Bakti Nusantara 666 — All Rights Reserved
            </div>
        </div>
    </footer>
</body>
</html>