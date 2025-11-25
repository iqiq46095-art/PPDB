<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PPDB Online - SMK Bakti Nusantara 666</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary: #1e3a8a;
      --primary-light: #3b82f6;
      --secondary: #f59e0b;
      --white: #ffffff;
      --light-bg: #f8fafc;
      --dark-text: #1e293b;
      --light-text: #64748b;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.15);
      --transition: all 0.3s ease;
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: var(--light-bg);
      color: var(--dark-text);
      line-height: 1.6;
      scroll-behavior: smooth;
    }

    header {
      width: 100%;
      background-color: var(--primary);
      color: var(--white);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 60px;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo {
      width: 40px;
      height: 40px;
      background-color: var(--white);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-weight: 700;
      font-size: 18px;
    }

    header h1 {
      font-size: 20px;
      letter-spacing: 1px;
      font-weight: 600;
    }

    /* Navigation Menu */
    .nav-menu {
      display: flex;
      gap: 30px;
      align-items: center;
    }

    .nav-menu a {
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 6px;
      transition: var(--transition);
      position: relative;
    }

    .nav-menu a:hover {
      background: rgba(255, 255, 255, 0.1);
      transform: translateY(-2px);
    }

    .nav-menu a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--secondary);
      transition: var(--transition);
      transform: translateX(-50%);
    }

    .nav-menu a:hover::after {
      width: 80%;
    }

    .login-btn {
      background: var(--white);
      color: var(--primary);
      padding: 10px 22px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-left: 20px;
    }

    .login-btn:hover {
      background: #e0e7ff;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .hero {
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      color: var(--white);
      text-align: center;
      padding: 100px 20px;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
      background-size: cover;
      background-position: center;
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 800px;
      margin: 0 auto;
    }

    .hero h2 {
      font-size: 42px;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .hero p {
      font-size: 18px;
      max-width: 600px;
      margin: 0 auto 25px;
      line-height: 1.6;
    }

    .cta-button {
      display: inline-block;
      background-color: var(--secondary);
      color: var(--dark-text);
      padding: 12px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      margin-top: 15px;
    }

    .cta-button:hover {
      background-color: #fbbf24;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    section {
      padding: 80px 20px;
      max-width: 1200px;
      margin: auto;
    }

    .section-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .section-header h3 {
      font-size: 32px;
      color: var(--primary);
      margin-bottom: 15px;
      position: relative;
      display: inline-block;
    }

    .section-header h3::after {
      content: "";
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background-color: var(--secondary);
      border-radius: 2px;
    }

    .section-header p {
      color: var(--light-text);
      max-width: 600px;
      margin: 0 auto;
    }

    .content {
      text-align: center;
      line-height: 1.8;
      color: var(--light-text);
      max-width: 800px;
      margin: 0 auto;
    }

    .jurusan-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
    }

    .jurusan-card {
      background: var(--white);
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: var(--shadow);
      transition: var(--transition);
      text-align: center;
      border-top: 4px solid var(--primary);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .jurusan-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.5s ease;
    }

    .jurusan-card:hover::before {
      transform: scaleX(1);
    }

    .jurusan-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow-hover);
    }

    .jurusan-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: var(--white);
      font-size: 28px;
    }

    .jurusan-card h4 {
      color: var(--primary);
      margin-bottom: 15px;
      font-size: 20px;
    }

    .jurusan-card p {
      color: var(--light-text);
      font-size: 15px;
      flex-grow: 1;
      margin-bottom: 20px;
    }

    /* Tombol untuk setiap jurusan */
    .jurusan-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      color: var(--white);
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      font-size: 14px;
      margin-top: auto;
    }

    .jurusan-btn:hover {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
    }

    /* Container untuk tombol aksi di bagian jurusan */
    .jurusan-actions {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 40px;
      flex-wrap: wrap;
    }

    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      font-size: 15px;
    }

    .action-btn.primary {
      background: var(--primary);
      color: var(--white);
    }

    .action-btn.secondary {
      background: var(--secondary);
      color: var(--dark-text);
    }

    .action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .info-section {
      background-color: var(--white);
      border-radius: 12px;
      padding: 40px;
      box-shadow: var(--shadow);
      margin-top: 40px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .info-item {
      text-align: center;
      padding: 20px;
    }

    .info-icon {
      font-size: 40px;
      color: var(--primary);
      margin-bottom: 15px;
    }

    .info-item h4 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .info-item p {
      color: var(--light-text);
    }

    footer {
      background: var(--primary);
      color: var(--white);
      text-align: center;
      padding: 30px 0;
      margin-top: 50px;
    }

    .footer-content {
      max-width: 1000px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin: 20px 0;
    }

    .footer-links a {
      color: var(--white);
      text-decoration: none;
      transition: var(--transition);
    }

    .footer-links a:hover {
      color: var(--secondary);
    }

    .copyright {
      margin-top: 20px;
      font-size: 14px;
      opacity: 0.8;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      header {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
      }

      .nav-menu {
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
      }

      .login-btn {
        margin-left: 0;
        margin-top: 10px;
      }

      header h1 {
        font-size: 18px;
        text-align: center;
      }

      .hero h2 {
        font-size: 32px;
      }

      .section-header h3 {
        font-size: 28px;
      }

      .info-section {
        padding: 25px;
      }

      .jurusan-actions {
        flex-direction: column;
        align-items: center;
      }

      .action-btn {
        width: 100%;
        max-width: 250px;
        justify-content: center;
      }
    }

    @media (max-width: 480px) {
      .hero {
        padding: 80px 20px;
      }

      .hero h2 {
        font-size: 26px;
      }

      .hero p {
        font-size: 16px;
      }

      section {
        padding: 60px 20px;
      }

      .jurusan-card {
        padding: 20px 15px;
      }

      .footer-links {
        flex-direction: column;
        gap: 10px;
      }

      .nav-menu {
        gap: 10px;
      }

      .nav-menu a {
        padding: 6px 12px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="logo-container">
      <div class="logo">BN</div>
      <h1>PPDB SMK Bakti Nusantara 666</h1>
    </div>
    <div class="nav-menu">
      <a href="#sejarah">Tentang</a>
      <a href="#jurusan">Jurusan</a>
      <a href="#info">Pendaftaran</a>
      </a>
       <a href="{{ route('login') }}" class="action-btn primary">
        <i class="fas fa-sign-in-alt"></i> Login 
      </a>
    </div>
  </header>

  <!-- Hero -->
  <div class="hero">
    <div class="hero-content">
      <h2>Selamat Datang di PPDB Online</h2>
      <p>SMK Bakti Nusantara 666 — Wujudkan Masa Depan Cerah Melalui Pendidikan Berkualitas dan Berkarakter</p>
      <!--<a href="#jurusan" class="cta-button">Lihat Program Keahlian</a>-->

      <div class="jurusan-actions">
      <a href="{{ route('pendaftaran.daftar') }}" class="action-btn primary">
        <i class="fas fa-user-graduate"></i> Daftar Sekarang
      </a>
      
      <!--<a href="{{ route('login') }}" class="action-btn primary">
        <i class="fas fa-sign-in-alt"></i> Login Admin
      </a>
  -->
      <a href="{{ route('cek-status.login') }}" class="action-btn secondary">
        <i class="fas fa-search"></i> Cek Status Pendaftaran
      </a>
    </div>
    </div>
  </div>

  <!-- Sejarah Sekolah -->
  <section id="sejarah">
    <div class="section-header">
      <h3>Sejarah Sekolah</h3>
      <p>Mengenal lebih dekat perjalanan SMK Bakti Nusantara 666</p>
    </div>
    <div class="content">
      <p>SMK Bakti Nusantara 666 didirikan pada tahun 2007 dengan visi menjadi lembaga pendidikan kejuruan terdepan yang menghasilkan lulusan berkualitas dan siap bersaing di dunia kerja. Sekolah ini berawal dari sebuah yayasan pendidikan yang peduli terhadap pengembangan sumber daya manusia Indonesia, khususnya di bidang teknologi kreatif dan bisnis.</p>
      
      <p>Dalam perjalanannya selama lebih dari 18 tahun, SMK Bakti Nusantara 666 telah mengalami berbagai perkembangan signifikan. Dimulai dengan hanya 2 program keahlian dan 50 siswa, kini sekolah ini telah berkembang menjadi institusi pendidikan yang memiliki <strong>5 program keahlian unggulan</strong>: <strong>PPLG (Pengembangan Perangkat Lunak dan Gim)</strong>, <strong>Animasi</strong>, <strong>DKV (Desain Komunikasi Visual)</strong>, <strong>Pemasaran</strong>, dan <strong>Akuntansi</strong>.</p>
      
      <p>Sekolah ini dilengkapi dengan fasilitas modern seperti laboratorium komputer dengan teknologi terkini, studio animasi profesional, ruang praktik akuntansi, workshop desain grafis, dan pusat pemasaran digital. SMK Bakti Nusantara 666 juga menjalin kerjasama dengan berbagai industri dan perusahaan untuk memberikan pengalaman praktik kerja yang nyata bagi siswa-siswanya.</p>
      
      <p>Dengan motto "Berkarya, Berprestasi, Berbakti", SMK Bakti Nusantara 666 berkomitmen untuk terus menghasilkan lulusan yang tidak hanya kompeten secara teknis, tetapi juga memiliki karakter yang kuat dan jiwa entrepreneurship yang tinggi. Lebih dari 85% lulusan kami telah terserap di dunia kerja atau melanjutkan pendidikan ke jenjang yang lebih tinggi.</p>

      <!--<p>Pada tahun 2020, sekolah kami mendapatkan sertifikasi ISO 9001:2015 dan diakui sebagai SMK Unggulan oleh Kementerian Pendidikan dan Kebudayaan. Prestasi ini semakin memotivasi kami untuk terus memberikan pendidikan terbaik bagi generasi muda Indonesia.</p>-->

      <p>Kini, SMK Bakti Nusantara 666 terus berinovasi dengan mengintegrasikan kurikulum berbasis industri dan teknologi terkini, memastikan setiap lulusan siap menghadapi tantangan di era digital 4.0.</p>
    </div>
  </section>

  <!-- Jurusan -->
  <section id="jurusan">
    <div class="section-header">
      <h3>Program Keahlian</h3>
      <p>Pilih program keahlian yang sesuai dengan minat dan bakat Anda</p>
    </div>
    <div class="jurusan-container">
      <div class="jurusan-card">
        <div class="jurusan-icon">
          <i class="fas fa-laptop-code"></i>
        </div>
        <h4>PPLG (Pengembangan Perangkat Lunak dan Gim)</h4>
        <p>Fokus pada pengembangan software, aplikasi mobile, dan game development. Siswa akan belajar pemrograman web, database, UI/UX design, dan pengembangan game menggunakan teknologi terkini seperti JavaScript, Python, dan Unity.</p>
        <a href="#" class="jurusan-btn">
          <i class="fas fa-info-circle"></i> Detail
        </a>
      </div>
      <div class="jurusan-card">
        <div class="jurusan-icon">
          <i class="fas fa-film"></i>
        </div>
        <h4>Animasi</h4>
        <p>Mempelajari teknik pembuatan animasi 2D dan 3D, visual effects, motion graphics, dan character design. Program ini mendorong kreativitas dan kemampuan teknis dalam produksi konten animasi profesional untuk film, iklan, dan game.</p>
        <a href="#" class="jurusan-btn">
          <i class="fas fa-info-circle"></i> Detail
        </a>
      </div>
      <div class="jurusan-card">
        <div class="jurusan-icon">
          <i class="fas fa-palette"></i>
        </div>
        <h4>DKV (Desain Komunikasi Visual)</h4>
        <p>Berfokus pada desain grafis, ilustrasi digital, fotografi, tipografi, dan branding. Siswa akan menguasai berbagai software desain dan teknik komunikasi visual untuk media cetak dan digital, termasuk social media design.</p>
        <a href="#" class="jurusan-btn">
          <i class="fas fa-info-circle"></i> Detail
        </a>
      </div>
      <div class="jurusan-card">
        <div class="jurusan-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h4>Pemasaran</h4>
        <p>Fokus pada strategi pemasaran digital, e-commerce, manajemen penjualan, digital marketing, dan entrepreneurship. Siswa akan belajar teknik pemasaran modern, analisis pasar, dan pengelolaan bisnis online.</p>
        <a href="#" class="jurusan-btn">
          <i class="fas fa-info-circle"></i> Detail
        </a>
      </div>
      <div class="jurusan-card">
        <div class="jurusan-icon">
          <i class="fas fa-calculator"></i>
        </div>
        <h4>Akuntansi</h4>
        <p>Mempelajari prinsip-prinsip akuntansi, pengelolaan keuangan, perpajakan, auditing, dan sistem informasi akuntansi. Program ini mempersiapkan siswa untuk bekerja di bidang keuangan, perbankan, dan akuntansi perusahaan.</p>
        <a href="#" class="jurusan-btn">
          <i class="fas fa-info-circle"></i> Detail
        </a>
      </div>
    </div>

    <!-- Tombol Aksi untuk Program Keahlian -->
    <div class="jurusan-actions">
      <a href="{{ route('pendaftaran.daftar') }}" class="action-btn primary">
        <i class="fas fa-user-graduate"></i> Daftar Sekarang 
      </a>
      <a href="#info" class="action-btn secondary">
        <i class="fas fa-question-circle"></i> Info Pendaftaran
      </a>
     <!-- <a href="{{ route('login') }}" class="action-btn primary">
        <i class="fas fa-sign-in-alt"></i> Login Siswa
      </a>-->
    </div>
  </section>

  <!-- Info Tambahan -->
  <section id="info">
    <div class="section-header">
      <h3>Informasi Pendaftaran</h3>
      <p>Ketahui lebih lanjut tentang proses pendaftaran dan persyaratannya</p>
    </div>
    <div class="info-section">
      <div class="info-grid">
        <div class="info-item">
          <div class="info-icon">
            <i class="far fa-calendar-alt"></i>
          </div>
          <h4>Jadwal Pendaftaran</h4>
          <p>Pendaftaran Gelombang 1: 1 Juni - 30 Juli 2024<br>
             Gelombang 2: 1 Agustus - 30 September 2024</p>
        </div>
        <div class="info-item">
          <div class="info-icon">
            <i class="fas fa-file-alt"></i>
          </div>
          <h4>Persyaratan</h4>
          <p>FC Ijazah/SKL, FC Akte Kelahiran, Pas Foto 3x4 (4 lembar), FC Kartu Keluarga, dan FC KTP Orang Tua</p>
        </div>
        <div class="info-item">
          <div class="info-icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <h4>Biaya Pendidikan</h4>
          <p>Biaya Pendaftaran,Kami disini mematok harga mulai dari Gelombang 1 2.5000.000</p>
        </div>
        <div class="info-item">
          <div class="info-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <h4>Kuota Penerimaan</h4>
          <p>Setiap program keahlian menerima maksimal 40 siswa per angkatan. Seleksi berdasarkan nilai rapor dan tes bakat minat</p>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <h3>SMK Bakti Nusantara 666</h3>
      <p>Jl. Pendidikan No. 666, Kota Cerdas, Indonesia 12345 | Telp: (021) 1234-5678 | Email: info@smkbn666.sch.id</p>
      <div class="footer-links">
        <a href="#sejarah">Tentang Kami</a>
        <a href="#jurusan">Program Keahlian</a>
        <a href="#info">Informasi</a>
        <a href="{{ route('login') }}">Login Admin</a>
      </div>
      <div class="copyright">
        &copy; {{ date('Y') }} PPDB Online SMK Bakti Nusantara 666 — All Rights Reserved
      </div>
    </div>
  </footer>



</body>
</html>