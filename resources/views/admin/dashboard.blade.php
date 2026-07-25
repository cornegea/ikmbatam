@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item">Admin</li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</nav>

<h3 class="fw-bold text-success mb-1">Dashboard Statistik</h3>
<p class="text-muted mb-4">
    Ringkasan kondisi IKM terkini berdasarkan data yang masuk
</p>

{{-- Statistik Card --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-stat d-flex align-items-center shadow-sm border-0 p-3">
            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-file-earmark-plus fs-2 text-primary"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $totalMenunggu }}</h4>
                <small class="text-muted">Menunggu Verifikasi</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat d-flex align-items-center shadow-sm border-0 p-3">
            <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $totalDisetujui }}</h4>
                <small class="text-muted">Menunggu Validasi Fisik</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat d-flex align-items-center shadow-sm border-0 p-3">
            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-database-check fs-2 text-success"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $totalFinal }}</h4>
                <small class="text-muted">IKM Terverifikasi Final</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat d-flex align-items-center shadow-sm border-0 p-3">
            <div class="bg-secondary bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-people fs-2 text-secondary"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $totalUser }}</h4>
                <small class="text-muted">Total Akun IKM</small>
            </div>
        </div>
    </div>
</div>

{{-- Grafik --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-success">
                    <i class="bi bi-bar-chart-line me-1"></i>
                    Jumlah IKM per Kategori Usaha
                </h6>
            </div>
            <div class="card-body" style="height:300px;">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-success">
                    <i class="bi bi-pie-chart me-1"></i>
                    Sebaran IKM per Kecamatan
                </h6>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center" style="height:300px;">
                <canvas id="chartKecamatan"></canvas>
            </div>
            <div class="card-footer bg-white text-center">
                <small class="text-muted">
                    Berdasarkan alamat usaha yang diinput
                </small>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- STYLE --}}
@push('styles')
<style>
    .card-stat {
        background: #fff;
        border-radius: 12px;
        transition: all .2s ease;
    }
    .card-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1);
    }
</style>
@endpush

{{-- SCRIPT --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ======================================
    // PALET WARNA AMAN (TANPA MERAH)
    // ======================================
    const safeColors = [
        '#198754', // hijau
        '#0d6efd', // biru
        '#20c997', // teal
        '#6f42c1', // ungu
        '#0dcaf0', // cyan
        '#ffc107', // kuning
        '#6610f2', // ungu tua
        '#198754cc', // hijau soft
        '#0d6efdcc', // biru soft
        '#adb5bd', // abu-abu
        '#495057'  // abu-abu gelap
    ];

    function getColors(total) {
        return safeColors.slice(0, total);
    }

    // ======================================
    // BAR CHART KATEGORI
    // ======================================
    const kategoriLabels = @json($kategoriLabels);
    const kategoriValues = @json($kategoriValues);

    new Chart(document.getElementById('chartKategori'), {
        type: 'bar',
        data: {
            labels: kategoriLabels,
            datasets: [{
                label: 'Jumlah IKM',
                data: kategoriValues,
                backgroundColor: getColors(kategoriValues.length),
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // ======================================
    // DOUGHNUT CHART KECAMATAN
    // ======================================
    const kecamatanLabels = @json($kecamatanLabels);
    const kecamatanValues = @json($kecamatanValues);

    new Chart(document.getElementById('chartKecamatan'), {
        type: 'doughnut',
        data: {
            labels: kecamatanLabels,
            datasets: [{
                data: kecamatanValues,
                backgroundColor: getColors(kecamatanValues.length),
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12 }
                }
            }
        }
    });
</script>
@endpush
