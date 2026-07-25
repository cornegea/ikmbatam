@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('content')
<div class="container-fluid">
    <!-- Header + Tombol Aksi -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Manajemen Admin</h1>
        <div>
            <button class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i> Tambah Admin Baru
            </button>
        </div>
    </div>

    <!-- Tabel Daftar Admin -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <p class="mb-0 text-muted">Menampilkan 2 akun admin terdaftar.</p>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Bergabung</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data Dummy 1 (Super Admin) -->
                    <tr>
                        <td><strong>Admin Utama</strong></td>
                        <td>admin@disperindag.go.id</td>
                        <td><span class="badge bg-success">Super Admin</span></td>
                        <td>10/01/2024</td>
                        <td class="text-center">
                            <button class="btn btn-outline-warning btn-sm me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-outline-danger btn-sm" disabled>
                                <i class="bi bi-x-circle"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    <!-- Data Dummy 2 (Staf Biasa) -->
                    <tr>
                        <td><strong>Staf Verifikasi 1</strong></td>
                        <td>staf1@disperindag.go.id</td>
                        <td><span class="badge bg-secondary">Admin</span></td>
                        <td>15/03/2024</td>
                        <td class="text-center">
                            <button class="btn btn-outline-warning btn-sm me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle"></i> Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
