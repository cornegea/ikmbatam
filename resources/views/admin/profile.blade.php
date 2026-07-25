@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <h1 class="fw-bold mb-4">Profil Saya</h1>

    <div class="row">
        <div class="col-md-8">
            <!-- Card Ubah Password -->
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">
                    Ubah Kata Sandi
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" placeholder="Masukkan kata sandi lama Anda" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Masukkan kata sandi baru" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Kata Sandi Baru</label>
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
        </div>
        <div class="col-md-4">
            <!-- Card Informasi Akun -->
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-person-circle fs-1 text-success"></i>
                    <h4 class="mt-3 mb-1">Admin Utama (Data Dummy)</h4>
                    <p class="text-muted mb-0">admin@disperindag.go.id</p>
                    <span class="badge bg-success mt-2">Super Admin</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
