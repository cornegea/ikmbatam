@extends('partials.app', ['title' => 'Detail Pengajuan IKM'])

@section('content')
<div class="container pb-5">
    
    {{-- Header & Aksi --}}
    <div class="d-flex justify-content-between align-items-end mb-4 mt-3 no-print border-bottom pb-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Laporan Detail Profil IKM</h3>
            <div class="text-muted small">
                <i class="bi bi-upc-scan me-1"></i> ID Pengajuan: <span class="fw-bold text-success">#{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}</span>
                <span class="mx-2">|</span>
                <i class="bi bi-calendar-event me-1"></i> Tanggal: {{ $submission->created_at->format('d F Y') }}
            </div>
        </div>
        <div class="btn-group shadow-sm">
            <a href="{{ route('pengajuan.index') }}" class="btn btn-white border border-secondary text-dark px-4 fw-semibold">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <button onclick="window.print()" class="btn btn-success px-4 fw-bold">
                <i class="bi bi-printer-fill me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>

    @php 
        $d = $submission->businessDetail; 
        $addr  = $d->address_data ?? []; 
        $tk    = $d->employee_data ?? []; 
        $kube  = $d->kube_data ?? [];
        $prod  = $d->product_data ?? []; 
        $mat   = $d->material_data ?? [];
        $equip = $d->equipment_data ?? []; 
        $hist  = $d->history_data ?? []; 
        $hki   = $d->hki_data ?? [];
    @endphp

    {{-- ====================================================== --}}
    {{-- SECTION I: IDENTITAS & DATA UMUM --}}
    {{-- ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom border-success border-opacity-25 py-3 px-4">
            <h6 class="mb-0 fw-bold text-success text-uppercase tracking-wide"><i class="bi bi-building me-2"></i>I. Identitas & Data Umum (Poin 1 - 13)</h6>
        </div>
        <div class="card-body p-4">
            
            <div class="row g-4">
                {{-- Kolom Kiri: Profil Utama --}}
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr><td class="text-muted w-40 pb-2">1. Bentuk Usaha</td><td class="fw-bold pb-2">: {{ $d->bentuk_usaha ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">2. Nama Perusahaan</td><td class="fw-bold text-dark fs-6 pb-2">: {{ $d->business_name ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">3. Nama Pemilik</td><td class="fw-bold pb-2">: {{ $d->owner_name ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">4. Jenis Kelamin</td><td class="fw-bold pb-2">: {{ $d->gender ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">5. Pendidikan Terakhir</td><td class="fw-bold pb-2">: {{ $d->education ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">11. Tahun Berdiri</td><td class="fw-bold pb-2">: {{ $d->established_year ?? '-' }}</td></tr>
                            <tr><td class="text-muted">12. Nilai Investasi</td><td class="fw-bold text-success">: Rp {{ number_format($d->investment_value ?? 0, 0, ',', '.') }}</td></tr>
                        </tbody>
                    </table>
                </div>

                {{-- Kolom Kanan: Kontak & Alamat --}}
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr><td class="text-muted w-30 pb-2">6. No. Kontak (WA)</td><td class="fw-bold pb-2">: {{ $d->contact ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">7. Email</td><td class="fw-bold pb-2">: {{ $d->email ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">8. Website/Sosmed</td><td class="fw-bold pb-2">: {{ $d->website ?? '-' }}</td></tr>
                            <tr>
                                <td class="text-muted pb-2 align-top">9. Alamat Lengkap</td>
                                <td class="fw-bold pb-2">
                                    : {{ $addr['jalan'] ?? '-' }}<br>
                                    &nbsp; Kel. {{ $addr['kelurahan'] ?? '-' }}, Kec. {{ $addr['kecamatan'] ?? '-' }}<br>
                                    &nbsp; Kota {{ $addr['kota'] ?? 'Batam' }}
                                </td>
                            </tr>
                            <tr><td class="text-muted pb-2">Telp/Fax Kantor</td><td class="fw-bold pb-2">: {{ $addr['telp_fax'] ?? '-' }}</td></tr>
                            <tr><td class="text-muted pb-2">Titik Koordinat</td><td class="fw-bold pb-2">: {{ $addr['koordinat'] ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <hr class="my-4 border-secondary border-opacity-25">

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-people-fill text-muted fs-4 me-3"></i>
                        <div>
                            <span class="text-muted small fw-bold d-block">10. JUMLAH TENAGA KERJA</span>
                            <span class="fw-bold text-dark fs-6">Laki-laki: {{ $tk['l'] ?? 0 }} | Perempuan: {{ $tk['p'] ?? 0 }} | Total: <span class="text-success">{{ $tk['total'] ?? 0 }} Orang</span></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-diagram-3-fill text-muted fs-4 me-3"></i>
                        <div>
                            <span class="text-muted small fw-bold d-block">13. DATA KELOMPOK (KUBE)</span>
                            <span class="fw-bold text-dark fs-6">
                                @if(isset($kube['is_kube']) && $kube['is_kube'] == 'Ya')
                                    Tergabung di KUBE: {{ $kube['nama'] ?? '-' }} (Reg: {{ $kube['noreg'] ?? '-' }})
                                @else
                                    Tidak tergabung dalam KUBE
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- SECTION II: PRODUK, IZIN & BAHAN BAKU --}}
    {{-- ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom border-success border-opacity-25 py-3 px-4">
            <h6 class="mb-0 fw-bold text-success text-uppercase tracking-wide"><i class="bi bi-box-seam me-2"></i>II. Produk, Izin & Bahan Baku (Poin 14 - 16)</h6>
        </div>
        <div class="card-body p-4">
            
            <h6 class="fw-bold mb-3 text-dark">14. Daftar Produk & Legalitas Izin</h6>
            <div class="table-responsive border rounded-3 mb-4">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light text-secondary small">
                        <tr><th>Nama Produk</th><th>Jumlah / Satuan</th><th>Nilai Produksi</th><th>NIB</th><th>PIRT</th><th>No. Halal</th></tr>
                    </thead>
                    <tbody>
                        @forelse($prod['nama'] ?? [] as $i => $n) 
                            @if($n)
                            <tr>
                                <td class="fw-bold text-start ps-3">{{ $n }}</td>
                                <td>{{ $prod['jml'][$i] ?? 0 }} {{ $prod['sat'][$i] ?? '-' }}</td>
                                <td>Rp {{ number_format($prod['nilai'][$i] ?? 0, 0, ',', '.') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $prod['nib'][$i] ?? '-' }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $prod['pirt'][$i] ?? '-' }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $prod['halal'][$i] ?? '-' }}</span></td>
                            </tr>
                            @endif
                        @empty
                            <tr><td colspan="6" class="text-muted py-3">Tidak ada data produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">15. Rincian Penjualan Perbulan</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-center">
                                <tr><th class="text-start ps-3">Produk</th><th>Tujuan Pemasaran</th><th>Jumlah</th><th>Harga</th></tr>
                            </thead>
                            <tbody>
                                @forelse($mat['j_nama'] ?? [] as $i => $jn) 
                                    @if($jn)
                                    <tr class="text-center">
                                        <td class="text-start ps-3 fw-bold">{{ $jn }}</td>
                                        <td>{{ $mat['j_tuj'][$i] ?? '-' }}</td>
                                        <td>{{ $mat['j_jml'][$i] ?? 0 }} {{ $mat['j_sat'][$i] ?? '' }}</td>
                                        <td>Rp {{ number_format($mat['j_hrg'][$i] ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data penjualan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">16. Konsumsi dan Kebutuhan Bahan Baku</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-center">
                                <tr><th class="text-start ps-3">Nama Bahan</th><th>Produk</th><th>Konsumsi</th><th>Asal Daerah</th></tr>
                            </thead>
                            <tbody>
                                @forelse($mat['b_nama'] ?? [] as $i => $bn) 
                                    @if($bn)
                                    <tr class="text-center">
                                        <td class="text-start ps-3 fw-bold">{{ $bn }}</td>
                                        <td class="small">{{ $mat['b_prod_nama'][$i] ?? '-' }}</td>
                                        <td>{{ $mat['b_kons'][$i] ?? 0 }} {{ $mat['b_sat'][$i] ?? '' }}</td>
                                        <td>{{ $mat['b_asal'][$i] ?? '-' }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data bahan baku.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- SECTION III: OPERASIONAL & PERALATAN --}}
    {{-- ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom border-success border-opacity-25 py-3 px-4">
            <h6 class="mb-0 fw-bold text-success text-uppercase tracking-wide"><i class="bi bi-gear-wide-connected me-2"></i>III. Mesin, Alat & Operasional (Poin 17 - 18)</h6>
        </div>
        <div class="card-body p-4">

            <div class="row g-4">
                <div class="col-md-5">
                    <h6 class="fw-bold mb-3 text-dark">17. Konsumsi Bahan Bakar / Listrik</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="table-light text-secondary small">
                                <tr><th class="text-start ps-3">Bahan Bakar</th><th>Jumlah</th><th>Perkiraan Harga</th></tr>
                            </thead>
                            <tbody>
                                @forelse($equip['bb_nama'] ?? [] as $i => $bbn) 
                                    @if($bbn)
                                    <tr>
                                        <td class="text-start ps-3 fw-bold">{{ $bbn }}</td>
                                        <td>{{ $equip['bb_jml'][$i] ?? 0 }} {{ $equip['bb_sat'][$i] ?? '' }}</td>
                                        <td>Rp {{ number_format($equip['bb_hrg'][$i] ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="3" class="text-muted py-3">Tidak ada data bahan bakar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-7">
                    <h6 class="fw-bold mb-3 text-dark">18. Peralatan & Mesin Produksi</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="table-light text-secondary small">
                                <tr><th class="text-start ps-3">Nama Mesin/Alat</th><th>Kapasitas</th><th>Unit</th><th>Perolehan</th></tr>
                            </thead>
                            <tbody>
                                @forelse($equip['m_nama'] ?? [] as $i => $mn) 
                                    @if($mn)
                                    <tr>
                                        <td class="text-start ps-3 fw-bold">{{ $mn }}</td>
                                        <td>{{ $equip['m_kap'][$i] ?? '-' }}</td>
                                        <td>{{ $equip['m_unit'][$i] ?? 0 }} Unit</td>
                                        <td><span class="badge bg-light text-dark border">{{ $equip['m_per'][$i] ?? '-' }}</span></td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="4" class="text-muted py-3">Tidak ada data mesin/peralatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- SECTION IV: RIWAYAT, HKI & KENDALA --}}
    {{-- ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom border-success border-opacity-25 py-3 px-4">
            <h6 class="mb-0 fw-bold text-success text-uppercase tracking-wide"><i class="bi bi-award me-2"></i>IV. Riwayat, Penghargaan & Kendala (Poin 19 - 24)</h6>
        </div>
        <div class="card-body p-4">

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">19. Riwayat Pembinaan / Bimtek</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-center">
                                <tr><th class="text-start ps-3">Penyelenggara</th><th>Instansi</th><th>Tema / Judul Pelatihan</th></tr>
                            </thead>
                            <tbody>
                                @forelse($hist['bim_penyelenggara'] ?? [] as $i => $bp) 
                                    @if($bp)
                                    <tr class="text-center">
                                        <td class="text-start ps-3 fw-bold">{{ $bp }}</td>
                                        <td>{{ $hist['bim_instansi'][$i] ?? '-' }}</td>
                                        <td>{{ $hist['bim_tema'][$i] ?? '-' }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat pembinaan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">20. Pameran / Promosi Diikuti</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-center">
                                <tr><th class="text-start ps-3">Penyelenggara</th><th>Lokasi</th><th>Tema</th></tr>
                            </thead>
                            <tbody>
                                @forelse($hist['pro_penyelenggara'] ?? [] as $i => $pp) 
                                    @if($pp)
                                    <tr class="text-center">
                                        <td class="text-start ps-3 fw-bold">{{ $pp }}</td>
                                        <td>{{ $hist['pro_lokasi'][$i] ?? '-' }} ({{ $hist['pro_tahun'][$i] ?? '-' }})</td>
                                        <td>{{ $hist['pro_tema'][$i] ?? '-' }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat pameran/promosi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">21. Piagam Penghargaan</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="table-light text-secondary small">
                                <tr><th class="text-start ps-3">Instansi Penerbit</th><th>Nomor Sertifikat</th></tr>
                            </thead>
                            <tbody>
                                @forelse($hki['pia_instansi'] ?? [] as $i => $pi) 
                                    @if($pi)
                                    <tr>
                                        <td class="text-start ps-3 fw-bold">{{ $pi }}</td>
                                        <td>{{ $hki['pia_nomor'][$i] ?? '-' }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="2" class="text-muted py-3">Belum ada piagam/penghargaan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3 text-dark">22. Hak Kekayaan Intelektual (HKI)</h6>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="table-light text-secondary small">
                                <tr><th class="text-start ps-3">Bentuk HKI</th><th>Nomor Sertifikat</th></tr>
                            </thead>
                            <tbody>
                                @forelse($hki['hki_nama'] ?? [] as $i => $hkin) 
                                    @if($hkin)
                                    <tr>
                                        <td class="text-start ps-3 fw-bold">{{ $hkin }}</td>
                                        <td>{{ $hki['hki_nomor'][$i] ?? '-' }}</td>
                                    </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="2" class="text-muted py-3">Belum ada HKI yang terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-4 bg-light rounded-4 h-100 border border-secondary border-opacity-10">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>23. Permasalahan Utama Saat Ini</h6>
                        <p class="mb-0 text-muted" style="line-height: 1.6;">{{ $d->problems ?: 'Tidak ada keluhan yang dituliskan.' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 bg-light rounded-4 h-100 border border-secondary border-opacity-10">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-lightbulb-fill text-primary me-2"></i>24. Kebutuhan Pengembangan Usaha</h6>
                        <p class="mb-0 text-muted" style="line-height: 1.6;">{{ $d->development_needs ?: 'Tidak ada kebutuhan pengembangan yang dituliskan.' }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- SECTION V: LAMPIRAN DOKUMEN --}}
    {{-- ====================================================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5 no-print">
        <div class="card-header bg-white border-bottom border-success border-opacity-25 py-3 px-4">
            <h6 class="mb-0 fw-bold text-success text-uppercase tracking-wide"><i class="bi bi-folder-check me-2"></i>V. Lampiran Dokumen (Poin 25)</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                @forelse($submission->documents as $doc)
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 border rounded-4 bg-white h-100 d-flex flex-column shadow-sm text-center">
                        <label class="d-block small fw-bold text-dark mb-3">{{ $doc->file_type }}</label>
                        
                        @php $ext = pathinfo($doc->file_path, PATHINFO_EXTENSION); @endphp
                        
                        @if(in_array(strtolower($ext), ['jpg','jpeg','png','webp']))
                            <div class="bg-light rounded-3 mb-3 d-flex align-items-center justify-content-center overflow-hidden border" style="height: 150px;">
                                <img src="{{ asset('storage/' . $doc->file_path) }}" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @else
                            <div class="bg-light rounded-3 mb-3 d-flex flex-column align-items-center justify-content-center border" style="height: 150px;">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2.5rem;"></i>
                                <small class="text-muted mt-2 fw-semibold">Dokumen File</small>
                            </div>
                        @endif
                        
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success w-100 rounded-pill mt-auto fw-bold">Buka Dokumen</a>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-folder-x mb-2" style="font-size: 3rem;"></i>
                    <p class="mb-0 fs-6">Tidak ada dokumen yang dilampirkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling khusus agar terlihat super rapi dan bersih */
    body { 
        background-color: #f4f7f6; 
    }
    .tracking-wide { 
        letter-spacing: 0.5px; 
    }
    .w-40 { width: 40%; }
    .w-30 { width: 30%; }
    
    .table-borderless td {
        padding-left: 0;
        padding-right: 0;
    }
    
    .table thead th { 
        font-weight: 700;
        text-transform: uppercase; 
        letter-spacing: 0.5px; 
        padding-top: 12px;
        padding-bottom: 12px;
    }

    /* Tampilan khusus untuk pencetakan (Print) */
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .card { 
            border: 1px solid #ddd !important; 
            box-shadow: none !important; 
            margin-bottom: 30px !important; 
            break-inside: avoid;
        }
        .card-header {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
@endsection