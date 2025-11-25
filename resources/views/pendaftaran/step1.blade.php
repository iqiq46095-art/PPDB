<!--<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Step 1 - Data Pribadi</title>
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
        .form-body { padding: 40px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a8a; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; transition: all 0.3s ease; }
        .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .btn-next { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 15px 40px; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; }
        .btn-back { background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('landing') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-user-edit"></i> Data Pribadi Calon Siswa</h1>
                <div class="steps">
                    <div class="step active">1. Data Pribadi</div>
                    <div class="step inactive">2. Upload Dokumen</div>
                    <div class="step inactive">3. Pembayaran</div>
                </div>
            </div>

            <div class="form-body">
                <form action="{{ url('/pendaftaran/step2') }}" method="POST" id="step1Form">
                    @csrf
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">NISN *</label>
                            <input type="text" name="nisn" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Nomor HP *</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-grid">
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

                    <div class="form-grid">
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

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Asal Sekolah *</label>
                            <input type="text" name="asal_sekolah" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Tahun Lulus *</label>
                            <input type="number" name="tahun_lulus" class="form-control" min="2020" max="2025" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Jurusan Pilihan *</label>
                            <select name="jurusan_id" class="form-control" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="1">PPLG (Pengembangan Perangkat Lunak dan Gim)</option>
                                <option value="2">Animasi</option>
                                <option value="3">Akuntansi</option>
                                <option value="4">Pemasaran</option>
                                <option value="5">DKV (Desain Komunikasi Visual)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Gelombang *</label>
                            <select name="gelombang_id" class="form-control" required>
                                <option value="">Pilih Gelombang</option>
                                <option value="1">Gelombang 1</option>
                                <option value="2">Gelombang 2</option>
                                <option value="3">Gelombang 3</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-next" onclick="saveStep1Data()">
                        <i class="fas fa-upload"></i> Lanjut ke Upload Dokumen
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function saveStep1Data() {
            const formData = new FormData(document.getElementById('step1Form'));
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem('step1Data', JSON.stringify(data));
        }

        // Load saved data
        window.onload = function() {
            const savedData = localStorage.getItem('step1Data');
            if (savedData) {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(key => {
                    const input = document.querySelector(`[name="${key}"]`);
                    if (input) input.value = data[key];
                });
            }
        };
    </script>
</body>
</html>