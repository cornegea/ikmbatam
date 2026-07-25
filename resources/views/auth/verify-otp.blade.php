<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi OTP - SIMBA IKM BATAM</title>
  
  {{-- Memanggil Bootstrap & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      /* Latar belakang persis seperti halaman Register */
      background: linear-gradient(to bottom, #2ecc71, #f8f9fa);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .otp-card {
      background: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .btn-success {
      background-color: #2ecc71;
      border: none;
    }
    .btn-success:hover {
      background-color: #27ae60;
    }
    /* Style khusus untuk mempercantik kolom input OTP */
    .otp-input {
      font-size: 2rem;
      letter-spacing: 15px; /* Jarak antar angka agar terlihat seperti kode OTP sungguhan */
      text-align: center;
      font-weight: bold;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <div class="otp-card">
    <div class="mb-4">
        <i class="bi bi-envelope-check text-success display-1"></i>
    </div>
    <h4 class="fw-bold mb-3">Verifikasi Email Anda</h4>
    <p class="text-muted small mb-4">
        Kami telah mengirimkan kode 6-digit ke email:<br>
        <strong class="text-dark fs-6">{{ auth()->user()->email }}</strong>
    </p>

    {{-- Menampilkan Pesan Error --}}
    @if (session('error'))
        <div class="alert alert-danger small py-2 text-start">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- Menampilkan Pesan Sukses (Misal: setelah kirim ulang kode) --}}
    @if (session('success'))
        <div class="alert alert-success small py-2 text-start">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <form action="{{ route('otp.verify') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="text" name="otp" 
                   class="form-control form-control-lg otp-input shadow-sm" 
                   placeholder="000000" 
                   maxlength="6" 
                   inputmode="numeric" 
                   pattern="[0-9]*"
                   autofocus 
                   required>
        </div>
        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
            VERIFIKASI SEKARANG
        </button>
    </form>

    <hr class="my-4 text-muted">
    <p class="small text-muted mb-2">Tidak menerima kode?</p>
    
    {{-- Form untuk Kirim Ulang Kode --}}
    <form action="{{ route('verification.send') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-link small text-success text-decoration-none fw-bold p-0 m-0 align-baseline">
            Kirim Ulang Kode
        </button>
    </form>
  </div>

  

</body>
</html>