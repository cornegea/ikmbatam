@extends('partials.app')

@section('content')
<div class="container pb-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">
            
            {{-- Alert Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm rounded-4 mb-4">
                    <h6 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal Menyimpan! Mohon lengkapi kolom berikut:</h6>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Instruksi Perbaikan dari Admin --}}
            <div class="alert alert-warning shadow-sm rounded-4 mb-4 border-0">
                <h6 class="fw-bold text-dark"><i class="bi bi-chat-left-text-fill me-2"></i>Instruksi Perbaikan Admin:</h6>
                <p class="mb-0 text-dark small italic">"{{ $submission->notes ?? 'Mohon perbaiki data sesuai arahan.' }}"</p>
            </div>

            <div class="text-center mb-5">
                <h4 class="fw-bold">PROVINSI KEPULAUAN RIAU TAHUN 2025</h4>
                <h5 class="fw-bold">KABUPATEN / KOTA BATAM</h5>
                <p class="text-muted small">FORMULIR PERBAIKAN PENDAFTARAN IKM</p>
                <hr>
            </div>

            <form id="wizardForm" action="{{ route('pengajuan.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @php
                    $d = $submission->businessDetail;
                    $address = $d->address_data ?? [];
                    $employee = $d->employee_data ?? [];
                    $products = $d->product_data ?? [];
                    $permits = $d->permit_data ?? [];
                    $materials = $d->material_data ?? [];
                    $equipment = $d->equipment_data ?? [];
                    $history = $d->history_data ?? [];
                    $hki = $d->hki_data ?? [];
                    $kube = $d->kube_data ?? [];
                @endphp

                <input type="hidden" name="kategori" value="{{ $d->business_category }}">

                {{-- STEP 1: Poin 1 - 13 (Profil & Umum) --}}
                <div class="wizard-step" data-step="1">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="fw-bold small">1. Bentuk Usaha (PO/CV/PT) :</label>
                            <select name="bentuk_usaha" class="form-select border-top-0 border-start-0 border-end-0 rounded-0 shadow-none">
                                <option value="PO" {{ $d->bentuk_usaha == 'PO' ? 'selected' : '' }}>PO</option>
                                <option value="CV" {{ $d->bentuk_usaha == 'CV' ? 'selected' : '' }}>CV</option>
                                <option value="PT" {{ $d->bentuk_usaha == 'PT' ? 'selected' : '' }}>PT</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="fw-bold small">2. Nama Perusahaan :</label><input type="text" name="nama_perusahaan" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->business_name }}" required></div>
                        <div class="col-12"><label class="fw-bold small">3. Nama Pemilik Perusahaan :</label><input type="text" name="nama_pemilik" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->owner_name }}" required></div>
                        <div class="col-12">
                            <label class="fw-bold small">4. Jenis Kelamin :</label>
                            <span class="ms-3 small"><input type="radio" name="gender" value="Pria" {{ $d->gender == 'Pria' ? 'checked' : '' }}> Pria</span>
                            <span class="ms-3 small"><input type="radio" name="gender" value="Wanita" {{ $d->gender == 'Wanita' ? 'checked' : '' }}> Wanita</span>
                        </div>
                        <div class="col-12"><label class="fw-bold small">5. Tingkat Pendidikan :</label><input type="text" name="pendidikan" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->education }}"></div>
                        <div class="col-12"><label class="fw-bold small">6. Kontak Person :</label><input type="text" name="kontak" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->contact }}" required></div>
                        <div class="col-12"><label class="fw-bold small">7. Email Perusahaan :</label><input type="email" name="email" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->email }}"></div>
                        <div class="col-12"><label class="fw-bold small">8. Website :</label><input type="text" name="website" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->website }}"></div>
                        
                        {{-- 9. Alamat --}}
                        <div class="col-12 mt-3">
                            <label class="fw-bold small">9. Alamat Perusahaan :</label>
                            <div class="ms-4 mt-2">
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Kabupaten / Kota :</div><div class="col-9"><input type="text" name="kota" class="form-control form-control-sm" value="Batam" readonly></div></div>
                                <div class="row mb-2 align-items-center">
                                    <div class="col-3 small">Kecamatan :</div>
                                    <div class="col-9">
                                        <select name="kecamatan" class="form-select form-select-sm" required>
                                            @foreach(['Batam Kota','Batu Aji','Batu Ampar','Belakang Padang','Bengkong','Bulang','Galang','Lubuk Baja','Nongsa','Sagulung','Sei Beduk','Sekupang'] as $kec)
                                                <option value="{{ $kec }}" {{ ($address['kecamatan'] ?? '') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Desa / Kelurahan :</div><div class="col-9"><input type="text" name="kelurahan" class="form-control form-control-sm" value="{{ $address['kelurahan'] ?? '' }}"></div></div>
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Jalan :</div><div class="col-9"><input type="text" name="jalan" class="form-control form-control-sm" value="{{ $address['jalan'] ?? '' }}"></div></div>
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Telp / Fax :</div><div class="col-9"><input type="text" name="telp_fax" class="form-control form-control-sm" value="{{ $address['telp_fax'] ?? '' }}"></div></div>
                                <div class="row align-items-center"><div class="col-3 small">Lokasi (titik koordinat) :</div><div class="col-9"><input type="text" name="koordinat" class="form-control form-control-sm" value="{{ $address['koordinat'] ?? '' }}"></div></div>
                            </div>
                        </div>

                        {{-- 10. Tenaga Kerja --}}
                        <div class="col-12 mt-3"><label class="fw-bold small">10. Jumlah Tenaga Kerja</label>
                            <div class="ms-4">
                                <div class="row mb-2"><div class="col-4 small">a. Laki-laki</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_l" class="form-control form-control-sm w-50" value="{{ $employee['l'] ?? 0 }}"> <span class="ms-2 small">Orang</span></div></div>
                                <div class="row mb-2"><div class="col-4 small">b. Perempuan</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_p" class="form-control form-control-sm w-50" value="{{ $employee['p'] ?? 0 }}"> <span class="ms-2 small">Orang</span></div></div>
                                <div class="row"><div class="col-4 small fw-bold">Jumlah</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_total" class="form-control form-control-sm w-50 bg-light" value="{{ $employee['total'] ?? 0 }}" readonly> <span class="ms-2 small">Orang</span></div></div>
                            </div>
                        </div>

                        <div class="col-12"><label class="fw-bold small">11. Tahun Berdiri :</label><input type="number" name="tahun_berdiri" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->established_year }}"></div>
                        <div class="col-12"><label class="fw-bold small">12. Nilai Investasi (Rp) :</label><input type="number" name="investasi" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ $d->investment_value }}"></div>
                        
                        {{-- 13. KUBE --}}
                        <div class="col-12 mt-3">
                            <label class="fw-bold small">13. Nama KUBE :</label><input type="text" name="kube_nama" class="form-control border-top-0 border-start-0 border-end-0 rounded-0 mb-2 shadow-none" value="{{ $kube['nama'] ?? '' }}">
                            <div class="ms-4">
                                <div class="row mb-1 align-items-center"><div class="col-4 small">Nama Ketua KUBE :</div><div class="col-8"><input type="text" name="kube_ketua" class="form-control form-control-sm" value="{{ $kube['ketua'] ?? '' }}"></div></div>
                                <div class="row mb-1 align-items-center"><div class="col-4 small">No Register KUBE :</div><div class="col-8"><input type="text" name="kube_noreg" class="form-control form-control-sm" value="{{ $kube['noreg'] ?? '' }}"></div></div>
                                <div class="row mb-1 align-items-center"><div class="col-4 small">Bergabung Tahun :</div><div class="col-8"><input type="number" name="kube_tahun" class="form-control form-control-sm" value="{{ $kube['tahun'] ?? '' }}"></div></div>
                                <div class="row align-items-center"><div class="col-4 small">Jumlah Anggota :</div><div class="col-8"><input type="number" name="kube_anggota" class="form-control form-control-sm" value="{{ $kube['anggota'] ?? 0 }}"></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STEP 2: Poin 14 - 17 (Produk & Izin) --}}
                <div class="wizard-step d-none" data-step="2">
                    <label class="fw-bold small mb-2">14. Nama, Kapasitas dan Nilai Produk Perbulan</label>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm small text-center">
                            <thead><tr><th>No</th><th>Nama Produk</th><th>Jumlah</th><th>Satuan</th><th>Nilai Produksi</th><th>Spesifikasi</th><th>Halal</th></tr></thead>
                            <tbody>@for($i=0; $i<3; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="p_nama[]" class="form-control form-control-sm" value="{{ $products['nama'][$i] ?? '' }}"></td><td><input type="number" name="p_jml[]" class="form-control form-control-sm" value="{{ $products['jml'][$i] ?? '' }}"></td><td><input type="text" name="p_sat[]" class="form-control form-control-sm" value="{{ $products['sat'][$i] ?? '' }}"></td><td><input type="number" name="p_nilai[]" class="form-control form-control-sm" value="{{ $products['nilai'][$i] ?? '' }}"></td><td><input type="text" name="p_spec[]" class="form-control form-control-sm" value="{{ $products['spec'][$i] ?? '' }}"></td><td><input type="text" name="p_halal[]" class="form-control form-control-sm" value="{{ $products['halal'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                        </table>
                    </div>

                    <label class="fw-bold small mt-4 mb-2">15. Perizinan yang dimiliki (NIB/TDI/IUI/PIRT)</label>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm small text-center">
                            <thead><tr><th>No</th><th>Nama Izin</th><th>Tahun Terbit</th><th>Masa Berlaku</th><th>Nomor Izin</th><th>Instansi</th><th>Status</th></tr></thead>
                            <tbody>@foreach(['NIB', 'PIRT', 'HALAL'] as $k => $iz) <tr><td>{{$k+1}}</td><td class="text-start">{{$iz}}</td><td><input type="number" name="iz_thn[]" class="form-control form-control-sm" value="{{ $permits['thn'][$k] ?? '' }}"></td><td><input type="text" name="iz_masa[]" class="form-control form-control-sm" value="{{ $permits['masa'][$k] ?? '' }}"></td><td><input type="text" name="iz_no[]" class="form-control form-control-sm" value="{{ $permits['nomor'][$k] ?? '' }}"></td><td><input type="text" name="iz_ins[]" class="form-control form-control-sm" value="{{ $permits['ins'][$k] ?? '' }}"></td><td><input type="text" name="iz_stat[]" class="form-control form-control-sm" value="{{ $permits['stat'][$k] ?? '' }}"></td></tr> @endforeach</tbody>
                        </table>
                    </div>

                    <label class="fw-bold small mt-4 mb-2">16. Penjualan Perbulan</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Nama Produk</th><th>Tujuan Pemasaran</th><th>Jumlah</th><th>Satuan</th><th>Harga</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="j_nama[]" class="form-control form-control-sm" value="{{ $materials['j_nama'][$i] ?? '' }}"></td><td><input type="text" name="j_tuj[]" class="form-control form-control-sm" value="{{ $materials['j_tuj'][$i] ?? '' }}"></td><td><input type="number" name="j_jml[]" class="form-control form-control-sm" value="{{ $materials['j_jml'][$i] ?? '' }}"></td><td><input type="text" name="j_sat[]" class="form-control form-control-sm" value="{{ $materials['j_sat'][$i] ?? '' }}"></td><td><input type="number" name="j_hrg[]" class="form-control form-control-sm" value="{{ $materials['j_hrg'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <label class="fw-bold small mt-4 mb-2">17. Konsumsi dan Kebutuhan Bahan Baku</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead>
                            <tr><th rowspan="2">No</th><th rowspan="2">Nama Bahan Baku</th><th colspan="3">Bahan Baku</th><th rowspan="2">Harga</th><th rowspan="2">Asal</th></tr>
                            <tr><th>Konsumsi</th><th>Kebutuhan</th><th>Satuan</th></tr>
                        </thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="b_nama[]" class="form-control form-control-sm" value="{{ $materials['b_nama'][$i] ?? '' }}"></td><td><input type="number" name="b_kons[]" class="form-control form-control-sm" value="{{ $materials['b_kons'][$i] ?? '' }}"></td><td><input type="number" name="b_keb[]" class="form-control form-control-sm" value="{{ $materials['b_keb'][$i] ?? '' }}"></td><td><input type="text" name="b_sat[]" class="form-control form-control-sm" value="{{ $materials['b_sat'][$i] ?? '' }}"></td><td><input type="number" name="b_hrg[]" class="form-control form-control-sm" value="{{ $materials['b_hrg'][$i] ?? '' }}"></td><td><input type="text" name="b_asal[]" class="form-control form-control-sm" value="{{ $materials['b_asal'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>
                </div>

                {{-- STEP 3: Poin 18 - 20 (Operasional) --}}
                <div class="wizard-step d-none" data-step="3">
                    <label class="fw-bold small mb-2">18. Konsumsi Bahan Bakar</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Nama Bahan Bakar</th><th>Jumlah</th><th>Satuan</th><th>Harga</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="bb_nama[]" class="form-control form-control-sm" value="{{ $equipment['bb_nama'][$i] ?? '' }}"></td><td><input type="number" name="bb_jml[]" class="form-control form-control-sm" value="{{ $equipment['bb_jml'][$i] ?? '' }}"></td><td><input type="text" name="bb_sat[]" class="form-control form-control-sm" value="{{ $equipment['bb_sat'][$i] ?? '' }}"></td><td><input type="number" name="bb_hrg[]" class="form-control form-control-sm" value="{{ $equipment['bb_hrg'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <label class="fw-bold small mt-4 mb-2">19. Jenis Mesin / Peralatan</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Nama Mesin</th><th>Kapasitas</th><th>Unit</th><th>Bantuan</th><th>Harga</th><th>Perolehan</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="m_nama[]" class="form-control form-control-sm" value="{{ $equipment['m_nama'][$i] ?? '' }}"></td><td><input type="text" name="m_kap[]" class="form-control form-control-sm" value="{{ $equipment['m_kap'][$i] ?? '' }}"></td><td><input type="number" name="m_unit[]" class="form-control form-control-sm" value="{{ $equipment['m_unit'][$i] ?? '' }}"></td><td><input type="text" name="m_bantu[]" class="form-control form-control-sm" value="{{ $equipment['m_bantu'][$i] ?? '' }}"></td><td><input type="number" name="m_hrg[]" class="form-control form-control-sm" value="{{ $equipment['m_hrg'][$i] ?? '' }}"></td><td><input type="text" name="m_per[]" class="form-control form-control-sm" value="{{ $equipment['m_per'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <label class="fw-bold small mt-4 mb-2">20. Pembinaan / Bimtek yang pernah diterima</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Nama Pembina</th><th>Lokasi</th><th>Tahun</th><th>Instansi</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="bim_n[]" class="form-control form-control-sm" value="{{ $history['nama'][$i] ?? '' }}"></td><td><input type="text" name="bim_l[]" class="form-control form-control-sm" value="{{ $history['lok'][$i] ?? '' }}"></td><td><input type="number" name="bim_t[]" class="form-control form-control-sm" value="{{ $history['thn'][$i] ?? '' }}"></td><td><input type="text" name="bim_i[]" class="form-control form-control-sm" value="{{ $history['ins'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>
                </div>

                {{-- STEP 4: Poin 21 - 26 --}}
                <div class="wizard-step d-none" data-step="4">
                    <label class="fw-bold small mb-2">21. Promosi yang pernah diikuti</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Lokasi</th><th>Tahun</th><th>Instansi</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="pro_l[]" class="form-control form-control-sm" value="{{ $hki['pro_l'][$i] ?? '' }}"></td><td><input type="number" name="pro_t[]" class="form-control form-control-sm" value="{{ $hki['pro_t'][$i] ?? '' }}"></td><td><input type="text" name="pro_i[]" class="form-control form-control-sm" value="{{ $hki['pro_i'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <label class="fw-bold small mt-4 mb-2">22. Piagam / Penghargaan</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>Nama Sertifikat</th><th>Tahun</th><th>Instansi</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="pia_n[]" class="form-control form-control-sm" value="{{ $hki['pia_n'][$i] ?? '' }}"></td><td><input type="number" name="pia_t[]" class="form-control form-control-sm" value="{{ $hki['pia_t'][$i] ?? '' }}"></td><td><input type="text" name="pia_i[]" class="form-control form-control-sm" value="{{ $hki['pia_i'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <label class="fw-bold small mt-4 mb-2">23. Hak Kekayaan Intelektual (HKI)</label>
                    <table class="table table-bordered table-sm small text-center">
                        <thead><tr><th>No</th><th>HKI yang dimiliki</th><th>Tahun</th></tr></thead>
                        <tbody>@for($i=0; $i<2; $i++) <tr><td>{{$i+1}}</td><td><input type="text" name="hki_n[]" class="form-control form-control-sm" value="{{ $hki['hki_n'][$i] ?? '' }}"></td><td><input type="number" name="hki_t[]" class="form-control form-control-sm" value="{{ $hki['hki_t'][$i] ?? '' }}"></td></tr> @endfor</tbody>
                    </table>

                    <div class="mt-4"><label class="fw-bold small">24. Permasalahan yang dihadapi :</label><textarea name="masalah" class="form-control shadow-none" rows="2">{{ $d->problems }}</textarea></div>
                    <div class="mt-3"><label class="fw-bold small">25. Kebutuhan untuk pengembangan :</label><textarea name="kebutuhan_dev" class="form-control shadow-none" rows="2">{{ $d->development_needs }}</textarea></div>

                    <div class="mt-4">
                        <label class="fw-bold mb-3 text-danger small">26. Lampiran Dokumen (Kosongkan jika tidak diganti) :</label>
                        <div class="ms-4">
                            <div class="row mb-3 align-items-center"><div class="col-5 small">Foto Produk</div><div class="col-7"><input type="file" name="f_foto" class="form-control form-control-sm shadow-none"></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-5 small">Sample Kemasan</div><div class="col-7"><input type="file" name="f_kemasan" class="form-control form-control-sm shadow-none"></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-5 small">Fotocopy KTP</div><div class="col-7"><input type="file" name="f_ktp" class="form-control form-control-sm shadow-none"></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-5 small">Fotocopy Legalitas</div><div class="col-7"><input type="file" name="f_legalitas" class="form-control form-control-sm shadow-none"></div></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-secondary shadow-none px-4" id="prevBtn" style="display:none;">Sebelumnya</button>
                    <button type="button" class="btn btn-success shadow-pill px-4" id="nextBtn">Lanjut</button>
                    <button type="submit" class="btn btn-primary shadow-pill px-4 d-none" id="submitBtn">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    let currentStep = 1;
    const totalSteps = 4;

    function showStep(n) {
        document.querySelectorAll('.wizard-step').forEach(el => el.classList.add('d-none'));
        document.querySelector(`.wizard-step[data-step="${n}"]`).classList.remove('d-none');
        document.getElementById('prevBtn').style.display = n === 1 ? 'none' : 'inline-block';
        document.getElementById('nextBtn').style.display = n === totalSteps ? 'none' : 'inline-block';
        document.getElementById('submitBtn').classList.toggle('d-none', n !== totalSteps);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.getElementById('nextBtn').addEventListener('click', () => { if (currentStep < totalSteps) { currentStep++; showStep(currentStep); } });
    document.getElementById('prevBtn').addEventListener('click', () => { if (currentStep > 1) { currentStep--; showStep(currentStep); } });

    const tkl = document.querySelector('input[name="tk_l"]');
    const tkp = document.querySelector('input[name="tk_p"]');
    const tkt = document.querySelector('input[name="tk_total"]');
    [tkl, tkp].forEach(el => el.addEventListener('input', () => {
        tkt.value = (parseInt(tkl.value) || 0) + (parseInt(tkp.value) || 0);
    }));

    showStep(1);
});
</script>
@endpush