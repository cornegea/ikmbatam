@extends('partials.app')

@section('page_title', 'Dashboard IKM')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- =============================================== --}}
    {{-- 1. KOTAK PROGRESS BERWARNA BIRU PRIMARY         --}}
    {{-- =============================================== --}}
    <div class="p-4 rounded-4 shadow-sm border-0 mb-4 text-white" style="background: linear-gradient(135deg, #2f5081 0%, #1d57ae 100%);">
        
        {{-- Konten Halaman Dinamis (Welcome Text) --}}
        @if (isset($progressPercent) && $progressPercent == 100)
            <h2 class="fw-bold text-white"><i class="bi bi-emoji-smile me-2"></i>Selamat Datang Kembali!</h2>
            <p class="text-white-50">Semua langkah pendaftaran Anda telah selesai. Anda bisa mengajukan pendaftaran IKM baru di bawah ini.</p>
        @elseif (isset($progressPercent) && $progressPercent >= 66)
            <h2 class="fw-bold text-white"><i class="bi bi-check2-circle me-2"></i>Satu Langkah Lagi!</h2>
            <p class="text-white-50">Profil Anda sudah lengkap. Silakan pilih kategori usaha untuk melanjutkan proses pendaftaran IKM Anda.</p>
        @else
            <h2 class="fw-bold text-white"><i class="bi bi-hand-wave me-2"></i>Selamat Datang!</h2>
            <p class="text-white-50">Untuk memulai pendaftaran, silakan lengkapi data profil pribadi Anda terlebih dahulu.</p>
        @endif

        <div class="mt-4">
            <div class="d-flex justify-content-between mb-1">
                <label class="fw-bold text-white">Progress Pendaftaran:</label>
                <span class="fw-bold text-white">{{ $progressText ?? 'Memuat...' }}</span>
            </div>
            
            {{-- Latar belakang jalur (track) dibuat transparan --}}
            <div class="progress rounded-pill shadow-sm" style="height: 20px; background-color: rgba(255, 255, 255, 0.2);">
                
                {{-- Menggunakan class custom-white-stripes --}}
                <div class="progress-bar progress-bar-striped custom-white-stripes {{ ($progressPercent ?? 33) < 100 ? 'progress-bar-animated' : '' }}" 
                     role="progressbar" 
                     style="width: {{ $progressPercent ?? 33 }}%; box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);" 
                     aria-valuenow="{{ $progressPercent ?? 33 }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    <span class="fw-bold text-primary">{{ $progressPercent ?? 33 }}%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- =============================================== --}}
    {{-- 2. STATUS PENGAJUAN (Hanya muncul jika ada data) --}}
    {{-- =============================================== --}}
    {{-- Pastikan variabel $pengajuanSaya atau $totalPengajuan dikirim dari Controller --}}
    @php
        // Anggap $totalPengajuan dikirim dari Controller. Jika tidak ada, default ke 0.
        $jumlahPengajuan = $totalPengajuan ?? 0; 
    @endphp

    @if($jumlahPengajuan > 0)
        <div class="row mb-4 fade-in">
            <div class="col-12">
                <div class="alert border-0 shadow-sm d-flex justify-content-between align-items-center bg-white rounded-4" style="border-left: 5px solid #10b981 !important;">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-info-circle-fill text-success fs-1"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Status Pengajuan Anda</h6>
                            <p class="mb-0 text-muted small">Anda memiliki <strong>{{ $jumlahPengajuan }}</strong> pengajuan usaha yang terdaftar di sistem. Pantau perkembangan statusnya di menu Pengajuan Saya.</p>
                        </div>
                    </div>
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-success btn-sm rounded-pill fw-bold px-4 shadow-sm">
                        Cek Status <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- =============================================== --}}
    {{-- 3. AREA 5 KARTU KATEGORI PASTEL                 --}}
    {{-- =============================================== --}}
    {{-- Judul dinamis berdasarkan kepemilikan pengajuan --}}
    <h5 class="fw-bold mb-3 mt-4">
        <i class="bi bi-grid-fill me-2 text-primary"></i>
        {{ $jumlahPengajuan > 0 ? 'Daftarkan Usaha IKM Lainnya' : 'Pilih Kategori Usaha IKM Anda' }}
    </h5>
    
    @php
        $isProfileComplete = (isset($progressPercent) && $progressPercent >= 66);
        $linkClass = $isProfileComplete ? 'text-decoration-none text-dark category-link' : 'text-decoration-none text-muted disabled-link';
    @endphp

    <div class="row justify-content-center g-4 mb-5 fade-in">
        
        <div class="col-md-4">
            <a href="{{ $isProfileComplete ? route('form.show', ['kategori' => 'agro']) : '#' }}" class="{{ $linkClass }}" {!! !$isProfileComplete ? 'onclick="event.preventDefault(); showProfileWarning();"' : '' !!}>
                <div class="card text-center shadow-sm border-0 category-card h-100 rounded-4 transition-hover {{ !$isProfileComplete ? 'bg-light opacity-75' : 'card-agro' }}">
                    <div class="card-body p-4">
                        <div class="display-4 mb-3">🌾</div>
                        <h5 class="fw-bold">IKM AGRO</h5>
                        <p class="text-muted small mb-0">Pangan, makanan olahan, minuman, hasil pertanian & laut.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ $isProfileComplete ? route('form.show', ['kategori' => 'kimia-farmasi']) : '#' }}" class="{{ $linkClass }}" {!! !$isProfileComplete ? 'onclick="event.preventDefault(); showProfileWarning();"' : '' !!}>
                <div class="card text-center shadow-sm border-0 category-card h-100 rounded-4 transition-hover {{ !$isProfileComplete ? 'bg-light opacity-75' : 'card-kimia' }}">
                    <div class="card-body p-4">
                        <div class="display-4 mb-3">🧪</div>
                        <h5 class="fw-bold">KIMIA & FARMASI</h5>
                        <p class="text-muted small mb-0">Kosmetik, sabun, obat tradisional, dan produk kimia lainnya.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ $isProfileComplete ? route('form.show', ['kategori' => 'lmea']) : '#' }}" class="{{ $linkClass }}" {!! !$isProfileComplete ? 'onclick="event.preventDefault(); showProfileWarning();"' : '' !!}>
                <div class="card text-center shadow-sm border-0 category-card h-100 rounded-4 transition-hover {{ !$isProfileComplete ? 'bg-light opacity-75' : 'card-lmea' }}">
                    <div class="card-body p-4">
                        <div class="display-4 mb-3">⚙️</div>
                        <h5 class="fw-bold">L M E A</h5>
                        <p class="text-muted small mb-0">Logam, Mesin, Elektronika, dan Alat Transportasi (Bengkel/Sparepart).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ $isProfileComplete ? route('form.show', ['kategori' => 'tekstil-kerajinan']) : '#' }}" class="{{ $linkClass }}" {!! !$isProfileComplete ? 'onclick="event.preventDefault(); showProfileWarning();"' : '' !!}>
                <div class="card text-center shadow-sm border-0 category-card h-100 rounded-4 transition-hover {{ !$isProfileComplete ? 'bg-light opacity-75' : 'card-tekstil' }}">
                    <div class="card-body p-4">
                        <div class="display-4 mb-3">🧵</div>
                        <h5 class="fw-bold">TEKSTIL & KERAJINAN</h5>
                        <p class="text-muted small mb-0">Konveksi pakaian, batik, tenun, tas, sepatu, dan kriya/seni.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ $isProfileComplete ? route('form.show', ['kategori' => 'aneka']) : '#' }}" class="{{ $linkClass }}" {!! !$isProfileComplete ? 'onclick="event.preventDefault(); showProfileWarning();"' : '' !!}>
                <div class="card text-center shadow-sm border-0 category-card h-100 rounded-4 transition-hover {{ !$isProfileComplete ? 'bg-light opacity-75' : 'card-aneka' }}">
                    <div class="card-body p-4">
                        <div class="display-4 mb-3">📦</div>
                        <h5 class="fw-bold">IKM ANEKA</h5>
                        <p class="text-muted small mb-0">Furniture, percetakan, mainan anak, souvenir, dan multisektor lainnya.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- Memanggil Pop-Up Profil --}}
    @include('modal-profil')

@endsection

{{-- Pindahkan CSS ke luar @push agar dijamin terbaca oleh browser --}}
<style>
    /* ========================================================= */
    /* Warna Pastel Cerah (Vibrant) Khusus Kartu Kategori        */
    /* ========================================================= */
    .card-agro    { background-color: #c2f0c2 !important; } /* Hijau Mint Terang */
    .card-kimia   { background-color: #cce0ff !important; } /* Biru Langit Terang */
    .card-lmea    { background-color: #e6ccff !important; } /* Ungu Lavender Terang */
    .card-tekstil { background-color: #ffccd9 !important; } /* Merah Muda Terang */
    .card-aneka   { background-color: #ffe6cc !important; } /* Oranye/Kuning Terang */

    /* Animasi Hover Tetap Sama */
    .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 2px solid transparent !important;
    }
    
    .category-link:hover .transition-hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2) !important;
        border: 2px solid #10b981 !important;
        cursor: pointer;
    }
    
    .disabled-link {
        cursor: not-allowed;
    }
    /* ========================================================= */
    /* PROGRESS BAR PUTIH DENGAN GARIS PUTUS-PUTUS               */
    /* ========================================================= */
    .custom-white-stripes {
        background-color: #ffffff !important;
        /* Garis putus-putus menggunakan warna biru sangat muda (transparan 15%) */
        background-image: linear-gradient(45deg, rgba(13, 110, 253, 0.15) 25%, transparent 25%, transparent 50%, rgba(13, 110, 253, 0.15) 50%, rgba(13, 110, 253, 0.15) 75%, transparent 75%, transparent) !important;
    }
</style>

<script>
    function showProfileWarning() {
        alert('Mohon lengkapi data profil Anda terlebih dahulu sebelum memilih kategori usaha IKM.');
    }
</script>