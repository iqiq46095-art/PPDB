<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { background: #3498db; color: white; padding: 20px; margin-bottom: 20px; }
        .btn { background: #3498db; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daftar Siswa PPDB</h1>
        <a href="javascript:history.back()" class="btn">Kembali ke Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Pendaftaran</th>
                <th>Nama</th>
                <th>NISN</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $p)
            <tr>
                <td>{{ $p->no_pendaftaran }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->nisn }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>