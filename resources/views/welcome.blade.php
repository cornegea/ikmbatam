<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Resmi Pendaftaran IKM Disperindag Kota Batam</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

  <style>
    /* ========= STYLE GUIDE ========= */
    :root {
      --green: #22C55E;
      --dark: #1F2937;
      --gray: #6B7280;
      --light: #F9FAFB;
      --white: #FFFFFF;
    }
    body {
      font-family: 'Inter', sans-serif;
      color: var(--dark);
      background-color: var(--white);
    }
    h1, h2, h3, h4, h5 {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
    }
    .btn-green {
      background: var(--green);
      color: var(--white);
      font-weight: 600;
    }
    .btn-green:hover {
      background: #16a34a;
      color: var(--white);
    }
    .btn-outline-green {
      color: var(--green);
      border: 1px solid var(--green);
    }
    .btn-outline-green:hover {
      background: var(--green);
      color: var(--white);
    }
    header {
      background: var(--white);
      border-bottom: 1px solid #E5E7EB;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    header .navbar-brand {
      font-weight: 700;
      color: var(--dark);
    }
    /* Hero */
    .hero {
      background: url('images/hero-bg.jpg') no-repeat center center/cover;
      position: relative;
      color: white;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(rgba(34,197,94,0.7), rgba(34,197,94,0.5));
    }
    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 800px;
      padding: 20px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
      color: rgba(255,255,255,0.9);
    }
    /* Benefits */
    .benefits .icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
    }
    /* Komitmen */
    .commitment {
      background: var(--light);
      padding: 60px 0;
    }
    /* How it works */
    .steps .step {
      text-align: center;
    }
    .steps .number {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--green);
    }
    /* Final CTA */
    .final-cta {
      background: linear-gradient(rgba(34,197,94,0.9), rgba(34,197,94,0.7));
      color: white;
      text-align: center;
      padding: 80px 20px;
    }
    .final-cta h2 {
      font-size: 2rem;
    }
    /* Footer */
    footer {
      background: var(--dark);
      color: #D1D5DB;
      padding: 40px 20px;
    }
    footer h5 {
      color: var(--white);
    }
    .copyright {
      border-top: 1px solid #374151;
      text-align: center;
      padding-top: 20px;
      margin-top: 20px;
      color: #9CA3AF;
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <header>
    <nav class="navbar navbar-expand-lg px-4">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="images/logo.png" alt="Logo Batam" height="40" class="me-2">
        Disperindag Batam
      </a>
      <div class="ms-auto">
        <a href="{{ url('/login') }}" class="btn btn-outline-green me-2">Masuk</a>
        <a href="{{ url('/register') }}" class="btn btn-green">Daftar Sekarang</a>
      </div>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-content">
      <h1>Sistem Manajemen Binaan IKM: Pendaftaran Cepat, Mudah, dan Resmi.</h1>
      <p>Platform digital resmi dari Disperindag Batam untuk membantu para pelaku IKM mendata dan mengembangkan usaha mereka menuju level selanjutnya.</p>
      <a href="{{ url('/register') }}" class="btn btn-light btn-lg text-success fw-bold">Daftar Sekarang</a>
      <div class="mt-3">
        <a href="{{ url('/login') }}" class="text-white text-decoration-underline">Sudah punya akun? Masuk di sini</a>
      </div>
    </div>
  </section>

  <!-- BENEFITS -->
  <section class="benefits py-5 text-center">
    <div class="container">
      <h2 class="mb-5">Platform Inovatif untuk Kemudahan Usaha Anda</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="icon">⚡️</div>
          <h5>Proses Cepat & Online</h5>
          <p class="text-muted">Daftarkan usaha Anda dari mana saja tanpa antre dan birokrasi yang rumit.</p>
        </div>
        <div class="col-md-4">
          <div class="icon">🔍</div>
          <h5>Status Pengajuan Transparan</h5>
          <p class="text-muted">Pantau setiap tahap verifikasi usaha Anda secara real-time langsung dari dashboard personal.</p>
        </div>
        <div class="col-md-4">
          <div class="icon">🛡️</div>
          <h5>Database Aman & Terpusat</h5>
          <p class="text-muted">Data IKM Anda tersimpan aman dalam database resmi Disperindag Kota Batam.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- KOMITMEN -->
  <section class="commitment">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <img src="images/commitment.jpg" alt="Komitmen" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
          <small class="text-success fw-bold">KOMITMEN KAMI UNTUK IKM BATAM</small>
          <h2 class="mt-2">Meningkatkan Pembinaan untuk Kemajuan Bersama</h2>
          <p class="mt-3 text-muted">
            Platform ini adalah wujud nyata komitmen kami untuk meningkatkan pembinaan terhadap pelaku usaha Industri Kecil Menengah (IKM). 
            Dengan digitalisasi, kami dapat menyalurkan program bantuan, pelatihan, dan promosi dengan lebih tepat sasaran demi pertumbuhan 
            dan daya saing usaha Anda.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="steps py-5">
    <div class="container text-center">
      <h2 class="mb-5">Hanya 3 Langkah Mudah untuk Memulai</h2>
      <div class="row g-4">
        <div class="col-md-4 step">
          <div class="number">01</div>
          <h5>Buat Akun</h5>
          <p class="text-muted">Daftarkan email dan password Anda dalam waktu kurang dari 1 menit.</p>
        </div>
        <div class="col-md-4 step">
          <div class="number">02</div>
          <h5>Lengkapi Data</h5>
          <p class="text-muted">Isi formulir profil dan detail usaha Anda sesuai dengan kategori yang dipilih.</p>
        </div>
        <div class="col-md-4 step">
          <div class="number">03</div>
          <h5>Terima Verifikasi</h5>
          <p class="text-muted">Tim kami akan meninjau data Anda dan memberikan notifikasi status persetujuan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="final-cta">
    <h2>Siap Menjadi Bagian dari Ekosistem Digital IKM Batam?</h2>
    <p class="mt-3">Bergabunglah dengan ribuan pelaku IKM lainnya yang telah terdata dan siap naik kelas!</p>
    <a href="{{ url('/register') }}" class="btn btn-light btn-lg text-success fw-bold mt-3">Daftarkan IKM Anda Sekarang</a>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <img src="images/logo.png" alt="Logo" height="50" class="mb-3">
          <p>Portal digital resmi Disperindag Kota Batam untuk mendukung para pelaku IKM menuju era industri digital.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Kontak</h5>
          <p>Jl. Engku Putri No.1, Batam Center<br>Email: disperindag@batam.go.id<br>Telp: (0778) 123456</p>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Tautan</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none text-light">FAQ</a></li>
            <li><a href="#" class="text-decoration-none text-light">Kebijakan Privasi</a></li>
            <li><a href="#" class="text-decoration-none text-light">Syarat & Ketentuan</a></li>
          </ul>
        </div>
      </div>
      <div class="copyright">
        © 2025 Dinas Perindustrian dan Perdagangan Kota Batam. Hak Cipta Dilindungi.
      </div>
    </div>
  </footer>
</body>
</html>
