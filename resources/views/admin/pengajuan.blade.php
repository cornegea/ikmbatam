@extends('layouts.admin')
@section('title', 'Verifikasi Pengajuan Baru')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Verifikasi Pengajuan Online</h3>
            <p class="text-muted small mb-0">Periksa kesesuaian berkas digital IKM sebelum mengundang mereka ke kantor.</p>
        </div>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 bg-white shadow-sm py-2 px-4 rounded-pill small border border-success-subtle">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-success fw-bold"><i class="bi bi-house-door-fill me-1"></i>Dashboard</a></li>
                <li class="breadcrumb-item active text-dark fw-medium">Verifikasi Online</li>
            </ol>
        </nav>
    </div>

    {{-- CARD UTAMA --}}
    <div class="card border-0 shadow rounded-4 overflow-hidden">
        {{-- Garis Aksen Gradasi --}}
        <div style="height: 6px; background: linear-gradient(90deg, #198754, #20c997);"></div>

        {{-- SEARCH & FILTER BAR --}}
        <div class="card-header border-bottom-0 py-4 px-4" style="background-color: #f8fffb;">
            <div class="row align-items-center g-3">
                <div class="col-md-6">
                    <h6 class="mb-0 fw-bold text-success">
                        <i class="bi bi-clipboard-check-fill me-2"></i>Antrean Berkas Masuk
                    </h6>
                    <small class="text-muted">Total antrean saat ini: <strong class="text-dark">{{ $submissions->total() ?? 0 }}</strong> berkas.</small>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.pengajuan') }}" method="GET">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border border-success-subtle bg-white">
                            <span class="input-group-text bg-white border-0 ps-3">
                                <i class="bi bi-search text-success"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-0 py-2 shadow-none" 
                                   placeholder="Cari Nama Usaha, NIB, atau Pemilik..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-success px-4 fw-bold">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f0fdf4;" class="border-top border-bottom border-success-subtle">
                    <tr>
                        <th class="ps-4 py-3 text-success text-uppercase small fw-bold" style="width: 50px;">No</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Informasi Bisnis</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Pemilik & Akun</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Kategori</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Kontak</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Waktu Masuk</th>
                        <th class="text-center py-3 text-success text-uppercase small fw-bold pe-4" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($submissions as $s)
                    <tr class="border-bottom border-light">
                        {{-- NO (Menyesuaikan dengan Pagination) --}}
                        <td class="ps-4 fw-medium text-muted small">
                            {{ ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration }}
                        </td>

                        {{-- INFORMASI BISNIS --}}
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-success-subtle rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-building-fill text-success fs-5"></i>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark text-uppercase d-inline-flex align-items-center mb-0" style="font-size: 0.9rem;">
                                        {{ $s->businessDetail->business_name ?? 'Data Belum Lengkap' }}
                                        
                                        {{-- Indikator "BARU" jika pengajuan dikirim hari ini --}}
                                        @if($s->created_at->isToday())
                                            <span class="badge bg-danger ms-2" style="font-size: 0.6rem; padding: 0.2rem 0.4rem;">BARU</span>
                                        @endif
                                    </span>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">NIB: {{ $s->businessDetail->nib ?? '-' }}</small>
                                </div>
                            </div>
                        </td>

                        {{-- PEMILIK & AKUN --}}
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">
                                    <i class="bi bi-person-fill text-primary me-1"></i>
                                    {{ $s->businessDetail->owner_name ?? 'Belum Diisi' }}
                                </span>
                                <a href="{{ route('admin.users.show', $s->user_id) }}" class="text-decoration-none d-flex align-items-center" style="font-size: 0.75rem;">
                                    <i class="bi bi-person-badge text-success me-1"></i>
                                    <span class="text-success fw-bold">Akun: {{ $s->user->profile->nama_lengkap ?? $s->user->username ?? 'User' }}</span>
                                </a>
                            </div>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                {{ strtoupper($s->businessDetail->business_category ?? 'Umum') }}
                            </span>
                        </td>

                        {{-- KONTAK --}}
                        <td>
                            <div class="d-flex align-items-center text-dark">
                                <i class="bi bi-whatsapp text-success me-2"></i>
                                <span class="small fw-bold">{{ $s->businessDetail->contact ?? '-' }}</span>
                            </div>
                        </td>

                        {{-- WAKTU --}}
                        <td>
                            <div class="small text-dark">
                                <div class="fw-bold"><i class="bi bi-calendar3 me-1 text-muted"></i> {{ $s->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-clock me-1"></i> {{ $s->created_at->format('H:i') }} WIB</div>
                            </div>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center pe-4">
                            <a href="{{ route('admin.pengajuan.show', $s->id) }}"
                               class="btn btn-success btn-sm w-100 rounded-pill shadow-sm fw-bold border-2 border-white transition-all">
                                <i class="bi bi-search me-1"></i> Periksa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                <h6 class="fw-bold text-muted">Belum ada pengajuan masuk</h6>
                                <p class="small text-muted mb-0">Silakan periksa kembali nanti.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-footer py-4 border-top-0" style="background-color: #f8fffb;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 small text-muted fw-bold text-uppercase">
                    Menampilkan {{ $submissions->firstItem() ?? 0 }}-{{ $submissions->lastItem() ?? 0 }} dari {{ $submissions->total() ?? 0 }} Data
                </p>
                <div>
                    {{-- Agar Pagination Bootstrap 5 tidak terlihat berantakan --}}
                    {{ $submissions->links() }}
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .transition-all { transition: all 0.3s ease; }
    .btn-success:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(25, 135, 84, 0.2); }
</style>
@endsection