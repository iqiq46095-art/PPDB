<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran PPDB - SMK Bakti Nusantara 666</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        
        .progress-bar {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }
        
        .steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #e5e7eb;
            z-index: 1;
        }
        
        .progress-line {
            position: absolute;
            top: 50%;
            left: 0;
            height: 4px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            z-index: 2;
            transition: width 0.5s ease;
        }
        
        .step {
            background: white;
            border: 4px solid #e5e7eb;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #6b7280;
            position: relative;
            z-index: 3;
            transition: all 0.3s ease;
        }
        
        .step.active {
            border-color: #3b82f6;
            background: #3b82f6;
            color: white;
            transform: scale(1.1);
        }
        
        .step.completed {
            border-color: #10b981;
            background: #10b981;
            color: white;
        }
        
        .step-label {
            position: absolute;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            white-space: nowrap;
        }
        
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .step-content {
            display: none;
        }
        
        .step-content.active {
            display: block;
            animation: fadeInUp 0.5s ease;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 0.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload input[type=file] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .file-upload-label:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        
        .btn {
            padding: 0.875rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .steps { flex-direction: column; gap: 1rem; }
            .steps::before { display: none; }
            .progress-line { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="progress-bar">
            <div class="steps">
                <div class="progress-line" id="progressLine"></div>
                <div class="step active" data-step="1">
                    <i class="fas fa-user"></i>
                    <div class="step-label">Data Pribadi</div>
                </div>
                <div class="step" data-step="2">
                    <i class="fas fa-graduation-cap"></i>
                    <div class="step-label">Data Pendidikan</div>
                </div>
                <div class="step" data-step="3">
                    <i class="fas fa-file-upload"></i>
                    <div class="step-label">Upload Berkas</div>
                </div>
            </div>
        </div>

        <div class="form-container">
            <form id="multiStepForm" method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Step 1: Data Pribadi -->
                <div class="step-content active" data-step="1">
                    <h3 style="margin-bottom: 1.5rem; color: #1f2937;">Data Pribadi</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required>
                        </div>
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Agama</label>
                            <select name="agama" required>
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
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="tel" name="no_hp" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Step 2: Data Pendidikan -->
                <div class="step-content" data-step="2">
                    <h3 style="margin-bottom: 1.5rem; color: #1f2937;">Data Pendidikan</h3>
                    
                    <div class="form-group">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" min="2020" max="2025" required>
                        </div>
                        <div class="form-group">
                            <label>Jurusan Pilihan</label>
                            <select name="jurusan_id" required>
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Gelombang Pendaftaran</label>
                        <select name="gelombang_id" required>
                            <option value="">Pilih Gelombang</option>
                            @foreach($gelombangs as $gelombang)
                                <option value="{{ $gelombang->id }}">{{ $gelombang->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Step 3: Upload Berkas -->
                <div class="step-content" data-step="3">
                    <h3 style="margin-bottom: 1.5rem; color: #1f2937;">Upload Berkas Persyaratan</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pas Foto (3x4)</label>
                            <div class="file-upload">
                                <input type="file" name="pas_foto" accept="image/*" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Pilih Pas Foto</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Ijazah/SKHUN</label>
                            <div class="file-upload">
                                <input type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>Pilih File Ijazah</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kartu Keluarga</label>
                            <div class="file-upload">
                                <input type="file" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-file-alt"></i>
                                    <span>Pilih Kartu Keluarga</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Akte Kelahiran</label>
                            <div class="file-upload">
                                <input type="file" name="akte_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-file-contract"></i>
                                    <span>Pilih Akte Kelahiran</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h4 style="margin: 2rem 0 1rem; color: #1f2937;">Pembayaran</h4>
                    
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Cash">Tunai</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Bukti Transfer/Pembayaran</label>
                        <div class="file-upload">
                            <input type="file" name="bukti_transfer" accept="image/*,.pdf" required>
                            <div class="file-upload-label">
                                <i class="fas fa-receipt"></i>
                                <span>Pilih Bukti Pembayaran</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                        <i class="fas fa-arrow-left"></i> Sebelumnya
                    </button>
                    <button type="button" class="btn btn-primary" id="nextBtn">
                        Selanjutnya <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                        <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                    </button>
                </div>
            </form>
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
                    step.innerHTML = step.dataset.step;
                } else {
                    step.innerHTML = step.dataset.step;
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
                if (this.files.length > 0) {
                    label.textContent = this.files[0].name;
                }
            });
        });

        // Initialize
        updateProgress();
    </script>
</body>
</html>