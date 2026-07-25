<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - IKM DISPERINDAG BATAM</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      /* Gunakan warna hijau khas instansi/pemkot batam jika ada, ini contoh hijau segar */
      background: linear-gradient(135deg, #2ecc71, #f8f9fa); 
      height: 100vh;
      display: flex; /* Typo 'c' dihapus */
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-card {
      background: white;
      padding: 40px 30px; /* Padding sedikit diperbesar biar lega */
      border-radius: 15px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15); /* Shadow lebih halus */
      text-align: center;
    }
    .logo {
      width: 80px;
      margin-bottom: 20px;
    }
    .btn-primary {
        background-color: #27ae60;
        border: none;
    }
    .btn-primary:hover {
        background-color: #219150;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Pemko Batam" class="logo"> 
    
    <h5 class="mb-2 fw-bold">IKM DISPERINDAG BATAM</h5>
    <p class="text-muted mb-4 small">Dinas Perindustrian & Perdagangan Kota Batam</p>

    @if ($errors->any())
        <div class="alert alert-danger text-start p-2 small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label class="form-label small fw-bold">Email</label>
        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
      </div>
      
      <div class="mb-3 text-start">
        <label class="form-label small fw-bold">Kata Sandi</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>

      <div class="mb-3 text-start form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label small" for="remember">Ingat Saya</label>
      </div>

      <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">MASUK</button>

      <div class="mt-4 d-flex justify-content-between small">
        <a href="{{ route('register') }}" class="text-decoration-none">Daftar Akun Baru</a>
        </div>
    </form>
  </div>
</body>
</html>