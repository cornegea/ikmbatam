@extends('layouts.admin')

@section('title', 'Detail Profil IKM Lengkap')

@section('content')

{{-- STYLE UNTUK TAMPILAN RAPI & PEMBATAS LEBAR AGAR TIDAK MELAR --}}
<style>
    /* Pembatas utama agar halaman tidak melar di monitor wide-screen */
    .admin-detail-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }
    .custom-tabs { gap: 8px; padding: 10px; background: #fff; border-radius: 12px; border: 1px solid #e9ecef; }
    .custom-tabs .nav-link { 
        color: #6c757d; font-weight: 600; border-radius: 8px; padding: 10px 18px; 
        transition: all 0.2s ease; border: 1px solid transparent; 
    }
    .custom-tabs .nav-link.active { 
        background-color: #198754 !important; color: #ffffff !important; 
        box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3); border-color: #198754; 
    }
    .table-detail td { padding: 10px 15px; vertical-align: middle; border: 1px solid #dee2e6; }
    .table-detail td.label { background-color: #f8f9fa; font-weight: 600; color: #495057; width: 25%; }
    .card-section { border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.04); border-radius: 12px; overflow: hidden; }
    .section-title { font-size: 1rem; font-weight: 700; color: #198754; margin-top: 25px; margin-bottom: 10px; border-left: 5px solid #198754; padding-left: 10px; background: #f4fcf8; padding-top: 5px; padding-bottom: 5px; }
    
    /* STYLE UNTUK GRID GAMBAR POIN 25 (VERSI KECIL & RAPI) */
    .doc-card { height: 100%; background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 8px; transition: transform 0.2s; }
    .doc-card:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
    .img-container { width: 100%; aspect-ratio: 1 / 1; overflow: hidden; border-radius: 6px; background: #f9f9f9; border: 1px solid #eee; margin-bottom: 8px; }
    .img-container img { width: 100%; height: 100%; object-fit: cover; }
    .file-placeholder { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #343a40; color: #fff; font-size: 0.7rem; }

    @media print {
        .no-print { display: none !important; }
        .tab-pane { display: block !important; opacity: 1 !important; visibility: visible !important; }
        .card-section { box-shadow: none !important; border: 1px solid #eee !important; }
        .tab-content > .tab-pane { display: block !important; }
    }
</style>

{{-- Membungkus seluruh halaman ke dalam pembatas proporsional --}}
<div class="admin-detail-wrapper">
    <div class="container-fluid pb-5 px-0">
        
        {{-- HEADER PAGE DENGAN TOMBOL AKSI --}}
        <div class="d-flex justify-content-between align-items-start mb-4 no-print mt-3">
            <div>
                <h3 class="fw-bold text-dark mb-0">Detail Profil Pelaku IKM</h3>
                <p class="text-muted small mb-0">ID: <strong>#{{ $submission->id }}</strong> | Status: 
                    <span class="badge {{ in_array($submission->status, ['Disetujui Online', 'Terverifikasi Kantor']) ? 'bg-success' : 'bg-primary' }} rounded-pill">
                        {{ $submission->status }}
                    </span>
                </p>
            </div>
            <div class="d-flex gap-2">
                @if(!$show_action_panel)
                    <button onclick="window.print()" class="btn btn-outline-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i> Cetak Laporan
                    </button>
                    <a href="{{ route('admin.pengajuan.show', $submission->id) }}?view=edit" class="btn btn-warning rounded-pill px-4 shadow-sm text-dark fw-bold">
                        <i class="bi bi-pencil-square me-2"></i> Edit Data Fisik
                    </a>
                @endif
                <a href="{{ url()->previous() }}" class="btn btn-light border rounded-pill px-4">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>

      {{-- INSTRUKSI VERIFIKASI (ALERT BOX) --}}
    @if($show_action_panel)
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-success bg-opacity-10 no-print" style="border: 1px solid #198754 !important;">
        <div class="card-body p-4 text-center">
            <h6 class="fw-bold text-success mb-3 text-uppercase"><i class="bi bi-shield-check me-2"></i>Panel Keputusan Verifikasi</h6>
            
            <form action="{{ route('admin.pengajuan.verify', $submission->id) }}" method="POST" class="row g-3 justify-content-center align-items-center">
                @csrf
                
                {{-- Kolom 1: Pilihan Keputusan --}}
                <div class="col-md-3">
                    {{-- Tambahkan pemicu onchange="toggleNotes()" di sini --}}
                    <select name="status" class="form-select border-success shadow-none" id="statusSelect" onchange="toggleNotes()" required>
                        <option value="" selected disabled>-- Pilih Keputusan --</option>
                        <option value="Disetujui Online">✅ TERIMA PENGAJUAN</option>
                        <option value="Perlu Perbaikan">⚠️ PERINTAH REVISI</option>
                        <option value="Ditolak">❌ TOLAK PENGAJUAN</option>
                    </select>
                </div>
                
                {{-- Kolom 2: Input Catatan (Disembunyikan secara default) --}}
                <div class="col-md-6" id="notesContainer" style="display: none;">
                    {{-- Atribut style="display:none;" dipindah ke div container agar layout lebih rapi --}}
                    <textarea name="notes" id="notesInput" class="form-control border-success shadow-none" rows="1" placeholder="Berikan alasan revisi/penolakan secara detail..."></textarea>
                </div>
                
                {{-- Kolom 3: Tombol Simpan --}}
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill shadow-sm">SIMPAN KEPUTUSAN</button>
                </div>
            </form>
            
        </div>
    </div>

    {{-- Script JavaScript untuk Otomatisasi --}}
    <script>
        function toggleNotes() {
            var status = document.getElementById('statusSelect').value;
            var notesContainer = document.getElementById('notesContainer');
            var notesInput = document.getElementById('notesInput');

            if (status === 'Perlu Perbaikan' || status === 'Ditolak') {
                // Munculkan kolom catatan dan wajibkan isi (required)
                notesContainer.style.display = 'block';
                notesInput.setAttribute('required', 'required');
            } else {
                // Sembunyikan kolom, hapus wajib isi, dan bersihkan teks
                notesContainer.style.display = 'none';
                notesInput.removeAttribute('required');
                notesInput.value = ''; 
            }
        }
    </script>
    @endif

        <div class="row">
            <div class="col-12">
                <div class="card card-section mb-4">
                    {{-- TAB NAVIGATION --}}
                    <div class="card-header border-bottom bg-white p-3 no-print text-center">
                        <ul class="nav nav-pills custom-tabs d-inline-flex" id="dataTabs">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#step1" id="tab-step1">Poin 1-13</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#step2" id="tab-step2">Poin 14-16</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#step3" id="tab-step3">Poin 17-19</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#step4" id="tab-step4">Poin 20-25</a></li>
                        </ul>
                    </div>

                    <div class="card-body p-4">
                        @php
                            $d = $submission->businessDetail;
                            $address = $d->address_data ?? [];
                            $employee = $d->employee_data ?? [];
                            $products = $d->product_data ?? [];
                            $materials = $d->material_data ?? [];
                            $equipment = $d->equipment_data ?? [];
                            $history = $d->history_data ?? [];
                            $hki = $d->hki_data ?? [];
                            $kube = $d->kube_data ?? [];
                        @endphp

                        <div class="tab-content">
                            {{-- STEP 1: 1-13 --}}
                            <div class="tab-pane fade show active" id="step1">
                                <h5 class="section-title">I. PROFIL & UMUM (1-13)</h5>
                                <table class="table table-detail w-100 mb-4">
                                    <tr><td class="label">1. Bentuk Usaha</td><td>{{ $d->bentuk_usaha ?? '-' }}</td></tr>
                                    <tr><td class="label">2. Nama Perusahaan</td><td class="fw-bold">{{ $d->business_name ?? '-' }}</td></tr>
                                    <tr><td class="label">3. Nama Pemilik Perusahaan</td><td>{{ $d->owner_name ?? '-' }}</td></tr>
                                    <tr><td class="label">4. Jenis Kelamin</td><td>{{ $d->gender ?? '-' }}</td></tr>
                                    <tr><td class="label">5. Tingkat Pendidikan</td><td>{{ $d->education ?? '-' }}</td></tr>
                                    <tr><td class="label">6. Kontak Person</td><td>{{ $d->contact ?? '-' }}</td></tr>
                                    <tr><td class="label">7. Email Perusahaan</td><td>{{ $d->email ?? '-' }}</td></tr>
                                    <tr><td class="label">8. Website</td><td>{{ $d->website ?? '-' }}</td></tr>
                                </table>

                                <h5 class="section-title">9. Alamat Perusahaan</h5>
                                <table class="table table-bordered table-sm small text-center mb-4">
                                    <thead class="table-light">
                                        <tr><th>Kota</th><th>Kecamatan</th><th>Kelurahan</th><th>Jalan</th><th>Telp/Fax</th><th>Koordinat</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $address['kota'] ?? 'Batam' }}</td>
                                            <td>{{ $address['kecamatan'] ?? '-' }}</td>
                                            <td>{{ $address['kelurahan'] ?? '-' }}</td>
                                            <td>{{ $address['jalan'] ?? '-' }}</td>
                                            <td>{{ $address['telp_fax'] ?? '-' }}</td>
                                            <td>{{ $address['koordinat'] ?? '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-detail w-100 mb-4">
                                    <tr><td class="label">10. Jumlah Tenaga Kerja</td><td>L: {{ $employee['l'] ?? 0 }} | P: {{ $employee['p'] ?? 0 }} | <strong>Total: {{ $employee['total'] ?? 0 }} Orang</strong></td></tr>
                                    <tr><td class="label">11. Tahun Berdiri</td><td>{{ $d->established_year ?? '-' }}</td></tr>
                                    <tr><td class="label">12. Nilai Investasi</td><td>Rp {{ number_format((float)($d->investment_value ?? 0), 0, ',', '.') }}</td></tr>
                                </table>

                                <h5 class="section-title">13. Data KUBE</h5>
                                <table class="table table-bordered table-sm small text-center">
                                    <thead class="table-light"><tr><th>Anggota KUBE?</th><th>Nama KUBE</th><th>No Register</th></tr></thead>
                                    <tbody><tr><td>{{ $kube['is_kube'] ?? 'Tidak' }}</td><td>{{ $kube['nama'] ?? '-' }}</td><td>{{ $kube['noreg'] ?? '-' }}</td></tr></tbody>
                                </table>

                                <div class="mt-5 text-end no-print">
                                    <button type="button" class="btn btn-success px-5 rounded-pill next-tab" data-next="#tab-step2">Selanjutnya <i class="bi bi-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            {{-- ============================================================== --}}
                            {{-- TAB 2: PRODUK, IZIN & BAHAN BAKU (14-16) --}}
                            {{-- ============================================================== --}}
                            <div class="tab-pane fade" id="step2">
                                <h5 class="section-title mt-0">14. Kapasitas, Nilai Produk Perbulan & Perizinan</h5>
                                <table class="table table-bordered table-sm text-center small mb-4">
                                    <thead class="table-light"><tr><th>No</th><th>Produk</th><th>Jumlah</th><th>Satuan</th><th>Nilai Produksi</th><th>NIB</th><th>PIRT</th><th>Halal (No)</th></tr></thead>
                                    <tbody>
                                        @for($i=0; $i < count($products['nama'] ?? []); $i++)
                                            @if(!empty($products['nama'][$i]))
                                            <tr>
                                                <td>{{ $i+1 }}</td>
                                                <td>{{ $products['nama'][$i] }}</td>
                                                <td>{{ $products['jml'][$i] }}</td>
                                                <td>{{ $products['sat'][$i] }}</td>
                                                <td>Rp {{ number_format((float)($products['nilai'][$i] ?? 0), 0, ',', '.') }}</td>
                                                <td>{{ $products['nib'][$i] ?? '-' }}</td>
                                                <td>{{ $products['pirt'][$i] ?? '-' }}</td>
                                                <td>{{ $products['halal'][$i] ?? '-' }}</td>
                                            </tr>
                                            @endif
                                        @endfor
                                    </tbody>
                                </table>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <h5 class="section-title">15. Penjualan Perbulan</h5>
                                        <table class="table table-bordered table-sm small text-center">
                                            <thead class="table-light"><tr><th>Nama Produk</th><th>Tujuan Pemasaran</th><th>Jumlah</th><th>Satuan</th><th>Harga</th></tr></thead>
                                            <tbody>
                                                @for($i=0; $i < count($materials['j_tuj'] ?? []); $i++)
                                                    @if(!empty($materials['j_tuj'][$i]))
                                                    <tr>
                                                        <td>{{ $products['nama'][$i] ?? '-' }}</td>
                                                        <td>{{ $materials['j_tuj'][$i] }}</td>
                                                        <td>{{ $materials['j_jml'][$i] ?? 0 }}</td>
                                                        <td>{{ $products['sat'][$i] ?? '-' }}</td>
                                                        <td>Rp {{ number_format((float)($materials['j_hrg'][$i] ?? 0), 0, ',', '.') }}</td>
                                                    </tr>
                                                    @endif
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="section-title">16. Kebutuhan Bahan Baku</h5>
                                        <table class="table table-bordered table-sm small text-center">
                                            <thead class="table-light"><tr><th>Nama Produk</th><th>Nama Bahan</th><th>Konsumsi</th><th>Kebutuhan</th><th>Satuan</th><th>Harga</th><th>Asal</th></tr></thead>
                                            <tbody>
                                                @for($i=0; $i < count($materials['b_nama'] ?? []); $i++)
                                                    @if(!empty($materials['b_nama'][$i]))
                                                    <tr>
                                                        <td>{{ $products['nama'][$i] ?? '-' }}</td>
                                                        <td>{{ $materials['b_nama'][$i] }}</td>
                                                        <td>{{ $materials['b_kons'][$i] ?? 0 }}</td>
                                                        <td>{{ $materials['b_keb'][$i] ?? 0 }}</td>
                                                        <td>{{ $materials['b_sat'][$i] ?? '-' }}</td>
                                                        <td>Rp {{ number_format((float)($materials['b_hrg'][$i] ?? 0), 0, ',', '.') }}</td>
                                                        <td>{{ $materials['b_asal'][$i] ?? '-' }}</td>
                                                    </tr>
                                                    @endif
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mt-5 text-end no-print">
                                    <button type="button" class="btn btn-success px-5 rounded-pill next-tab" data-next="#tab-step3">Selanjutnya <i class="bi bi-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            {{-- ============================================================== --}}
                            {{-- TAB 3: OPERASIONAL & RIWAYAT (17-19) --}}
                            {{-- ============================================================== --}}
                            <div class="tab-pane fade" id="step3">
                                <h5 class="section-title mt-0">17. Konsumsi Bahan Bakar</h5>
                                <table class="table table-bordered table-sm small text-center mb-4">
                                    <thead class="table-light"><tr><th>No</th><th>Bahan Bakar</th><th>Jumlah</th><th>Harga</th></tr></thead>
                                    <tbody>
                                        @for($i=0; $i < count($equipment['bb_nama'] ?? []); $i++)
                                            @if(!empty($equipment['bb_nama'][$i]))
                                            <tr><td>{{ $i+1 }}</td><td>{{ $equipment['bb_nama'][$i] }}</td><td>{{ $equipment['bb_jml'][$i] }} {{ $equipment['bb_sat'][$i] }}</td><td>Rp {{ number_format((float)($equipment['bb_hrg'][$i] ?? 0), 0, ',', '.') }}</td></tr>
                                            @endif
                                        @endfor
                                    </tbody>
                                </table>

                                <h5 class="section-title">18. Jenis Mesin / Peralatan</h5>
                                <table class="table table-bordered table-sm small text-center mb-4">
                                    <thead class="table-light"><tr><th>No</th><th>Nama Mesin</th><th>Kapasitas</th><th>Unit</th><th>Harga Satuan</th><th>Perolehan</th></tr></thead>
                                    <tbody>
                                        @for($i=0; $i < count($equipment['m_nama'] ?? []); $i++)
                                            @if(!empty($equipment['m_nama'][$i]))
                                            <tr><td>{{ $i+1 }}</td><td>{{ $equipment['m_nama'][$i] }}</td><td>{{ $equipment['m_kap'][$i] }}</td><td>{{ $equipment['m_unit'][$i] }}</td><td>Rp {{ number_format((float)($equipment['m_hrg'][$i] ?? 0), 0, ',', '.') }}</td><td>{{ $equipment['m_per'][$i] ?? '-' }}</td></tr>
                                            @endif
                                        @endfor
                                    </tbody>
                                </table>

                                <h5 class="section-title">19. Pembinaan / Bimtek yang pernah diterima</h5>
                                <table class="table table-bordered table-sm small text-center">
                                    <thead class="table-light"><tr><th>No</th><th>Nama Penyelenggara</th><th>Instansi</th><th>Nama Tema</th></tr></thead>
                                    <tbody>
                                        @for($i=0; $i < count($history['bim_tema'] ?? []); $i++)
                                            @if(!empty($history['bim_tema'][$i]))
                                            <tr><td>{{ $i+1 }}</td><td>{{ $history['bim_penyelenggara'][$i] ?? '-' }}</td><td>{{ $history['bim_instansi'][$i] ?? '-' }}</td><td>{{ $history['bim_tema'][$i] }}</td></tr>
                                            @endif
                                        @endfor
                                    </tbody>
                                </table>

                                <div class="mt-5 text-end no-print">
                                    <button type="button" class="btn btn-success px-5 rounded-pill next-tab" data-next="#tab-step4">Selanjutnya <i class="bi bi-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            {{-- ============================================================== --}}
                            {{-- TAB 4: LAMPIRAN & DOKUMEN (20-25) — VERSI LURUS SEBANYAK NYA --}}
                            {{-- ============================================================== --}}
                            <div class="tab-pane fade" id="step4">
                                
                                {{-- 20. Pameran Berubah Menjadi Full Width Kebawah --}}
                                <h5 class="section-title mt-0">20. Pameran / Promosi yang pernah diikuti</h5>
                                <div class="table-responsive bg-white rounded border mb-4">
                                    <table class="table table-hover align-middle text-center mb-0">
                                        <thead class="table-light"><tr><th style="width: 5%">No</th><th>Nama Penyelenggara</th><th>Lokasi</th><th>Tahun</th><th>Tema</th></tr></thead>
                                        <tbody>
                                            @php $countPro = 0; @endphp
                                            @for($i=0; $i < count($history['pro_penyelenggara'] ?? []); $i++)
                                                @if(!empty($history['pro_penyelenggara'][$i]))
                                                    @php $countPro++; @endphp
                                                    <tr>
                                                        <td>{{ $countPro }}</td>
                                                        <td class="text-start ps-3 fw-bold">{{ $history['pro_penyelenggara'][$i] }}</td>
                                                        <td>{{ $history['pro_lokasi'][$i] ?? '-' }}</td>
                                                        <td>{{ $history['pro_tahun'][$i] ?? '-' }}</td>
                                                        <td>{{ $history['pro_tema'][$i] ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endfor
                                            @if($countPro == 0)
                                                <tr><td colspan="5" class="text-muted py-3">Tidak ada data pameran / promosi.</td></tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                {{-- 21. Piagam Berubah Menjadi Full Width Kebawah --}}
                                <h5 class="section-title">21. Piagam / Penghargaan</h5>
                                <div class="table-responsive bg-white rounded border mb-4">
                                    <table class="table table-bordered table-sm small text-center mb-0">
                                        <thead class="table-light"><tr><th style="width: 5%">No</th><th>Instansi Penyelenggara</th><th>Nomor Sertifikat</th></tr></thead>
                                        <tbody>
                                            @php $countPia = 0; @endphp
                                            @for($i=0; $i < count($hki['pia_instansi'] ?? []); $i++)
                                                @if(!empty($hki['pia_instansi'][$i]))
                                                    @php $countPia++; @endphp
                                                    <tr>
                                                        <td>{{ $countPia }}</td>
                                                        <td class="text-start ps-3 fw-bold">{{ $hki['pia_instansi'][$i] }}</td>
                                                        <td>{{ $hki['pia_nomor'][$i] ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endfor
                                            @if($countPia == 0)
                                                <tr><td colspan="3" class="text-muted py-3">Tidak ada piagam penghargaan.</td></tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                {{-- 22. HKI Berubah Menjadi Full Width Kebawah --}}
                                <h5 class="section-title">22. Hak Kekayaan Intelektual (HKI)</h5>
                                <div class="table-responsive bg-white rounded border mb-4">
                                    <table class="table table-bordered table-sm small text-center mb-0">
                                        <thead class="table-light"><tr><th style="width: 5%">No</th><th>HKI yang dimiliki</th><th>Nomor Sertifikat</th></tr></thead>
                                        <tbody>
                                            @php $countHki = 0; @endphp
                                            @for($i=0; $i < count($hki['hki_nama'] ?? []); $i++)
                                                @if(!empty($hki['hki_nama'][$i]))
                                                    @php $countHki++; @endphp
                                                    <tr>
                                                        <td>{{ $countHki }}</td>
                                                        <td class="text-start ps-3 fw-bold">{{ $hki['hki_nama'][$i] }}</td>
                                                        <td>{{ $hki['hki_nomor'][$i] ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endfor
                                            @if($countHki == 0)
                                                <tr><td colspan="3" class="text-muted py-3">Belum ada HKI yang didaftarkan.</td></tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                {{-- 23 & 24 Kendala --}}
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <table class="table table-bordered table-detail mb-0">
                                            <tr><td class="label" style="width: 20%;">23. Permasalahan</td><td class="fst-italic text-muted">"{{ $d->problems ?? '-' }}"</td></tr>
                                            <tr><td class="label">24. Kebutuhan</td><td class="fst-italic text-muted">"{{ $d->development_needs ?? '-' }}"</td></tr>
                                        </table>
                                    </div>
                                </div>

                                {{-- 25 Lampiran Dokumen --}}
                                <h5 class="section-title text-center no-print border-0 bg-transparent mt-5 mb-4">
                                    <i class="bi bi-folder-check me-2"></i>25. Lampiran Dokumen (Preview Langsung)
                                </h5>
                                
                                <div class="row g-2 no-print mt-2 justify-content-center">
                                    @if(isset($submission->documents) && $submission->documents->count() > 0)
                                        @foreach($submission->documents as $doc)
                                            <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                                                <div class="doc-card shadow-sm">
                                                    <div class="img-container">
                                                        @php 
                                                            $ext = pathinfo($doc->file_path, PATHINFO_EXTENSION);
                                                            $isImg = in_array(strtolower($ext), ['jpg','jpeg','png','webp']);
                                                    @endphp
                                                    @if($isImg)
                                                        <img src="{{ Storage::url($doc->file_path) }}" alt="Preview">
                                                    @else
                                                        <div class="file-placeholder"><i class="bi bi-file-earmark-pdf fs-2 mb-1"></i><span>{{ strtoupper($ext) }}</span></div>
                                                    @endif
                                                </div>
                                                <div class="text-center">
                                                    <p class="mb-1 fw-bold text-truncate" style="font-size: 0.65rem;">{{ $doc->file_type }}</p>
                                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill mt-auto fw-bold w-100" style="font-size: 0.65rem;">Lihat Berkas</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12 text-center text-muted py-4">
                                        <i class="bi bi-exclamation-circle fs-2 d-block mb-2 text-warning"></i>
                                        Tidak ada dokumen fisik/digital yang dilampirkan.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statusSelect = document.getElementById('statusSelect');
        const notesInput = document.getElementById('notesInput');
        if(statusSelect) {
            statusSelect.addEventListener('change', function() {
                if (this.value === 'Disetujui Online') {
                    notesInput.style.display = 'none';
                    notesInput.required = false;
                } else {
                    notesInput.style.display = 'block';
                    notesInput.required = true;
                }
            });
        }
        document.querySelectorAll('.next-tab').forEach(button => {
            button.addEventListener('click', function() {
                const targetTabId = this.getAttribute('data-next');
                document.querySelector(targetTabId).click();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    });
</script>
@endpush
@endsection