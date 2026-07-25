@extends('layouts.admin')

@section('title', 'Database IKM Final')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8faf9; min-height: 100vh;">
    
    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">Database IKM Final</h1>
            <p class="text-muted small">Data resmi pelaku usaha terverifikasi Kota Batam.</p>
        </div>
        <div>
            <button class="btn btn-success shadow-sm px-4 rounded-pill fw-bold border-0" onclick="exportData()" style="background: linear-gradient(45deg, #198754, #20c997);">
                <i class="bi bi-file-earmark-excel me-2"></i> Ekspor CSV
            </button>
        </div>
    </div>

    {{-- CARD FILTER --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div style="height: 5px; background: linear-gradient(90deg, #198754, #20c997);"></div>
        <div class="card-body p-4 bg-white">
            <form action="{{ route('admin.databaseikm') }}" method="GET" id="filterForm">
                <div class="mb-4">
                    <label class="small fw-bold text-success mb-2 ms-2">Cari Data IKM</label>
                    <div class="input-group shadow-sm rounded-pill overflow-hidden border border-success-subtle p-1">
                        <input type="text" name="search" class="form-control border-0 py-2 ps-4 shadow-none" placeholder="Ketik Nama Usaha, Pemilik, atau NIB..." value="{{ request('search') }}">
                        <button class="btn btn-success px-4 rounded-pill fw-bold" type="submit">
                            <i class="bi bi-search me-2"></i> Cari Data
                        </button>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="small fw-bold text-muted mb-2 ms-2">Wilayah Kecamatan</label>
                        <select name="kecamatan" class="form-select border-light rounded-pill bg-light shadow-none py-2 px-3">
                            <option value="">Semua Kecamatan</option>
                            @foreach(['Batu Aji', 'Batu Ampar', 'Belakang Padang', 'Bengkong', 'Bulang', 'Galang', 'Lubuk Baja', 'Nongsa', 'Sagulung', 'Sei Beduk', 'Sekupang', 'Batam Kota'] as $kec)
                                <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="small fw-bold text-muted mb-2 ms-2">Kategori Usaha</label>
                        <select name="kategori" class="form-select border-light rounded-pill bg-light shadow-none py-2 px-3">
                            <option value="">Semua Kategori</option>
                            <option value="agro" {{ request('kategori') == 'agro' ? 'selected' : '' }}>IKM Agro (Pangan)</option>
                            <option value="kimia-farmasi" {{ request('kategori') == 'kimia-farmasi' ? 'selected' : '' }}>IKM Kimia & Farmasi</option>
                            <option value="lmea" {{ request('kategori') == 'lmea' ? 'selected' : '' }}>IKM LMEA (Logam, Mesin, Elektronika)</option>
                            <option value="tekstil-kerajinan" {{ request('kategori') == 'tekstil-kerajinan' ? 'selected' : '' }}>IKM Tekstil & Kerajinan</option>
                            <option value="aneka" {{ request('kategori') == 'aneka' ? 'selected' : '' }}>IKM Aneka</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-light border rounded-pill w-100 fw-bold py-2 shadow-sm">
                            <i class="bi bi-filter"></i>
                        </button>
                        @if(request()->anyFilled(['search', 'kecamatan', 'kategori']))
                            <a href="{{ route('admin.databaseikm') }}" class="btn btn-outline-danger rounded-pill px-3 py-2">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                {{-- Diikat menggunakan class khusus agar warnanya terkunci sempurna --}}
                <thead class="custom-table-header small text-uppercase fw-bold text-center">
                    <tr>
                        <th class="ps-4 py-3" style="width: 5%">No</th>
                        <th class="py-3" style="width: 15%">NIB</th>
                        <th class="py-3" style="width: 20%">Nama Usaha</th>
                        <th class="py-3" style="width: 15%">Kategori</th>
                        <th class="py-3" style="width: 15%">Kecamatan</th>
                        <th class="py-3" style="width: 15%">Pemilik</th>
                        <th class="py-3" style="width: 10%">Kontak</th>
                        <th class="pe-4 py-3" style="width: 5%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                        @php
                            $d = $s->businessDetail;
                            $addr = $d->address_data ?? [];
                            $products = $d->product_data ?? [];
                            
                            $nib = $products['nib'][0] ?? ($d->nib ?? '-');

                            // Logika Warna Accent Garis Kiri Sesuai Kategori
                            $accentColor = '#6c757d'; 
                            $badgeStyle = 'background-color: #f8f9fa; color: #6c757d; border: 1px solid #6c757d;';
                            
                            if ($d->business_category == 'agro') { 
                                $accentColor = '#198754'; 
                                $badgeStyle = 'background-color: #eefdf5; color: #198754; border: 1px solid #198754;';
                            } elseif ($d->business_category == 'kimia-farmasi') { 
                                $accentColor = '#0d6efd'; 
                                $badgeStyle = 'background-color: #f0f5ff; color: #0d6efd; border: 1px solid #0d6efd;';
                            } elseif ($d->business_category == 'lmea') { 
                                $accentColor = '#6f42c1'; 
                                $badgeStyle = 'background-color: #f3f0ff; color: #6f42c1; border: 1px solid #6f42c1;';
                            } elseif ($d->business_category == 'tekstil-kerajinan') { 
                                $accentColor = '#f59e0b'; 
                                $badgeStyle = 'background-color: #fffbeb; color: #f59e0b; border: 1px solid #f59e0b;';
                            } elseif ($d->business_category == 'aneka') { 
                                $accentColor = '#0dcaf0'; 
                                $badgeStyle = 'background-color: #f0fdfa; color: #0aa2c0; border: 1px solid #0dcaf0;';
                            }
                        @endphp
                        <tr style="border-left: 5px solid {{ $accentColor }};">
                            {{-- DATA NO --}}
                            <td class="ps-4 text-center fw-medium text-muted small">
                                {{ method_exists($submissions, 'currentPage') ? ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration : $loop->iteration }}
                            </td>

                            {{-- NIB --}}
                            <td class="text-center">
                                <span class="fw-bold text-dark" style="font-size: 0.8rem;">{{ $nib }}</span>
                            </td>

                            {{-- NAMA USAHA --}}
                            <td>
                                <span class="fw-bold text-dark text-uppercase d-block mb-0" style="font-size: 0.85rem; letter-spacing: 0.3px;">
                                    {{ $d->business_name ?? '-' }}
                                </span>
                            </td>

                            {{-- KATEGORI --}}
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="font-size: 0.7rem; {{ $badgeStyle }}">
                                    {{ strtoupper($d->business_category ?? 'UMUM') }}
                                </span>
                            </td>

                            {{-- KECAMATAN --}}
                            <td class="text-center">
                                <span class="text-dark small fw-medium">{{ $addr['kecamatan'] ?? '-' }}</span>
                            </td>

                            {{-- PEMILIK --}}
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 25px; height: 25px; border: 1px solid #eee;">
                                        <i class="bi bi-person-fill text-secondary" style="font-size: 0.8rem;"></i>
                                    </div>
                                    <span class="text-dark small fw-bold text-capitalize">{{ $d->owner_name ?? '-' }}</span>
                                </div>
                            </td>

                            {{-- KONTAK --}}
                            <td class="text-center">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $d->contact ?? '') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold shadow-none" style="font-size: 0.7rem;">
                                    Hubungi
                                </a>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center pe-4">
                                <a href="{{ route('admin.pengajuan.show', $s->id) }}?view=database" class="btn btn-sm btn-light border rounded-circle shadow-sm text-success hover-scale" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/green/falling.svg" style="width: 150px;" class="mb-3 opacity-50">
                                <h6 class="fw-bold text-muted">Belum ada data IKM yang terverifikasi final.</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="card-footer bg-white py-3 border-top-0">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 small text-muted fw-bold">TOTAL DATABASE: <span class="text-success fs-6">{{ method_exists($submissions, 'total') ? $submissions->total() : $submissions->count() }}</span> IKM</p>
                <div>{{ method_exists($submissions, 'links') ? $submissions->appends(request()->query())->links() : '' }}</div>
            </div>
        </div>
    </div>
</div>

<style>
    /* PERBAIKAN UTAMA: Mengunci warna header tabel agar tidak ditabrak Bootstrap 5 */
    .custom-table-header th {
        background-color: #198754 !important;
        color: #ffffff !important;
        padding-top: 15px !important;
        padding-bottom: 15px !important;
        border: none !important;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    .table tbody tr:hover {
        background-color: #f0fdf4 !important;
        transform: scale(1.002);
    }
    .hover-scale:hover {
        transform: scale(1.1);
        background-color: #198754 !important;
        color: white !important;
    }
    /* Pagination Styling */
    .pagination { margin-bottom: 0; gap: 4px; }
    .page-link { border: none; border-radius: 8px !important; color: #198754; font-weight: bold; }
    .pagination .active .page-link { background-color: #198754 !important; color: white !important; }
</style>

<script>
    function exportData() {
        const urlParams = new URLSearchParams(window.location.search).toString();
        window.location.href = "{{ route('admin.databaseikm.export') }}?" + urlParams;
    }
</script>
@endsection