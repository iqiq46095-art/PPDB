<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - {{ $pendaftaran->user->name }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #3498db;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .info-item {
            margin-bottom: 1rem;
        }
        
        .info-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            color: #555;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .status {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-menunggu { background: #fff3cd; color: #856404; }
        .status-terverifikasi { background: #d4edda; color: #155724; }
        .status-diterima { background: #d1ecf1; color: #0c5460; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
            margin-right: 0.5rem;
        }
        
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        
        .btn:hover { transform: translateY(-2px); }
        
        .status-actions {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-user"></i> Detail Siswa</h1>
        <div>
            <a href="{{ route('daftar-siswa.index', ['from' => request('from')]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Data Siswa
            </a>
            @if(request()->get('from') == 'kepsek')
                <a href="{{ route('dashboard.kepsek') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    <i class="fas fa-home"></i> Dashboard Kepsek
                </a>
            @elseif(request()->get('from') == 'panitia')
                <a href="{{ route('dashboard.panitia') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    <i class="fas fa-home"></i> Dashboard Panitia
                </a>
            @elseif(request()->get('from') != 'kepsek' && request()->get('from') != 'panitia')
                <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    <i class="fas fa-home"></i> Dashboard Admin
                </a>
            @endif
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h3><i class="fas fa-id-card"></i> Informasi Pendaftaran</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">No. Pendaftaran</div>
                    <div class="info-value">{{ $pendaftaran->no_pendaftaran }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status status-{{ strtolower($pendaftaran->status) }}">
                            {{ $pendaftaran->status_lengkap }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Pendaftaran</div>
                    <div class="info-value">{{ $pendaftaran->created_at->format('d F Y, H:i') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Gelombang</div>
                    <div class="info-value">{{ $pendaftaran->gelombang->nama ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><i class="fas fa-user-circle"></i> Data Pribadi</h3>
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
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $pendaftaran->user->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">No. HP</div>
                    <div class="info-value">{{ $pendaftaran->no_hp ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jenis Kelamin</div>
                    <div class="info-value">{{ $pendaftaran->jenis_kelamin_lengkap }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tempat, Tanggal Lahir</div>
                    <div class="info-value">
                        {{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir->format('d F Y') }}
                        ({{ $pendaftaran->usia }} tahun)
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Agama</div>
                    <div class="info-value">{{ $pendaftaran->agama }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $pendaftaran->alamat }}</div>
                </div>
                @if($pendaftaran->latitude && $pendaftaran->longitude)
                <div class="info-item">
                    <div class="info-label">Lokasi GPS</div>
                    <div class="info-value">
                        <a href="https://maps.google.com/maps?q={{ $pendaftaran->latitude }},{{ $pendaftaran->longitude }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps
                        </a>
                        <br><small style="color: #666; margin-top: 0.5rem; display: block;">{{ $pendaftaran->latitude }}, {{ $pendaftaran->longitude }}</small>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <h3><i class="fas fa-users"></i> Data Orang Tua</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Ayah</div>
                    <div class="info-value">{{ $pendaftaran->nama_ayah ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Pekerjaan Ayah</div>
                    <div class="info-value">{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nama Ibu</div>
                    <div class="info-value">{{ $pendaftaran->nama_ibu ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Pekerjaan Ibu</div>
                    <div class="info-value">{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">No. HP Orang Tua</div>
                    <div class="info-value">{{ $pendaftaran->no_hp_ortu ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Alamat Orang Tua</div>
                    <div class="info-value">{{ $pendaftaran->alamat_ortu ?? 'Sama dengan alamat siswa' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><i class="fas fa-graduation-cap"></i> Data Pendidikan</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Asal Sekolah</div>
                    <div class="info-value">{{ $pendaftaran->asal_sekolah }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tahun Lulus</div>
                    <div class="info-value">{{ $pendaftaran->tahun_lulus }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jurusan Pilihan</div>
                    <div class="info-value">{{ $pendaftaran->jurusan->nama }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><i class="fas fa-file-alt"></i> Lampiran Berkas Persyaratan</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Pas Foto</div>
                    <div class="info-value">
                        @if($pendaftaran->pas_foto)
                            <a href="{{ asset('storage/' . $pendaftaran->pas_foto) }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-eye"></i> Lihat File
                            </a>
                        @else
                            <span style="color: #dc3545;">Belum diupload</span>
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Ijazah/SKHUN</div>
                    <div class="info-value">
                        @if($pendaftaran->ijazah)
                            <a href="{{ asset('storage/' . $pendaftaran->ijazah) }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-eye"></i> Lihat File
                            </a>
                        @else
                            <span style="color: #dc3545;">Belum diupload</span>
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kartu Keluarga</div>
                    <div class="info-value">
                        @if($pendaftaran->kartu_keluarga)
                            <a href="{{ asset('storage/' . $pendaftaran->kartu_keluarga) }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-eye"></i> Lihat File
                            </a>
                        @else
                            <span style="color: #dc3545;">Belum diupload</span>
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Akte Kelahiran</div>
                    <div class="info-value">
                        @if($pendaftaran->akte_kelahiran)
                            <a href="{{ asset('storage/' . $pendaftaran->akte_kelahiran) }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-eye"></i> Lihat File
                            </a>
                        @else
                            <span style="color: #dc3545;">Belum diupload</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><i class="fas fa-credit-card"></i> Lampiran Pembayaran</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">{{ $pendaftaran->payment_method ?? 'Belum dipilih' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Bukti Transfer</div>
                    <div class="info-value">
                        @if($pendaftaran->bukti_transfer)
                            <a href="{{ asset('storage/' . $pendaftaran->bukti_transfer) }}" target="_blank" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-eye"></i> Lihat File
                            </a>
                        @else
                            <span style="color: #dc3545;">Belum diupload</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if(session('user_role') == 'panitia')
        <div class="card">
            <h3><i class="fas fa-cogs"></i> Aksi Status</h3>
            <p style="margin-bottom: 1rem; color: #6c757d;">Ubah status pendaftaran siswa:</p>
            
            <div class="status-actions">
                <form method="POST" action="{{ route('daftar-siswa.update-status', $pendaftaran->id) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="TERVERIFIKASI">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pendaftaran ini?')">
                        <i class="fas fa-check"></i> Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('daftar-siswa.update-status', $pendaftaran->id) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="DITERIMA">
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Terima pendaftaran ini?')">
                        <i class="fas fa-user-check"></i> Terima
                    </button>
                </form>

                <form method="POST" action="{{ route('daftar-siswa.update-status', $pendaftaran->id) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="DITOLAK">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak pendaftaran ini?')">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                </form>

                <form method="POST" action="{{ route('daftar-siswa.update-status', $pendaftaran->id) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="MENUNGGU">
                    <button type="submit" class="btn btn-warning" onclick="return confirm('Kembalikan ke status menunggu?')">
                        <i class="fas fa-clock"></i> Menunggu
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif
    
    @if(session('error'))
        <script>
            alert('{{ session('error') }}');
        </script>
    @endif
</body>
</html>