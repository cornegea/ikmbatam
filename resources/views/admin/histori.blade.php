@extends('layouts.admin')

@section('title', 'Histori Pengajuan')

@section('content')
<div class="container-fluid py-4">
    
    {{-- Header dengan Fitur Clear All --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">Histori Semua Pengajuan</h1>
            <p class="text-muted small">Pantau dan kelola seluruh riwayat pendaftaran IKM di sistem.</p>
        </div>
        @if(method_exists($submissions, 'total') ? $submissions->total() > 0 : $submissions->count() > 0)
        <form action="{{ route('admin.histori.clear') }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus SELURUH data histori? Tindakan ini permanen.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger shadow-sm px-4 rounded-pill fw-bold">
                <i class="bi bi-trash3-fill me-1"></i> Bersihkan Semua Histori
            </button>
        </form>
        @endif
    </div>

    {{-- Card Filter --}}
    <div class="card shadow-sm mb-4 border-0 rounded-4 overflow-hidden">
        <div style="height: 4px; background: linear-gradient(90deg, #198754, #20c997);"></div>
        <div class="card-body bg-light p-4">
            <form action="{{ route('admin.histori') }}" method="GET">
                <div class="row g-3">
                    {{-- Input Pencarian --}}
                    <div class="col-12">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                            <span class="input-group-text bg-white border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-0 py-2 shadow-none" placeholder="Cari ID Pengajuan, Nama Usaha, atau Nama Pemilik..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Filter Status --}}
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1 ms-2">Status Pengajuan</label>
                        <select name="status" class="form-select border-0 shadow-sm rounded-pill py-2 px-3">
                            <option value="Semua Status">Semua Status</option>
                            @php
                                $statuses = ['Menunggu Verifikasi', 'Disetujui Online', 'Terverifikasi Kantor', 'Perlu Perbaikan', 'Ditolak'];
                            @endphp
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1 ms-2">Kategori Usaha</label>
                        <select name="kategori" class="form-select border-0 shadow-sm rounded-pill py-2 px-3">
                            <option value="">Semua Kategori</option>
                            {{-- DISINKRONKAN: Sesuai dengan value input form pendaftaran murni --}}
                            <option value="agro" {{ request('kategori') == 'agro' ? 'selected' : '' }}>IKM Agro (Pangan)</option>
                            <option value="kimia-farmasi" {{ request('kategori') == 'kimia-farmasi' ? 'selected' : '' }}>IKM Kimia & Farmasi</option>
                            <option value="lmea" {{ request('kategori') == 'lmea' ? 'selected' : '' }}>IKM LMEA (Logam, Mesin, Elektronika)</option>
                            <option value="tekstil-kerajinan" {{ request('kategori') == 'tekstil-kerajinan' ? 'selected' : '' }}>IKM Tekstil & Kerajinan</option>
                            <option value="aneka" {{ request('kategori') == 'aneka' ? 'selected' : '' }}>IKM Aneka</option>
                        </select>
                    </div>

                    {{-- Filter Tanggal --}}
                    <div class="col-md-2">
                        <label class="small fw-bold text-muted mb-1 ms-2">Mulai Dari</label>
                        <input type="date" name="start_date" class="form-control border-0 shadow-sm rounded-pill py-2 px-3" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="small fw-bold text-muted mb-1 ms-2">Sampai Dengan</label>
                        <input type="date" name="end_date" class="form-control border-0 shadow-sm rounded-pill py-2 px-3" value="{{ request('end_date') }}">
                    </div>

                    {{-- Tombol Filter --}}
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm py-2">
                            <i class="bi bi-filter me-1"></i> Filter
                        </button>
                        @if(request()->anyFilled(['search', 'status', 'kategori', 'start_date', 'end_date']))
                            <a href="{{ route('admin.histori') }}" class="btn btn-light border shadow-sm rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-arrow-clockwise text-danger"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Histori --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-success"></i>Data Log Pengajuan</h6>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                {{-- SINKRON: Header menggunakan class pengunci warna hijau pekat (#198754) --}}
                <thead class="custom-table-header small text-uppercase fw-bold text-center">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th class="text-start">Info Bisnis</th>
                        <th>Pemilik</th>
                        <th>Tanggal Masuk</th>
                        <th>Status Akhir</th>
                        <th class="text-center pe-4" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                        <tr>
                            <td class="ps-4 text-center fw-bold text-primary">#{{ str_pad($s->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <span class="fw-bold d-block text-dark text-uppercase" style="font-size: 0.85rem;">{{ $s->businessDetail->business_name ?? 'Data Belum Lengkap' }}</span>
                                <small class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size: 0.65rem;">{{ strtoupper($s->businessDetail->business_category ?? 'Umum') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 25px; border: 1px solid #eee;">
                                        <i class="bi bi-person-fill text-secondary" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <span class="small text-dark fw-medium">{{ $s->businessDetail->owner_name ?? ($s->user->profile->nama_lengkap ?? '-') }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="text-dark small fw-medium"><i class="bi bi-calendar3 me-1 text-muted"></i>{{ $s->created_at->format('d/m/Y') }}</span>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $s->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td class="text-center">
                                @php
                                    $badge = match($s->status) {
                                        'Terverifikasi Kantor', 'Tervalidasi Final' => 'bg-success',
                                        'Disetujui Online' => 'bg-info text-dark',
                                        'Perlu Perbaikan' => 'bg-warning text-dark',
                                        'Ditolak' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badge }} rounded-pill px-3 py-1 small fw-bold">{{ $s->status }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group rounded-pill overflow-hidden shadow-sm border bg-white">
                                    <a href="{{ route('admin.pengajuan.show', $s->id) }}" class="btn btn-light btn-sm px-3 border-end text-primary" title="Lihat Detail">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <form action="{{ route('admin.histori.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus baris histori ini dari log?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm px-3 text-danger" title="Hapus Permanen">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted opacity-70">
                                    <i class="bi bi-folder-x display-4 d-block mb-3 text-warning"></i>
                                    <h5 class="fw-bold">Tidak Ada Riwayat Log</h5>
                                    <p class="small mb-0">Belum ada data pengajuan yang tersimpan atau cocok dengan filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer & Pagination --}}
        <div class="card-footer bg-white py-3 border-0 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 small text-muted fw-medium">
                    Menampilkan <strong>{{ method_exists($submissions, 'firstItem') ? $submissions->firstItem() : 0 }}</strong> sampai <strong>{{ method_exists($submissions, 'lastItem') ? $submissions->lastItem() : 0 }}</strong> dari <strong>{{ method_exists($submissions, 'total') ? $submissions->total() : $submissions->count() }}</strong> log histori.
                </p>
                <div>
                    @if(method_exists($submissions, 'links'))
                        {{ $submissions->withQueryString()->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS Khusus Pengunci Warna Header Tabel */
    .custom-table-header th {
        background-color: #198754 !important;
        color: #ffffff !important;
        padding-top: 15px !important;
        padding-bottom: 15px !important;
        border: none !important;
        vertical-align: middle;
    }
    .table tbody tr {
        transition: all 0.2s ease;
    }
    .table tbody tr:hover {
        background-color: #f8fffb !important;
    }
</style>
@endsection