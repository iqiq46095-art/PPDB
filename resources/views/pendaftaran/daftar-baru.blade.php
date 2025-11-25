<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran PPDB - SMK Bakti Nusantara 666</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        .card { background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 30px; text-align: center; }
        .body { padding: 40px; }
        
        /* Progress Bar */
        .progress-container { background: #f8fafc; padding: 20px; margin-bottom: 30px; border-radius: 15px; }
        .progress-steps { display: flex; justify-content: space-between; align-items: center; position: relative; }
        .progress-steps::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 4px; background: #e2e8f0; z-index: 1; }
        .progress-line { position: absolute; top: 50%; left: 0; height: 4px; background: linear-gradient(135deg, #3b82f6, #1e40af); z-index: 2; transition: width 0.5s ease; }
        .step { background: white; border: 4px solid #e2e8f0; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #6b7280; position: relative; z-index: 3; transition: all 0.3s ease; }
        .step.active { border-color: #3b82f6; background: #3b82f6; color: white; transform: scale(1.1); }
        .step.completed { border-color: #10b981; background: #10b981; color: white; }
        .step-label { position: absolute; top: 60px; left: 50%; transform: translateX(-50%); font-size: 12px; font-weight: 600; color: #374151; white-space: nowrap; }
        
        /* Form Styles */
        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeInUp 0.5s ease; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a8a; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; transition: all 0.3s ease; }
        .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        
        /* File Upload */
        .file-upload { position: relative; display: inline-block; width: 100%; }
        .file-upload input[type=file] { position: absolute; opacity: 0; width: 100%; height: 100%; cursor: pointer; }
        .file-upload-label { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 15px; border: 2px dashed #d1d5db; border-radius: 10px; background: #f9fafb; cursor: pointer; transition: all 0.3s ease; }
        .file-upload-label:hover { border-color: #3b82f6; background: #eff6ff; }
        .file-selected { border-color: #10b981 !important; background: #f0fdf4 !important; }
        
        /* Buttons */
        .btn { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 15px 40px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3); }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .btn-back { background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .form-actions { display: flex; justify-content: space-between; margin-top: 30px; }
        
        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        @media (max-width: 768px) { 
            .form-grid { grid-template-columns: 1fr; } 
            .container { padding: 10px; } 
            .progress-steps { flex-direction: column; gap: 20px; }
            .progress-steps::before { display: none; }
            .progress-line { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('landing') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="card">
            <div class="header">
                <h1><i class="fas fa-user-plus"></i> Pendaftaran Siswa Baru</h1>
                <p>SMK Bakti Nusantara 666 - Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
            </div>

            <div class="body">
                <!-- Progress Bar -->
                <div class="progress-container">
                    <div class="progress-steps">
                        <div class="progress-line" id="progressLine"></div>
                        <div class="step active" data-step="1">
                            1
                            <div class="step-label">Data Pribadi</div>
                        </div>
                        <div class="step" data-step="2">
                            2
                            <div class="step-label">Upload Berkas</div>
                        </div>
                        <div class="step" data-step="3">
                            3
                            <div class="step-label">Pembayaran</div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul style="margin: 10px 0 0 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pendaftaran.submit') }}" method="POST" enctype="multipart/form-data" id="multiStepForm">
                    @csrf
                    
                    <!-- Step 1: Data Pribadi -->
                    <div class="step-content active" data-step="1">
                        <h3 style="margin-bottom: 20px; color: #1e3a8a;">Data Pribadi</h3>
                        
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
                                <label class="form-label">NISN *</label>
                                <input type="text" name="nisn" class="form-control" value="{{ old('nisn') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Nomor HP *</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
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

                        <div class="form-group">
                            <label class="form-label">Lokasi Rumah *</label>
                            <div style="margin-bottom: 10px;">
                                <button type="button" id="getLocationBtn" class="btn" style="padding: 8px 16px; font-size: 14px;">
                                    <i class="fas fa-map-marker-alt"></i> Ambil Lokasi Saat Ini
                                </button>
                                <span id="locationStatus" style="margin-left: 10px; font-size: 14px; color: #6b7280;"></span>
                            </div>
                            <div id="map" style="height: 300px; border-radius: 10px; border: 2px solid #e2e8f0;"></div>
                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                            <input type="hidden" name="alamat_detail" id="alamat_detail" value="{{ old('alamat_detail') }}">
                            <p style="font-size: 12px; color: #6b7280; margin-top: 8px;">Klik pada peta untuk menandai lokasi rumah Anda</p>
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
                                <label class="form-label">Jurusan Pilihan *</label>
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
                                @if($gelombangAktif)
                                    <input type="hidden" name="gelombang_id" value="{{ $gelombangAktif->id }}">
                                    <div class="form-control" style="background: #f0f9ff; color: #1e40af; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                                        <i class="fas fa-info-circle"></i>
                                        {{ $gelombangAktif->nama }} 
                                        <small style="color: #6b7280; font-weight: normal;">
                                            ({{ \Carbon\Carbon::parse($gelombangAktif->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($gelombangAktif->tanggal_selesai)->format('d/m/Y') }})
                                        </small>
                                    </div>
                                @else
                                    <select name="gelombang_id" class="form-control" required>
                                        <option value="">Pilih Gelombang</option>
                                        @foreach($gelombangs as $gelombang)
                                            <option value="{{ $gelombang->id }}" {{ old('gelombang_id') == $gelombang->id ? 'selected' : '' }}>
                                                {{ $gelombang->nama }} ({{ \Carbon\Carbon::parse($gelombang->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($gelombang->tanggal_selesai)->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>

                        <h4 style="margin: 2rem 0 1rem; color: #1e3a8a; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem;">Data Orang Tua</h4>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Ayah *</label>
                                <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Pekerjaan Ayah *</label>
                                <input type="text" name="pekerjaan_ayah" class="form-control" value="{{ old('pekerjaan_ayah') }}" required>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Ibu *</label>
                                <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Pekerjaan Ibu *</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control" value="{{ old('pekerjaan_ibu') }}" required>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">No. HP Orang Tua *</label>
                                <input type="text" name="no_hp_ortu" class="form-control" value="{{ old('no_hp_ortu') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Alamat Orang Tua</label>
                                <input type="text" name="alamat_ortu" class="form-control" value="{{ old('alamat_ortu') }}" placeholder="Kosongkan jika sama dengan alamat siswa">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Upload Berkas -->
                    <div class="step-content" data-step="2">
                        <h3 style="margin-bottom: 20px; color: #1e3a8a;">Upload Foto & Berkas</h3>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Pas Foto (3x4) *</label>
                                <div class="file-upload">
                                    <input type="file" name="pas_foto" accept="image/*" required>
                                    <div class="file-upload-label">
                                        <i class="fas fa-camera"></i>
                                        <span>Pilih Pas Foto</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Ijazah/SKHUN *</label>
                                <div class="file-upload">
                                    <input type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="file-upload-label">
                                        <i class="fas fa-file-pdf"></i>
                                        <span>Pilih File Ijazah</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Kartu Keluarga *</label>
                                <div class="file-upload">
                                    <input type="file" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="file-upload-label">
                                        <i class="fas fa-file-alt"></i>
                                        <span>Pilih Kartu Keluarga</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Akte Kelahiran *</label>
                                <div class="file-upload">
                                    <input type="file" name="akte_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="file-upload-label">
                                        <i class="fas fa-file-contract"></i>
                                        <span>Pilih Akte Kelahiran</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Pembayaran -->
                    <div class="step-content" data-step="3">
                        <h3 style="margin-bottom: 20px; color: #1e3a8a;">Pembayaran Pendaftaran</h3>
                        
                        <div class="alert" style="background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; margin-bottom: 20px;">
                            <i class="fas fa-info-circle"></i>
                            <strong>Biaya Pendaftaran: Rp 150.000</strong><br>
                            Silakan transfer ke rekening berikut dan upload bukti pembayaran.
                        </div>

                        <div class="form-group">
                            <label class="form-label">Informasi Rekening</label>
                            <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border: 2px solid #e2e8f0;">
                                <div style="margin-bottom: 10px;"><strong>Bank BCA</strong></div>
                                <div style="margin-bottom: 10px;">No. Rekening: <strong>1234567890</strong></div>
                                <div style="margin-bottom: 10px;">Atas Nama: <strong>SMK Bakti Nusantara 666</strong></div>
                                <div style="color: #ef4444; font-size: 14px;">*Pastikan nominal transfer sesuai dengan biaya pendaftaran</div>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Pengirim *</label>
                                <input type="text" name="nama_pengirim" class="form-control" value="{{ old('nama_pengirim') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Jumlah Transfer *</label>
                                <input type="number" name="jumlah_transfer" class="form-control" value="150000" readonly style="background: #f9fafb;">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Tanggal Transfer *</label>
                                <input type="date" name="tanggal_transfer" class="form-control" value="{{ old('tanggal_transfer') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Bank Pengirim *</label>
                                <select name="bank_pengirim" class="form-control" required>
                                    <option value="">Pilih Bank</option>
                                    <option value="BCA" {{ old('bank_pengirim') == 'BCA' ? 'selected' : '' }}>BCA</option>
                                    <option value="BRI" {{ old('bank_pengirim') == 'BRI' ? 'selected' : '' }}>BRI</option>
                                    <option value="BNI" {{ old('bank_pengirim') == 'BNI' ? 'selected' : '' }}>BNI</option>
                                    <option value="Mandiri" {{ old('bank_pengirim') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                                    <option value="BSI" {{ old('bank_pengirim') == 'BSI' ? 'selected' : '' }}>BSI</option>
                                    <option value="Lainnya" {{ old('bank_pengirim') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Bukti Transfer *</label>
                            <div class="file-upload">
                                <input type="file" name="bukti_transfer" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-receipt"></i>
                                    <span>Pilih Bukti Transfer</span>
                                </div>
                            </div>
                            <p style="font-size: 12px; color: #6b7280; margin-top: 8px;">Format: JPG, PNG, PDF (Max: 2MB)</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan_pembayaran" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan_pembayaran') }}</textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Sebelumnya
                        </button>
                        <button type="button" class="btn" id="nextBtn">
                            Selanjutnya <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="btn" id="submitBtn" style="display: none;">
                            <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        let currentStep = 1;
        const totalSteps = 3;

        function updateProgress() {
            const progressLine = document.getElementById('progressLine');
            const steps = document.querySelectorAll('.step');
            const stepContents = document.querySelectorAll('.step-content');
            
            // Update progress line
            const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressLine.style.width = progressWidth + '%';
            
            // Update steps
            steps.forEach((step, index) => {
                const stepNumber = index + 1;
                step.classList.remove('active', 'completed');
                
                if (stepNumber < currentStep) {
                    step.classList.add('completed');
                    step.innerHTML = '<i class="fas fa-check"></i>';
                } else if (stepNumber === currentStep) {
                    step.classList.add('active');
                    step.innerHTML = stepNumber;
                } else {
                    step.innerHTML = stepNumber;
                }
            });
            
            // Update step content
            stepContents.forEach((content, index) => {
                content.classList.remove('active');
                if (index + 1 === currentStep) {
                    content.classList.add('active');
                }
            });
            
            // Update buttons
            document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'inline-flex';
            document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'inline-flex';
            document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'inline-flex' : 'none';
        }

        function validateStep(step) {
            const stepContent = document.querySelector(`.step-content[data-step="${step}"]`);
            const requiredFields = stepContent.querySelectorAll('[required]');
            
            for (let field of requiredFields) {
                if (!field.value.trim()) {
                    field.focus();
                    alert('Mohon lengkapi semua field yang wajib diisi');
                    return false;
                }
            }
            return true;
        }

        document.getElementById('nextBtn').addEventListener('click', function() {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    currentStep++;
                    updateProgress();
                }
            }
        });

        document.getElementById('prevBtn').addEventListener('click', function() {
            if (currentStep > 1) {
                currentStep--;
                updateProgress();
            }
        });

        // File upload labels
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const label = this.nextElementSibling.querySelector('span');
                const labelDiv = this.nextElementSibling;
                if (this.files.length > 0) {
                    label.textContent = this.files[0].name;
                    labelDiv.classList.add('file-selected');
                }
            });
        });



        // Initialize
        updateProgress();
    </script>
</body>
</html>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Map initialization
        let map, marker;
        
        function initMap() {
            // Default location (Jakarta)
            const defaultLat = -6.2088;
            const defaultLng = 106.8456;
            
            map = L.map('map').setView([defaultLat, defaultLng], 13);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Add click event to map
            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng);
            });
            
            // Load existing location if available
            const existingLat = document.getElementById('latitude').value;
            const existingLng = document.getElementById('longitude').value;
            if (existingLat && existingLng) {
                setMarker(parseFloat(existingLat), parseFloat(existingLng));
                map.setView([existingLat, existingLng], 15);
            }
        }
        
        function setMarker(lat, lng) {
            if (marker) {
                map.removeLayer(marker);
            }
            
            marker = L.marker([lat, lng]).addTo(map);
            
            // Update form fields
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            
            // Reverse geocoding to get address
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        document.getElementById('alamat_detail').value = data.display_name;
                        document.getElementById('locationStatus').innerHTML = '<i class="fas fa-check-circle" style="color: #10b981;"></i> Lokasi berhasil dipilih';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('alamat_detail').value = `Lat: ${lat}, Lng: ${lng}`;
                });
        }
        
        // Get current location
        document.getElementById('getLocationBtn').addEventListener('click', function() {
            if (navigator.geolocation) {
                document.getElementById('locationStatus').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil lokasi...';
                
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    setMarker(lat, lng);
                    map.setView([lat, lng], 15);
                }, function(error) {
                    document.getElementById('locationStatus').innerHTML = '<i class="fas fa-exclamation-circle" style="color: #ef4444;"></i> Gagal mengambil lokasi';
                    console.error('Error getting location:', error);
                });
            } else {
                alert('Geolocation tidak didukung oleh browser ini.');
            }
        });
        
        // Initialize map when step 1 is active
        setTimeout(initMap, 500);
    </script>