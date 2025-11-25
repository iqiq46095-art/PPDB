<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMK Bakti Nusantara 666</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: #1e3a8a; color: white; padding: 20px; text-align: center; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 32px; font-weight: bold; color: #1e3a8a; }
        .table { width: 100%; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #f8f9fa; font-weight: bold; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .status.menunggu { background: #fff3cd; color: #856404; }
        .logout { float: right; background: #dc3545; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard - SMK Bakti Nusantara 666</h1>
        <a href="{{ route('logout') }}" class="logout">Logout</a>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->count() }}</div>
                <div>Total Pendaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('status', 'MENUNGGU')->count() }}</div>
                <div>Menunggu</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('status', 'DITERIMA')->count() }}</div>
                <div>Diterima</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendaftarans->where('status', 'DITOLAK')->count() }}</div>
                <div>Ditolak</div>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>No. Pendaftaran</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NISN</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $pendaftaran)
                <tr>
                    <td>{{ $pendaftaran->no_pendaftaran }}</td>
                    <td>{{ $pendaftaran->user->name }}</td>
                    <td>{{ $pendaftaran->user->email }}</td>
                    <td>{{ $pendaftaran->nisn }}</td>
                    <td>
                        @if($pendaftaran->jurusan_id == 1) PPLG
                        @elseif($pendaftaran->jurusan_id == 2) Animasi
                        @elseif($pendaftaran->jurusan_id == 3) Akuntansi
                        @elseif($pendaftaran->jurusan_id == 4) Pemasaran
                        @elseif($pendaftaran->jurusan_id == 5) DKV
                        @endif
                    </td>
                    <td>
                        <span class="status {{ strtolower($pendaftaran->status) }}">
                            {{ $pendaftaran->status }}
                        </span>
                    </td>
                    <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px;">
                        Belum ada pendaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>