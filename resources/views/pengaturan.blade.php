@extends('layouts.app', ['title' => 'Pengaturan Akun'])

@section('content')
  <h2 class="fw-bold text-success mb-4">Pengaturan Akun</h2>
  <p class="text-muted">Gunakan halaman ini untuk mengubah kata sandi Anda.</p>

  <div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 pt-4 pb-0">
      <h5 class="mb-0 fw-bold">Ubah Kata Sandi</h5>
    </div>
    <div class="card-body p-4">
      
      <form action="#" method="POST">
        @csrf

        <div class="mb-3">
          <label class="form-label fw-bold">Kata Sandi Saat Ini</label>
          <input type="password" name="current_password" class="form-control" placeholder="Masukkan kata sandi lama Anda" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold">Kata Sandi Baru</label>
          <input type="password" name="new_password" class="form-control" placeholder="Masukkan kata sandi baru" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold">Konfirmasi Kata Sandi Baru</label>
          <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" required>
        </div>

        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-key me-2"></i> Ubah Kata Sandi
          </button>
        </div>

      </form>
    </div>
  </div>
@endsection