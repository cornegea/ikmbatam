@extends('layouts.admin')
@section('title', 'Profil Pelaku IKM')

@section('content')
<div class="container-fluid">
    {{-- Header & Tombol Kembali --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.pengajuan') }}" class="btn btn-white shadow-sm rounded-circle me-3">
            <i class="bi bi-arrow-left text-success"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-0">Profil Pengguna</h4>
            <p class="text-muted small mb-0">Informasi identitas akun pengirim berkas.</p>
        </div>
    </div>

    <div class="row">
        {{-- Card Foto & Info Singkat --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 mb-4">
                <div class="mb-3">
                    @if($user->profile && $user->profile->foto_profil)
                        <img src="{{ asset('storage/' . $user->profile->foto_profil) }}" class="rounded-circle img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill" style="font-size: 4rem;"></i>
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold mb-1 text-dark">{{ $user->profile->nama_lengkap ?? $user->username }}</h5>
                <p class="badge bg-success-subtle text-success rounded-pill px-3">{{ strtoupper($user->role) }}</p>
                <hr class="my-3 opacity-50">
                <div class="text-start">
                    <div class="mb-2">
                        <small class="text-muted d-block">Username:</small>
                        <span class="fw-bold text-dark">{{ $user->username }}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email Akun:</small>
                        <span class="fw-bold text-dark">{{ $user->email }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Terdaftar Pada:</small>
                        <span class="fw-bold text-dark">{{ $user->created_at->format('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Detail Identitas (KTP) --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-success"><i class="bi bi-card-heading me-2"></i>Data Identitas Sesuai KTP</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="text-muted small d-block mb-1">NIK (Nomor Induk Kependudukan)</label>
                            <h6 class="fw-bold text-dark">{{ $user->profile->nik ?? 'Belum diisi' }}</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block mb-1">Nomor WhatsApp / HP</label>
                            <h6 class="fw-bold text-success">{{ $user->profile->no_hp ?? '-' }}</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block mb-1">Tempat, Tanggal Lahir</label>
                            <h6 class="fw-bold text-dark">
                                {{ $user->profile->tempat_lahir ?? '-' }}, 
                                {{ $user->profile->tanggal_lahir ? \Carbon\Carbon::parse($user->profile->tanggal_lahir)->format('d/m/Y') : '-' }}
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block mb-1">Jenis Kelamin</label>
                            <h6 class="fw-bold text-dark">{{ $user->profile->jenis_kelamin ?? '-' }}</h6>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small d-block mb-1">Alamat Domisili</label>
                            <h6 class="fw-bold text-dark">{{ $user->profile->alamat ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Foto KTP (Jika Ada) --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-success"><i class="bi bi-image me-2"></i>Lampiran KTP</h6>
                </div>
                <div class="card-body p-4 text-center">
                    @if($user->profile && $user->profile->foto_ktp)
                        <img src="{{ asset('storage/' . $user->profile->foto_ktp) }}" class="img-fluid rounded-3 border" style="max-height: 300px;">
                    @else
                        <div class="py-4 bg-light rounded-3 border border-dashed text-muted">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                            <p class="small mb-0">Belum ada lampiran foto KTP yang diunggah.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection