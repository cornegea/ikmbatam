@extends('layouts.admin')
@section('title', 'Data Menunggu Validasi Fisik')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Validasi Berkas Fisik</h3>
            <p class="text-muted small mb-0">Daftar IKM yang telah lulus verifikasi online dan menunggu pencocokan berkas fisik di kantor.</p>
        </div>
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm fw-bold">
            <i class="bi bi-person-lines-fill me-1"></i> Antrean Kunjungan
        </span>
    </div>

    {{-- CARD UTAMA --}}
    <div class="card border-0 shadow rounded-4 overflow-hidden">
        {{-- Garis Aksen Gradasi --}}
        <div style="height: 6px; background: linear-gradient(90deg, #ffc107, #198754);"></div>

        {{-- SEARCH BAR --}}
        <div class="card-header border-bottom-0 py-4 px-4" style="background-color: #f8fffb;">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <h6 class="mb-0 fw-bold text-success">Siap Validasi Final</h6>
                    <small class="text-muted">Total <strong>{{ method_exists($submissions, 'total') ? $submissions->total() : $submissions->count() }}</strong> berkas siap diproses di loket kantor.</small>
                </div>
                <div class="col-md-5">
                    <form action="{{ route('admin.dataterverifikasi') }}" method="GET">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border border-success-subtle bg-white">
                            <span class="input-group-text bg-white border-0 text-success pe-1"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-0 py-2 shadow-none" 
                                   placeholder="Cari nama usaha atau pemilik..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-success px-4 fw-bold">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f0fdf4;" class="border-top border-bottom border-success-subtle">
                    <tr>
                        <th class="ps-4 py-3 text-success text-uppercase small fw-bold" style="width: 60px;">No</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Nama Usaha & NIB</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Pemilik & Akun</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Kategori</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Kontak</th>
                        <th class="py-3 text-success text-uppercase small fw-bold">Tgl Lulus Online</th>
                        <th class="text-center py-3 text-success text-uppercase small fw-bold pe-4" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($submissions as $s)
                    @php
                        $d = $s->businessDetail;
                    @endphp
                    <tr class="border-bottom border-light">
                        {{-- NO --}}
                        <td class="ps-4 fw-medium text-muted small">
                            {{ method_exists($submissions, 'currentPage') ? ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration : $loop->iteration }}
                        </td>

                        {{-- NAMA USAHA & NIB --}}
                        <td>
                            <span class="fw-bold text-dark text-uppercase d-block mb-0" style="font-size: 0.85rem;">
                                {{ $d->business_name ?? 'Data Belum Lengkap' }}
                            </span>
                            <span class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-upc-scan me-1"></i>NIB: {{ $d->product_data['nib'][0] ?? $d->nib ?? '-' }}
                            </span>
                        </td>

                        {{-- PEMILIK & AKUN --}}
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">
                                    {{ $d->owner_name ?? 'N/A' }}
                                </span>
                                <a href="{{ route('admin.users.show', $s->user_id) }}" 
                                   class="text-decoration-none d-inline-flex align-items-center" 
                                   style="font-size: 0.75rem;">
                                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-1" 
                                         style="width: 18px; height: 18px;">
                                        <i class="bi bi-person-fill" style="font-size: 0.65rem;"></i>
                                    </div>
                                    <span class="text-success fw-bold">Akun: {{ $s->user->profile->nama_lengkap ?? $s->user->username ?? 'User' }}</span>
                                </a>
                            </div>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="badge bg-light text-secondary border border-secondary border-opacity-25 px-2 py-1 text-uppercase" style="font-size: 0.7rem;">
                                {{ $d->business_category ?? 'Umum' }}
                            </span>
                        </td>

                        {{-- KONTAK --}}
                        <td>
                            <span class="text-dark small fw-bold"><i class="bi bi-whatsapp text-success me-1"></i>{{ $d->contact ?? '-' }}</span>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            <div class="small text-dark">
                                <span class="d-block fw-bold"><i class="bi bi-calendar-check me-1 text-muted"></i>{{ $s->updated_at->format('d/m/Y') }}</span>
                                <span class="text-muted" style="font-size: 0.7rem;">{{ $s->updated_at->format('H:i') }} WIB</span>
                            </div>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                
                                {{-- Tombol Validasi Final Langsung --}}
                                <form action="{{ route('admin.dataterverifikasi.confirm', $s->id) }}" method="POST" 
                                      onsubmit="return confirm('Konfirmasi bahwa berkas fisik cocok dan pengajuan ini DISetujui FINAL?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill fw-bold border-0 shadow-sm">
                                        Konfirmasi
                                    </button>
                                </form>

                                {{-- Tombol Detail (Di sini Admin bisa melakukan Penolakan/Revisi secara interaktif dengan catatan) --}}
                                <a href="{{ route('admin.pengajuan.show', $s->id) }}" 
                                   class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-bold" title="Lihat Detail Form">
                                    Detail
                                </a>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <i class="bi bi-folder2-open display-4 mb-2 text-muted"></i>
                                <h6 class="fw-bold text-muted mb-0">Tidak ada pengajuan yang menunggu validasi fisik.</h6>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- CARD FOOTER & PAGINATION --}}
        <div class="card-footer d-flex justify-content-between align-items-center py-3 border-top-0" style="background-color: #f8fffb;">
            <p class="mb-0 small text-muted fw-bold text-uppercase">
                Total: {{ method_exists($submissions, 'total') ? $submissions->total() : $submissions->count() }} Data Antrean
            </p>
            <div>
                @if(method_exists($submissions, 'links'))
                    {{ $submissions->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection