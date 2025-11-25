<!--<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Step 2 - Upload Dokumen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 900px; margin: 20px auto; padding: 20px; }
        .form-card { background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
        .form-header { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 30px; text-align: center; }
        .steps { display: flex; justify-content: center; gap: 20px; margin: 20px 0; }
        .step { padding: 8px 16px; border-radius: 20px; font-size: 14px; }
        .step.active { background: rgba(255,255,255,0.3); }
        .step.inactive { background: rgba(255,255,255,0.1); }
        .step.completed { background: rgba(34,197,94,0.3); }
        .form-body { padding: 40px; }
        .upload-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .upload-item { border: 2px dashed #e2e8f0; border-radius: 15px; padding: 30px; text-align: center; transition: all 0.3s ease; }
        .upload-item:hover { border-color: #3b82f6; background: #f8fafc; }
        .upload-icon { font-size: 48px; color: #3b82f6; margin-bottom: 15px; }
        .upload-label { font-weight: 600; color: #1e3a8a; margin-bottom: 10px; }
        .upload-desc { color: #6b7280; font-size: 14px; margin-bottom: 20px; }
        .file-input { display: none; }
        .upload-btn { background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
        .btn-next { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 15px 40px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; margin-top: 30px; }
        .btn-back { background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .file-preview { margin-top: 15px; padding: 10px; background: #f0f9ff; border-radius: 8px; display: none; }
        @media (max-width: 768px) { .upload-grid { grid-template-columns: 1fr; } .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('pendaftaran.step1') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-upload"></i> Upload Dokumen Persyaratan</h1>
                <div class="steps">
                    <div class="step completed">1. Data Pribadi</div>
                    <div class="step active">2. Upload Dokumen</div>
                    <div class="step inactive">3. Pembayaran</div>
                </div>
            </div>

            <div class="form-body">
                <form action="{{ url('/pendaftaran/step3') }}" method="POST" enctype="multipart/form-data" id="step2Form">
                    @csrf
                    
                    <div class="upload-grid">
                        <div class="upload-item">
                            <div class="upload-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="upload-label">Pas Foto 3x4</div>
                            <div class="upload-desc">Upload foto formal dengan latar belakang merah/biru (Max: 2MB)</div>
                            <button type="button" class="upload-btn" onclick="document.getElementById('pas_foto').click()">
                                <i class="fas fa-camera"></i> Pilih Foto
                            </button>
                            <input type="file" id="pas_foto" name="pas_foto" class="file-input" accept="image/*">
                            <div class="file-preview" id="preview_pas_foto"></div>
                        </div>

                        <div class="upload-item">
                            <div class="upload-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="upload-label">Ijazah/SKHUN</div>
                            <div class="upload-desc">Scan ijazah atau SKHUN yang jelas dan dapat dibaca (Max: 5MB)</div>
                            <button type="button" class="upload-btn" onclick="document.getElementById('ijazah').click()">
                                <i class="fas fa-file-pdf"></i> Pilih File
                            </button>
                            <input type="file" id="ijazah" name="ijazah" class="file-input" accept="image/*,application/pdf">
                            <div class="file-preview" id="preview_ijazah"></div>
                        </div>

                        <div class="upload-item">
                            <div class="upload-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="upload-label">Kartu Keluarga</div>
                            <div class="upload-desc">Scan kartu keluarga yang masih berlaku (Max: 5MB)</div>
                            <button type="button" class="upload-btn" onclick="document.getElementById('kk').click()">
                                <i class="fas fa-file-pdf"></i> Pilih File
                            </button>
                            <input type="file" id="kk" name="kk" class="file-input" accept="image/*,application/pdf">
                            <div class="file-preview" id="preview_kk"></div>
                        </div>

                        <div class="upload-item">
                            <div class="upload-icon">
                                <i class="fas fa-baby"></i>
                            </div>
                            <div class="upload-label">Akte Kelahiran</div>
                            <div class="upload-desc">Scan akte kelahiran yang jelas (Max: 5MB)</div>
                            <button type="button" class="upload-btn" onclick="document.getElementById('akte').click()">
                                <i class="fas fa-file-pdf"></i> Pilih File
                            </button>
                            <input type="file" id="akte" name="akte" class="file-input" accept="image/*,application/pdf">
                            <div class="file-preview" id="preview_akte"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-next" onclick="saveStep2Data()">
                        <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function handleFileSelect(input, previewId) {
            const file = input.files[0];
            const preview = document.getElementById(previewId);
            
            if (file) {
                preview.style.display = 'block';
                preview.innerHTML = `
                    <i class="fas fa-check-circle" style="color: #10b981;"></i>
                    <strong>${file.name}</strong> (${(file.size/1024/1024).toFixed(2)} MB)
                `;
            }
        }

        document.getElementById('pas_foto').addEventListener('change', function() {
            handleFileSelect(this, 'preview_pas_foto');
        });
        document.getElementById('ijazah').addEventListener('change', function() {
            handleFileSelect(this, 'preview_ijazah');
        });
        document.getElementById('kk').addEventListener('change', function() {
            handleFileSelect(this, 'preview_kk');
        });
        document.getElementById('akte').addEventListener('change', function() {
            handleFileSelect(this, 'preview_akte');
        });

        // Simpan data step 2
        function saveStep2Data() {
            const fileData = {};
            ['pas_foto', 'ijazah', 'kk', 'akte'].forEach(id => {
                const file = document.getElementById(id).files[0];
                if (file) {
                    fileData[id] = {
                        name: file.name,
                        size: file.size,
                        type: file.type
                    };
                }
            });
            localStorage.setItem('step2Data', JSON.stringify(fileData));
        }

        // Load saved file info
        window.onload = function() {
            const savedData = localStorage.getItem('step2Data');
            if (savedData) {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(key => {
                    const preview = document.getElementById(`preview_${key}`);
                    if (preview && data[key]) {
                        preview.style.display = 'block';
                        preview.innerHTML = `
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                            <strong>${data[key].name}</strong> (${(data[key].size/1024/1024).toFixed(2)} MB)
                        `;
                    }
                });
            }
        };
    </script>
</body>
</html>