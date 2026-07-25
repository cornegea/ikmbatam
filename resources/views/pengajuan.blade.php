@extends('partials.app', ['title' => 'Pengajuan Saya'])

@section('content')
<div class="container-fluid py-4">
    
    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-success mb-1">Pengajuan Saya</h2>
            <p class="text-muted mb-0">Daftar seluruh pengajuan sertifikasi IKM yang Anda buat.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-success shadow-sm px-4 rounded-pill fw-bold">
            <i class="bi bi-plus-circle-fill me-2"></i> Pengajuan Baru
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES DARI SESSION --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div class="fw-bold">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- LOGIKA: PEMBERITAHUAN KUNJUNGAN KANTOR (Hanya muncul jika ada status Disetujui Online) --}}
    @php
        $disetujuiOnline = $submissions->where('status', 'Disetujui Online')->first();
    @endphp

    @if($disetujuiOnline)
        <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4 p-4" style="background-color: #e3f2fd; border-left: 5px solid #0d6efd !important;">
            <div class="d-flex align-items-center">
                <div class="me-4">
                    <i class="bi bi-megaphone-fill text-primary" style="font-size: 2.5rem;"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-primary mb-1">Pemberitahuan Kunjungan Kantor</h5>
                    <p class="text-dark mb-2">Selamat! Pengajuan Anda untuk usaha <strong>"{{ $disetujuiOnline->businessDetail?->business_name ?? 'Anda' }}"</strong> telah disetujui secara online.</p>
                    <p class="small text-dark mb-2">
                        <i class="bi bi-info-circle-fill me-1"></i> Silakan datang ke <strong>Kantor Disperindag Batam</strong> pada hari kerja (Senin-Jumat, 09:00-15:00 WIB) untuk validasi berkas fisik dan membawa sampel produk/dokumen asli Anda.
                    </p>
                    <hr class="border-primary opacity-25">
                    <p class="small text-dark mb-0">
                        <i class="bi bi-telephone-fill me-1"></i> Jika memiliki kendala atau pertanyaan terkait jadwal kedatangan, silakan hubungi bagian pelayanan IKM kami:<br>
                        <strong>Raja Syafira (WA/Telp: 0823883838320)</strong>
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- KONTEN UTAMA --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="px-4 py-3 bg-success text-white fw-bold">
            <i class="bi bi-list-ul me-2"></i> Daftar Riwayat Pengajuan
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 text-secondary small fw-bold text-uppercase py-3">#</th>
                            <th class="text-secondary small fw-bold text-uppercase py-3">Nama Usaha & NIB</th>
                            <th class="text-secondary small fw-bold text-uppercase py-3">Kategori</th>
                            <th class="text-secondary small fw-bold text-uppercase py-3">Tanggal Pengajuan</th>
                            <th class="text-secondary small fw-bold text-uppercase py-3">Status Verifikasi</th>
                            <th class="pe-4 text-center text-secondary small fw-bold text-uppercase py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($submissions as $submission)
                            
                            {{-- LOGIKA EKSTRAK NIB DARI JSON --}}
                            @php
                                $nibTampil = '-';
                                $productData = $submission->businessDetail?->product_data ?? [];
                                
                                // Memastikan format JSON dikonversi jadi array dan mengambil input NIB yang tidak kosong
                                if(is_array($productData) && isset($productData['nib'])) {
                                    $nibs = array_filter((array) $productData['nib']);
                                    if(!empty($nibs)) {
                                        $nibTampil = implode(', ', $nibs); // Gabungkan jika ada lebih dari 1 produk dengan NIB
                                    }
                                }
                            @endphp

                            {{-- BARIS DATA UTAMA --}}
                            <tr>
                                <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                
                                <td>
                                    <div class="fw-bold text-dark fs-6">{{ $submission->businessDetail->business_name ?? 'Data Belum Lengkap' }}</div>
                                    <div class="small text-muted mt-1"><i class="bi bi-upc-scan me-1"></i>NIB: <span class="fw-semibold">{{ $nibTampil }}</span></div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-success px-3 py-2 rounded-pill border border-success border-opacity-25 shadow-sm">
                                        <i class="bi bi-tag-fill me-1"></i> {{ strtoupper($submission->businessDetail->business_category ?? 'UMUM') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="small fw-bold text-dark"><i class="bi bi-calendar-event me-1"></i>{{ $submission->created_at->format('d M Y') }}</div>
                                    <div class="small text-muted mt-1"><i class="bi bi-clock me-1"></i>{{ $submission->created_at->format('H:i') }} WIB</div>
                                </td>

                                <td>
                                    @php
                                        $status = $submission->status;
                                        $badgeInfo = match($status) {
                                            'Menunggu Verifikasi', 'Diproses' => ['bg' => 'bg-warning', 'text' => 'text-dark', 'icon' => 'bi-hourglass-split'],
                                            'Disetujui Online' => ['bg' => 'bg-info', 'text' => 'text-dark', 'icon' => 'bi-laptop'],
                                            'Tervalidasi Final' => ['bg' => 'bg-success', 'text' => 'text-white', 'icon' => 'bi-check-circle-fill'],
                                            'Perlu Perbaikan' => ['bg' => 'bg-danger', 'text' => 'text-white', 'icon' => 'bi-exclamation-triangle-fill'],
                                            'Ditolak' => ['bg' => 'bg-dark', 'text' => 'text-white', 'icon' => 'bi-x-circle-fill'],
                                            default => ['bg' => 'bg-secondary', 'text' => 'text-white', 'icon' => 'bi-info-circle-fill']
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeInfo['bg'] }} {{ $badgeInfo['text'] }} px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="min-width: 140px; font-size: 0.85rem;">
                                        <i class="bi {{ $badgeInfo['icon'] }} me-2"></i> {{ $status }}
                                    </span>
                                </td>

                                <td class="text-center pe-4">
                                    @if ($status == 'Perlu Perbaikan')
                                        <a href="{{ route('pengajuan.edit', $submission->id) }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm fw-bold">
                                            <i class="bi bi-pencil-square me-1"></i> Perbaiki
                                        </a>
                                    @else
                                        <a href="{{ route('pengajuan.show', $submission->id) }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            {{-- BARIS TAMBAHAN: KHUSUS JIKA ADA REVISI --}}
                            @if ($status == 'Perlu Perbaikan' && $submission->notes)
                                <tr class="bg-light">
                                    <td colspan="6" class="ps-4 py-3 border-0">
                                        <div class="alert alert-danger border-danger border-opacity-25 mb-0 py-2 px-3 rounded-3 d-flex align-items-start shadow-sm">
                                            <i class="bi bi-chat-left-text-fill me-3 mt-1 fs-5 text-danger"></i>
                                            <div>
                                                <strong class="d-block text-danger">Instruksi Perbaikan dari Admin Disperindag:</strong>
                                                <span class="fst-italic text-dark">"{{ $submission->notes }}"</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif

                        @empty
                            {{-- TAMPILAN JIKA BELUM ADA DATA SAMA SEKALI --}}
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center opacity-75">
                                        <i class="bi bi-folder-x text-muted mb-3" style="font-size: 4rem;"></i>
                                        <h5 class="fw-bold text-muted">Belum Ada Riwayat Pengajuan</h5>
                                        <p class="text-muted small mb-4">Anda belum pernah membuat pengajuan IKM. Klik tombol di bawah untuk mulai mendaftar.</p>
                                        <a href="{{ route('dashboard') }}" class="btn btn-success rounded-pill px-5 shadow-sm fw-bold">
                                            Buat Pengajuan Baru
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection