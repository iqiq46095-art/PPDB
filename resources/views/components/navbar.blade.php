<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i> SMK BN 666
        </div>
        <div class="nav-menu">
            <a href="{{ route('landing') }}">Beranda</a>
            <a href="{{ route('landing') }}#jurusan">Jurusan</a>
            <a href="{{ route('landing') }}#info">Info</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('pendaftaran.create') }}" class="btn-daftar">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</nav>