<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran - SMK Bakti Nusantara 666</title>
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
        }

        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .form-body {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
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
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3);
        }

        .btn-back {
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('landing') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-user-plus"></i> Form Pendaftaran Siswa Baru</h1>
                <p>SMK Bakti Nusantara 666 - Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
            </div>

            <div class="form-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pendaftaran.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nomor HP/WhatsApp *</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">NISN *</label>
                            <input type="text" name="nisn" class="form-control" value="{{ old('nisn') }}" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Agama *</label>
                            <select name="agama" class="form-control" required>
                                <option value="">Pilih Agama</option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap *</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Asal Sekolah *</label>
                            <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Tahun Lulus *</label>
                            <input type="number" name="tahun_lulus" class="form-control" min="2020" max="2025" value="{{ old('tahun_lulus') }}" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Program Keahlian *</label>
                            <select name="jurusan_id" class="form-control" required>
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                                        {{ $jurusan->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Gelombang Pendaftaran *</label>
                            <select name="gelombang_id" class="form-control" required>
                                <option value="">Pilih Gelombang</option>
                                @foreach($gelombangs as $gelombang)
                                    <option value="{{ $gelombang->id }}" {{ old('gelombang_id') == $gelombang->id ? 'selected' : '' }}>
                                        {{ $gelombang->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Bagian Pembayaran -->
                    <div id="payment-section" style="background: #f8fafc; padding: 30px; border-radius: 15px; margin: 30px 0; text-align: center; display: none;">
                        <h3 style="color: #1e3a8a; margin-bottom: 20px;">Informasi Pembayaran</h3>
                        <div id="payment-amount" style="font-size: 24px; font-weight: bold; color: #1e3a8a; margin-bottom: 15px;">Rp 150.000</div>
                        <p style="color: #6b7280; margin-bottom: 20px;">Biaya Pendaftaran SMK Bakti Nusantara 666</p>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin: 20px 0;">
                            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="color: #1e40af; font-size: 18px; margin-bottom: 5px;"><i class="fas fa-university"></i></div>
                                <strong>Bank BCA</strong><br>
                                <span style="font-size: 14px;">1234567890</span><br>
                                <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                            </div>
                            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="color: #dc2626; font-size: 18px; margin-bottom: 5px;"><i class="fas fa-university"></i></div>
                                <strong>Bank Mandiri</strong><br>
                                <span style="font-size: 14px;">0987654321</span><br>
                                <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                            </div>
                            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="color: #059669; font-size: 18px; margin-bottom: 5px;"><i class="fas fa-university"></i></div>
                                <strong>Bank BNI</strong><br>
                                <span style="font-size: 14px;">1122334455</span><br>
                                <small style="color: #6b7280;">a.n. SMK Bakti Nusantara 666</small>
                            </div>
                            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="color: #7c3aed; font-size: 18px; margin-bottom: 5px;"><i class="fas fa-qrcode"></i></div>
                                <strong>QRIS</strong><br>
                                <span style="font-size: 14px;">Scan QR Code</span><br>
                                <small style="color: #6b7280;">Semua Bank & E-Wallet</small>
                            </div>
                        </div>
                        
                        <div style="background: white; padding: 20px; border-radius: 10px; display: inline-block; margin: 15px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <img id="qr-code" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=00020101021226670016COM.NOBUBANK.WWW01189360050300000898240214540123456789030208QRIS52040000530336054061500005802ID5925SMK BAKTI NUSANTARA 6666009INDONESIA6105123456304" 
                                 alt="QR Code QRIS" 
                                 style="width: 150px; height: 150px; border: 2px solid #e2e8f0;">
                        </div>
                        <p style="color: #6b7280; font-size: 14px; margin-top: 10px;">Scan QR code dengan aplikasi mobile banking atau e-wallet</p>
                    </div>

                    <div style="text-align: center; margin-top: 30px;">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    const gelombangPrices = {
        '1': { price: 150000, name: 'Gelombang 1' },
        '2': { price: 200000, name: 'Gelombang 2' },
        '3': { price: 250000, name: 'Gelombang 3' }
    };

    document.querySelector('select[name="gelombang_id"]').addEventListener('change', function() {
        const paymentSection = document.getElementById('payment-section');
        const paymentAmount = document.getElementById('payment-amount');
        const qrCode = document.getElementById('qr-code');
        
        if (this.value && gelombangPrices[this.value]) {
            const gelombang = gelombangPrices[this.value];
            const formattedPrice = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(gelombang.price);
            
            paymentAmount.textContent = formattedPrice;
            
            // Update QR code dengan nominal yang sesuai
            const qrData = `00020101021226670016COM.NOBUBANK.WWW01189360050300000898240214540123456789030208QRIS520400005303360540${gelombang.price.toString().padStart(2, '0')}5802ID5925SMK BAKTI NUSANTARA 6666009INDONESIA6105123456304`;
            qrCode.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(qrData)}`;
            
            paymentSection.style.display = 'block';
        } else {
            paymentSection.style.display = 'none';
        }
    });
</script>