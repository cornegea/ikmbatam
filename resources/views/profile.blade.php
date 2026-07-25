@extends('partials.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="fw-bold text-success mb-2">Profil Saya</h2>
            <p class="text-muted mb-4">Pastikan data profil Anda sesuai dengan kartu identitas (KTP) untuk mempermudah verifikasi.</p>

            {{-- Alert Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('profile.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                   value="{{ old('nama_lengkap', $user->profile->nama_lengkap ?? '') }}" placeholder="Contoh: Budi Santoso">
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Nomor Induk Kependudukan (NIK)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-id"></i></span>
                                <input type="text" class="form-control bg-light border-start-0" value="{{ $user->profile->nik ?? 'Belum terisi' }}" readonly>
                            </div>
                            <small class="text-muted">NIK terdaftar secara permanen dan tidak dapat diubah secara mandiri.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                            <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" 
                                   value="{{ old('phone_number', $user->profile->phone_number ?? '') }}" placeholder="08xxxx">
                            @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                       value="{{ old('tempat_lahir', $user->profile->tempat_lahir ?? '') }}">
                                @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                       value="{{ old('tanggal_lahir', $user->profile->tanggal_lahir ?? '') }}">
                                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Kelamin</label><br>
                            <div class="form-check form-check-inline mt-1">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="pria" value="Pria" 
                                       {{ old('jenis_kelamin', $user->profile->jenis_kelamin ?? '') == 'Pria' ? 'checked' : '' }}>
                                <label class="form-check-label" for="pria">Pria</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="wanita" value="Wanita"
                                       {{ old('jenis_kelamin', $user->profile->jenis_kelamin ?? '') == 'Wanita' ? 'checked' : '' }}>
                                <label class="form-check-label" for="wanita">Wanita</label>
                            </div>
                            @error('jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Alamat Lengkap (sesuai KTP)</label>
                            <textarea name="alamat_lengkap" class="form-control @error('alamat_lengkap') is-invalid @enderror" 
                                      rows="3" placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan">{{ old('alamat_lengkap', $user->profile->alamat_lengkap ?? '') }}</textarea>
                            @error('alamat_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success py-2 fw-bold rounded-pill shadow-sm">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection