@extends('layouts.admin')

@section('title', 'Laporan & Analitik IKM')

@push('styles')
<style>
    /* PERBAIKAN CSS PRINT AGAR GRAFIK AMAN & TIDAK HILANG */
    @media print {
        body { 
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important; 
            background: white !important; 
        }
        @page { margin: 1cm; }
        
        /* Menyembunyikan elemen bawaan layout admin */
        #filterPanel, .sidebar, .navbar, .footer, #cetakPdfBtn { 
            display: none !important; 
        }
        
        /* Memaksa area laporan tetap terlihat utuh */
        #reportResult { 
            display: block !important;
            width: 100% !important;
            position: relative !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
        
        /* Memastikan Canvas Grafik ikut tercetak */
        canvas {
            display: block !important;
            max-width: 100% !important;
        }
    }
    .card { border: none; border-radius: 16px; }
    .stat-card { transition: 0.3s; border-left: 5px solid; border-top: 0; border-right: 0; border-bottom: 0; }
    .kop-surat { display: none; } 
    @media print { .kop-surat { display: flex !important; } }
</style>
@endpush

@section('content')
<div class="container-fluid py-4" style="max-width: 1200px; margin: 0 auto;">
    
    {{-- HEADER MENU --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="fw-bold text-dark mb-1">Laporan & Analitik</h1>
            <p class="text-muted small">Cetak dokumen laporan berkala dan pantau statistik perkembangan IKM.</p>
        </div>
    </div>

    {{-- PANEL PARAMETER FILTER --}}
    <div class="card shadow-sm mb-4 border-0 overflow-hidden" id="filterPanel">
        <div style="height: 5px; background: linear-gradient(90deg, #198754, #20c997);"></div>
        <div class="card-body p-4 bg-white">
            <h5 class="fw-bold mb-3 text-success"><i class="bi bi-sliders me-2"></i>Parameter Laporan</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-2 ms-1">Periode Waktu</label>
                    <select id="periode" class="form-select rounded-pill bg-light border-0 py-2 px-3 shadow-none fw-medium text-secondary">
                        <option value="Bulan Ini">Bulan Ini</option>
                        <option value="Tahun Ini" selected>Tahun Ini</option>
                        <option value="Semua Waktu">Semua Waktu</option>
                        <option value="custom">Rentang Kustom...</option>
                    </select>
                </div>
                <div class="col-md-3 d-none custom-date">
                    <label class="small fw-bold text-muted mb-2 ms-1">Dari Tanggal</label>
                    <input type="date" id="start_date" class="form-control rounded-pill bg-light border-0 py-2 px-3 shadow-none">
                </div>
                <div class="col-md-3 d-none custom-date">
                    <label class="small fw-bold text-muted mb-2 ms-1">Sampai Tanggal</label>
                    <input type="date" id="end_date" class="form-control rounded-pill bg-light border-0 py-2 px-3 shadow-none">
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-2 ms-1">Wilayah Kecamatan</label>
                    <select id="filterKecamatan" class="form-select rounded-pill bg-light border-0 py-2 px-3 shadow-none fw-medium text-secondary">
                        <option value="Semua Kecamatan">Semua Kecamatan</option>
                        @foreach(['Batam Kota','Sekupang','Bengkong','Batu Aji','Batu Ampar','Lubuk Baja','Nongsa','Sei Beduk','Bulang','Galang','Belakang Padang','Sagulung'] as $kec)
                            <option value="{{ $kec }}">{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-2 ms-1">Kategori Usaha</label>
                    <select id="filterKategori" class="form-select rounded-pill bg-light border-0 py-2 px-3 shadow-none fw-medium text-secondary">
                        <option value="Semua Kategori">Semua Kategori</option>
                        <option value="agro">IKM Agro (Pangan)</option>
                        <option value="kimia-farmasi">IKM Kimia & Farmasi</option>
                        <option value="lmea">IKM LMEA (Logam & Elektronika)</option>
                        <option value="tekstil-kerajinan">IKM Tekstil & Kerajinan</option>
                        <option value="aneka">IKM Aneka</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 text-end">
                <button class="btn btn-success px-5 rounded-pill fw-bold" id="buatLaporanBtn" style="background: linear-gradient(45deg, #198754, #20c997); border: none;">
                    <i class="bi bi-graph-up-arrow me-2"></i> Buat Laporan
                </button>
            </div>
        </div>
    </div>

    {{-- AREA HASIL LAPORAN --}}
    <div id="report-area">
        {{-- Pesan Default Sebelum Filter Diisi --}}
        <div class="alert alert-light border shadow-sm text-center py-5 rounded-4 bg-white" id="pesanDefault">
            <i class="bi bi-file-earmark-bar-graph display-3 text-success opacity-25 d-block mb-3"></i>
            <h5 class="text-secondary fw-bold">Silakan atur parameter filter di atas dan klik tombol "Buat Laporan".</h5>
        </div>

        {{-- Konten Utama Hasil Rekap Cetak --}}
        <div id="reportResult" style="display: none;" class="bg-white p-4 rounded-4 shadow-sm border">
            
            {{-- KOP SURAT (Hanya Muncul Saat Print/Cetak PDF) --}}
            <div class="kop-surat align-items-center mb-4 border-bottom border-4 border-dark pb-3">
                <div class="text-start w-100">
                    <h4 class="fw-bold mb-1 text-dark text-center">PEMERINTAH KOTA BATAM</h4>
                    <h5 class="fw-bold mb-1 text-dark text-center">DINAS PERINDUSTRIAN DAN PERDAGANGAN</h5>
                    <p class="small mb-0 text-muted text-center fw-medium">Gedung Bersama Pemko Batam, Batam Centre, Kota Batam. Telp/Fax: (0778) 462341</p>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-success" id="displayPeriode">Laporan Rekapitulasi IKM</h4>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" id="cetakPdfBtn">
                    <i class="bi bi-printer-fill me-2"></i> Cetak / Unduh PDF
                </button>
            </div>

            {{-- MINI WIDGET STATISTIK --}}
            <div class="row g-3 mb-4 text-center">
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-3 border-success bg-light bg-opacity-25 rounded-3">
                        <h2 class="fw-bold text-success mb-1" id="statTotal">0</h2>
                        <span class="text-muted small fw-bold text-uppercase">TOTAL IKM TERVERIFIKASI</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-3 border-primary bg-light bg-opacity-25 rounded-3">
                        <h2 class="fw-bold text-primary mb-1 text-truncate px-2" id="statKategori" style="font-size: 1.4rem; padding-top: 6px; padding-bottom: 5px;">-</h2>
                        <span class="text-muted small fw-bold text-uppercase" id="labelKategori">KATEGORI TERBANYAK</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-3 border-warning bg-light bg-opacity-25 rounded-3">
                        <h2 class="fw-bold text-warning mb-1 text-truncate px-2" id="statKecamatan" style="font-size: 1.4rem; padding-top: 6px; padding-bottom: 5px;">-</h2>
                        <span class="text-muted small fw-bold text-uppercase" id="labelKecamatan">KECAMATAN TERATAS</span>
                    </div>
                </div>
            </div>

            {{-- GRAFIK LINE TREN BULANAN --}}
            <div class="card shadow-sm p-4 mb-4 border rounded-4 bg-white">
                <h6 class="fw-bold mb-3 text-dark text-uppercase small"><i class="bi bi-activity text-success me-2"></i>Tren Pendaftaran Bulanan (Tahun Berjalan)</h6>
                <div style="height: 280px;"><canvas id="lineChart"></canvas></div>
            </div>

            {{-- GRAFIK BAR KATEGORI & PIE WILAYAH KECAMATAN --}}
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card shadow-sm p-4 border rounded-4 bg-white h-100">
                        <h6 class="fw-bold mb-3 text-dark text-uppercase small"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Kategori Usaha IKM</h6>
                        <div style="height: 280px;"><canvas id="barChart"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm p-4 border rounded-4 bg-white h-100">
                        <h6 class="fw-bold mb-3 text-dark text-uppercase small"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Sebaran Wilayah Kecamatan</h6>
                        <div style="height: 280px;"><canvas id="pieChart"></canvas></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let bar, pie, line;

    // Toggle visibilitas kustom rentang tanggal
    document.getElementById('periode').addEventListener('change', function() {
        const isCustom = this.value === 'custom';
        document.querySelectorAll('.custom-date').forEach(el => el.classList.toggle('d-none', !isCustom));
    });

    document.getElementById('buatLaporanBtn').addEventListener('click', function() {
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses Data...';
        this.disabled = true;

        fetch("{{ route('admin.laporan.data') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                periode: document.getElementById('periode').value,
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value,
                kecamatan: document.getElementById('filterKecamatan').value,
                kategori: document.getElementById('filterKategori').value,
            })
        })
        .then(res => res.json())
        .then(res => {
            this.innerHTML = '📈 Buat Laporan';
            this.disabled = false;
            document.getElementById('pesanDefault').style.display = 'none';
            document.getElementById('reportResult').style.display = 'block';

            // Perbarui Widget Angka Statistik
            document.getElementById('statTotal').innerText = res.total;
            document.getElementById('statKategori').innerText = res.topKategori;
            document.getElementById('statKecamatan').innerText = res.topKecamatan;
            document.getElementById('displayPeriode').innerText = "Laporan: " + res.periodeText;

            // Judul Judul Dinamis Atas Kondisi Penapisan
            document.getElementById('labelKategori').innerText = res.isFilteredKategori ? "KATEGORI DIPILIH" : "KATEGORI TERBANYAK";
            document.getElementById('labelKecamatan').innerText = res.isFilteredKecamatan ? "KECAMATAN DIPILIH" : "KECAMATAN TERATAS";

            updateCharts(res.charts);
        })
        .catch(() => {
            this.innerHTML = '📈 Buat Laporan';
            this.disabled = false;
            alert('Terjadi kesalahan saat mengambil atau memproses data laporan.');
        });
    });

    function updateCharts(data) {
        if (bar) bar.destroy(); if (pie) pie.destroy(); if (line) line.destroy();
        
        // PERBAIKAN: Ditambahkan `animation: false` agar grafik langsung terlukis instan tanpa jeda saat diprint
        bar = new Chart(document.getElementById('barChart'), { 
            type: 'bar', 
            data: { 
                labels: ['Agro / Pangan', 'Kimia & Farmasi', 'LMEA', 'Tekstil & Kerajinan', 'Aneka'], 
                datasets: [{ 
                    label: 'Jumlah IKM', 
                    data: [
                        data.agro ?? 0, 
                        data.kimia_farmasi ?? 0, 
                        data.lmea ?? 0, 
                        data.tekstil_kerajinan ?? 0, 
                        data.aneka ?? 0
                    ], 
                    backgroundColor: ['#198754', '#0d6efd', '#6f42c1', '#ffc107', '#0dcaf0'],
                    borderRadius: 6
                }] 
            }, 
            options: { 
                animation: false, // MATIKAN ANIMASI SAAT PRINT
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
                }
            } 
        });

        // Pie Chart (Sebaran Kecamatan Wilayah)
        pie = new Chart(document.getElementById('pieChart'), { 
            type: 'pie', 
            data: { 
                labels: data.kecamatanLabels, 
                datasets: [{ 
                    data: data.kecamatanData, 
                    backgroundColor: ['#198754','#0d6efd','#ffc107','#dc3545','#20c997','#6f42c1','#e83e8c','#fd7e14','#0dcaf0','#6c757d','#343a40','#6610f2'] 
                }] 
            }, 
            options: { 
                animation: false, // MATIKAN ANIMASI SAAT PRINT
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right', labels: { boxWidth: 10, usePointStyle: true } } }
            } 
        });

        // Line Chart (Tren Pertumbuhan Pendaftaran Bulanan)
        line = new Chart(document.getElementById('lineChart'), { 
            type: 'line', 
            data: { 
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'], 
                datasets: [{ 
                    label: 'Pendaftaran IKM', 
                    data: data.trenData, 
                    borderColor: '#198754', 
                    tension: 0.35, 
                    fill: true, 
                    backgroundColor: 'rgba(25, 135, 84, 0.06)',
                    pointBackgroundColor: '#198754'
                }] 
            }, 
            options: { 
                animation: false, // MATIKAN ANIMASI SAAT PRINT
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            } 
        });
    }

    // Fungsi pemicu jendela print
    document.getElementById('cetakPdfBtn').onclick = () => window.print();
});
</script>
@endpush