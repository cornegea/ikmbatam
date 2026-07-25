<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - IKM DISPERINDAG BATAM</title>
  
  {{-- Pastikan Bootstrap & Icon sudah dipanggil --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(to bottom, #2ecc71, #f8f9fa);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px; /* Tambahan padding agar di HP tidak menabrak layar */
    }
    .register-card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 100%;
      max-width: 450px; /* Diperlebar sedikit agar lebih lega */
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }
    .logo {
      width: 80px;
      margin-bottom: 15px;
    }
    .btn-success {
      background-color: #2ecc71;
      border: none;
    }
    .btn-success:hover {
      background-color: #27ae60;
    }
    .form-label {
      font-weight: 600;
      color: #333;
    }
    /* Memperbaiki border tombol mata agar menyatu dengan form input */
    .input-group .btn-outline-secondary {
      border-color: #dee2e6;
    }
  </style>
</head>
<body>
  <div class="register-card">
    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
    <h5 class="mb-4 fw-bold">IKM DISPERINDAG BATAM</h5>

    @if ($errors->any())
        <div class="alert alert-danger text-start p-3" role="alert">
            <h6 class="alert-heading fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Pendaftaran Gagal!</h6>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('register') }}" method="POST">
      @csrf
      
      <div class="mb-3 text-start">
        <label class="form-label">Nama Pengguna</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan nama pengguna" required value="{{ old('username') }}">
      </div>

      <div class="mb-3 text-start">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Masukkan email aktif" required value="{{ old('email') }}">
      </div>

      <div class="mb-3 text-start">
        <label class="form-label">Kata Sandi</label>
        <div class="input-group">
          <input type="password" name="password" id="password" class="form-control border-end-0" placeholder="Minimal 8 karakter" required>
          <button class="btn btn-outline-secondary bg-white border-start-0" type="button" onclick="togglePassword('password', 'eye-pass')">
            <i class="bi bi-eye-slash text-muted" id="eye-pass"></i>
          </button>
        </div>
      </div>

      <div class="mb-3 text-start">
        <label class="form-label">Konfirmasi Kata Sandi</label>
        <div class="input-group">
          <input type="password" name="password_confirmation" id="password_confirm" class="form-control border-end-0" placeholder="Ulangi kata sandi" required>
          <button class="btn btn-outline-secondary bg-white border-start-0" type="button" onclick="togglePassword('password_confirm', 'eye-confirm')">
            <i class="bi bi-eye-slash text-muted" id="eye-confirm"></i>
          </button>
        </div>
      </div>

      <div class="mb-4 text-start form-check">
        <input type="checkbox" class="form-check-input shadow-sm" id="terms" name="terms" required>
        <label class="form-check-label text-muted" for="terms" style="font-size: 0.85rem;">
          Saya menyetujui <a href="#" class="text-success text-decoration-none fw-semibold">Syarat & Ketentuan</a> serta Kebijakan Privasi yang berlaku.
        </label>
      </div>
      
      <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">Daftar Akun IKM</button>

      <div class="mt-4 small text-muted">
        <span>Sudah memiliki akun? </span>
        <a href="{{ url('/login') }}" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
      </div>
    </form>
  </div>

  {{-- SCRIPT SEDERHANA UNTUK MENGGANTI TIPE PASSWORD MENJADI TEXT --}}
  <script>
    function togglePassword(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      // Jika tipenya password, ubah jadi text (terlihat)
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye"); // Ubah ikon mata jadi terbuka
      } else {
        // Jika tipenya text, kembalikan ke password (tersembunyi)
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash"); // Ubah ikon mata jadi dicoret
      }
    }
  </script>
</body>
</html>