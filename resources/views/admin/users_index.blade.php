@extends('layouts.admin')

@section('title', 'Manajemen Pengguna IKM')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="fw-bold text-dark mb-1">Manajemen Pengguna</h1>
        <p class="text-muted">Daftar seluruh akun pelaku IKM yang terdaftar di sistem.</p>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="ps-4">Akun & Profil</th>
                        <th>NIK</th>
                        <th>Email</th>
                        <th>Kontak</th>
                        <th>Status Profil</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->profile->nama_lengkap ?? $user->username) }}&background=198754&color=fff" class="rounded-circle me-3" width="40">
                                <div>
                                    <span class="fw-bold d-block text-dark">{{ $user->profile->nama_lengkap ?? 'Nama Belum Diisi' }}</span>
                                    <small class="text-muted">Username: {{ $user->username }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->profile->nik ?? '-' }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->profile->phone_number ?? '-' }}</td>
                        <td>
                            @if($user->profile)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Lengkap</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Belum Lengkap</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <button class="btn btn-outline-success btn-sm rounded-pill px-3">
                                <i class="bi bi-eye me-1"></i> Detail Akun
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection