@extends('partials.app')

@section('content')
<div class="container pb-5">
    {{-- Latar belakang form diberi warna khusus (#f0f4f8) agar kolom input yang putih lebih terlihat jelas --}}
    <div class="card shadow-sm border-0 rounded-4" style="background-color: #f0f4f8;">
        <div class="card-body p-4 p-md-5">
            
            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm rounded-4 mb-4 bg-white">
                    <h6 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal Mengirim! Mohon lengkapi kolom berikut:</h6>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="text-center mb-5">
                <h4 class="fw-bold">FORMULIR PENDAFTARAN IKM</h4>
                <h5 class="fw-bold">PROVINSI KEPULAUAN RIAU</h5>
                <h6 class="fw-bold">KABUPATEN / KOTA BATAM</h6>
                <hr class="border-secondary">
            </div>

            <form id="wizardForm" action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="kategori" value="{{ $kategori ?? 'Umum' }}">

                <!-- ========================================== -->
                <!-- STEP 1: PROFIL & UMUM (No. 1 - 13)         -->
                <!-- ========================================== -->
                <div class="wizard-step" data-step="1">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="fw-bold">1. Bentuk Usaha (PO/CV/PT) :</label>
                            <select name="bentuk_usaha" class="form-select bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none">
                                <option value="">Pilih Bentuk Usaha</option>
                                <option value="PO" {{ old('bentuk_usaha') == 'PO' ? 'selected' : '' }}>PO</option>
                                <option value="CV" {{ old('bentuk_usaha') == 'CV' ? 'selected' : '' }}>CV</option>
                                <option value="PT" {{ old('bentuk_usaha') == 'PT' ? 'selected' : '' }}>PT</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="fw-bold">2. Nama Perusahaan :</label><input type="text" name="nama_perusahaan" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('nama_perusahaan') }}" required></div>
                        <div class="col-12"><label class="fw-bold">3. Nama Pemilik Perusahaan :</label><input type="text" name="nama_pemilik" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('nama_pemilik') }}" required></div>
                        <div class="col-12">
                            <label class="fw-bold">4. Jenis Kelamin :</label>
                            <span class="ms-3"><input type="radio" name="gender" value="Pria" checked> Pria</span>
                            <span class="ms-3"><input type="radio" name="gender" value="Wanita"> Wanita</span>
                        </div>
                        <div class="col-12"><label class="fw-bold">5. Tingkat Pendidikan :</label><input type="text" name="pendidikan" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('pendidikan') }}"></div>
                        <div class="col-12"><label class="fw-bold">6. Kontak Person :</label><input type="text" name="kontak" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('kontak') }}" required></div>
                        <div class="col-12"><label class="fw-bold">7. Email Perusahaan :</label><input type="email" name="email" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('email') }}"></div>
                        <div class="col-12"><label class="fw-bold">8. Website :</label><input type="text" name="website" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('website') }}"></div>
                        
                        <div class="col-12 mt-3">
                            <label class="fw-bold">9. Alamat Perusahaan :</label>
                            <div class="ms-4 mt-2">
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Kabupaten / Kota :</div><div class="col-9"><input type="text" name="kota" class="form-control form-control-sm bg-white" value="Batam" readonly></div></div>
                                <div class="row mb-2 align-items-center">
                                    <div class="col-3 small">Kecamatan :</div>
                                    <div class="col-9">
                                        {{-- Atribut data-old-kec ditambahkan di sini --}}
                                        <select name="kecamatan" id="kecamatanSelect" class="form-select form-select-sm bg-white" data-old-kec="{{ old('kecamatan') }}" required>
                                            <option value="">Pilih Kecamatan</option>
                                            @foreach(['Batam Kota','Batu Aji','Batu Ampar','Belakang Padang','Bengkong','Bulang','Galang','Lubuk Baja','Nongsa','Sagulung','Sei Beduk','Sekupang'] as $kec)
                                                <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-2 align-items-center">
                                    <div class="col-3 small">Desa / Kelurahan :</div>
                                    <div class="col-9">
                                        {{-- Atribut data-old-kel ditambahkan di sini --}}
                                        <select name="kelurahan" id="kelurahanSelect" class="form-select form-select-sm bg-white" data-old-kel="{{ old('kelurahan') }}" required>
                                            <option value="">Pilih Kelurahan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Jalan :</div><div class="col-9"><input type="text" name="jalan" class="form-control form-control-sm bg-white" value="{{ old('jalan') }}"></div></div>
                                <div class="row mb-2 align-items-center"><div class="col-3 small">Telp / Fax :</div><div class="col-9"><input type="text" name="telp_fax" class="form-control form-control-sm bg-white" value="{{ old('telp_fax') }}"></div></div>
                                <div class="row align-items-center"><div class="col-3 small">Lokasi (koordinat) :</div><div class="col-9"><input type="text" name="koordinat" class="form-control form-control-sm bg-white" value="{{ old('koordinat') }}"></div></div>
                            </div>
                        </div>

                        <div class="col-12 mt-3"><label class="fw-bold">10. Jumlah Tenaga Kerja</label>
                            <div class="ms-4">
                                <div class="row mb-2"><div class="col-4 small">a. Laki-laki</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_l" class="form-control form-control-sm bg-white w-50" value="{{ old('tk_l') }}"> <span class="ms-2">Orang</span></div></div>
                                <div class="row mb-2"><div class="col-4 small">b. Perempuan</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_p" class="form-control form-control-sm bg-white w-50" value="{{ old('tk_p') }}"> <span class="ms-2">Orang</span></div></div>
                                <div class="row"><div class="col-4 small fw-bold">Jumlah</div><div class="col-8 d-flex align-items-center"><input type="number" name="tk_total" class="form-control form-control-sm w-50" value="{{ old('tk_total') }}" readonly style="background-color: #e9ecef;"> <span class="ms-2">Orang</span></div></div>
                            </div>
                        </div>

                        <div class="col-12"><label class="fw-bold">11. Tahun Berdiri :</label><input type="number" name="tahun_berdiri" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('tahun_berdiri') }}"></div>
                        <div class="col-12"><label class="fw-bold">12. Nilai Investasi (Rp) :</label><input type="number" name="investasi" class="form-control bg-white border-top-0 border-start-0 border-end-0 rounded-0 shadow-none" value="{{ old('investasi') }}"></div>
                        
                        <div class="col-12 mt-3">
                            <label class="fw-bold">13. Apakah Anda Anggota KUBE? :</label>
                            <div class="mt-2 mb-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_kube" id="kube_ya" value="Ya" {{ (old('is_kube', $formData['is_kube'] ?? '') == 'Ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kube_ya">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_kube" id="kube_tidak" value="Tidak" {{ (old('is_kube', $formData['is_kube'] ?? '') != 'Ya') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kube_tidak">Tidak</label>
                                </div>
                            </div>

                            <div id="kube_detail_section" class="ms-4 {{ (old('is_kube', $formData['is_kube'] ?? '') == 'Ya') ? '' : 'd-none' }}">
                                <div class="row mb-2 align-items-center">
                                    <div class="col-4 small">Nama KUBE :</div>
                                    <div class="col-8"><input type="text" name="kube_nama" class="form-control form-control-sm bg-white" value="{{ old('kube_nama', $formData['kube']['nama'] ?? '') }}"></div>
                                </div>
                                <div class="row mb-2 align-items-center">
                                    <div class="col-4 small">No Register KUBE :</div>
                                    <div class="col-8"><input type="text" name="kube_noreg" class="form-control form-control-sm bg-white" value="{{ old('kube_noreg', $formData['kube']['noreg'] ?? '') }}"></div>
                                </div>
                                <div class="row mb-2 align-items-center text-danger">
                                    <div class="col-4 small fw-bold">Upload Berkas KUBE :</div>
                                    <div class="col-8">
                                        <input type="file" name="f_kube" class="form-control form-control-sm bg-white">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="wizard-step d-none" data-step="2">
                    
                    {{-- TABEL 14 --}}
                    <label class="fw-bold mb-1">14. Nama, Kapasitas, Nilai Produksi dan Perizinan</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0" id="table-produk">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 25%">Nama Produk</th>
                                    <th style="width: 10%">Jumlah</th>
                                    <th style="width: 12%">Satuan</th>
                                    <th style="width: 13%">Nilai Produksi</th>
                                    <th style="width: 10%">NIB</th>
                                    <th style="width: 10%">PIRT</th>
                                    <th style="width: 10%">Halal (No)</th>
                                    <th style="width: 5%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-produk">
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    {{-- HANYA BARIS 1 YANG MEMILIKI ATRIBUT REQUIRED --}}
                                    <td><input type="text" name="prod_nama[]" class="form-control form-control-sm bg-white" {{ $i == 1 ? 'required' : '' }}></td>
                                    <td><input type="number" name="prod_jml[]" class="form-control form-control-sm bg-white" {{ $i == 1 ? 'required' : '' }}></td>
                                    <td>
                                        <select name="prod_satuan[]" class="form-select form-select-sm bg-white" {{ $i == 1 ? 'required' : '' }}>
                                            <option value="">Pilih...</option>
                                            <option value="Kg">Kg</option>
                                            <option value="Liter">Liter</option>
                                            <option value="Pcs">Pcs</option>
                                            <option value="Paket">Paket</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="prod_nilai[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="text" name="prod_nib[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="text" name="prod_pirt[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="text" name="prod_halal[]" class="form-control form-control-sm bg-white"></td>
                                    <td class="align-middle">
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- TOMBOL TAMBAH PRODUK --}}
                    <div class="text-start mt-2 mb-2">
                        <button type="button" class="btn btn-success rounded-circle shadow-sm d-inline-flex justify-content-center align-items-center" id="btn-tambah-produk" style="width: 35px; height: 35px;" title="Tambah Baris Tabel">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>

                    {{-- TABEL 15 --}}
                    <label class="fw-bold mb-1 mt-2">15. Penjualan Perbulan <small class="text-muted fw-normal">(Otomatis Terisi dari Tabel 14)</small></label>
                    <div class="table-responsive bg-white rounded mb-3">
                        <table class="table table-bordered table-sm small text-center mb-0" id="table-penjualan">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 25%">Nama Produk</th>
                                    <th style="width: 25%">Tujuan Pemasaran</th>
                                    <th style="width: 15%">Jumlah</th>
                                    <th style="width: 15%">Satuan</th>
                                    <th style="width: 15%">Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-penjualan">
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" class="form-control form-control-sm bg-light border-0" readonly tabindex="-1"></td>
                                    <td><input type="text" name="penj_tujuan[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="number" name="penj_jml[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="text" name="penj_satuan[]" class="form-control form-control-sm bg-light border-0" readonly tabindex="-1"></td>
                                    <td><input type="number" name="penj_harga[]" class="form-control form-control-sm bg-white"></td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    {{-- TABEL 16 --}}
                    <label class="fw-bold mb-1 mt-2">16. Konsumsi dan Kebutuhan Bahan Baku <small class="text-muted fw-normal">(Otomatis Terisi dari Tabel 14)</small></label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0" id="table-bahan-baku">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" style="width: 5%; vertical-align: middle;">No</th>
                                    <th rowspan="2" style="width: 25%; vertical-align: middle;">Nama Produk</th>
                                    <th rowspan="2" style="width: 20%; vertical-align: middle;">Nama Bahan Baku</th>
                                    <th colspan="3" style="width: 30%">Bahan Baku</th>
                                    <th rowspan="2" style="width: 10%; vertical-align: middle;">Harga (Rp)</th>
                                    <th rowspan="2" style="width: 10%; vertical-align: middle;">Asal</th>
                                </tr>
                                <tr>
                                    <th>Konsumsi</th>
                                    <th>Kebutuhan</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-bahan-baku">
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" class="form-control form-control-sm bg-light border-0" readonly tabindex="-1"></td>
                                    <td><input type="text" name="bbaku_nama[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="number" name="bbaku_konsumsi[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="number" name="bbaku_kebutuhan[]" class="form-control form-control-sm bg-white"></td>
                                    <td>
                                        <select name="bbaku_satuan[]" class="form-select form-select-sm bg-white">
                                            <option value="">Pilih...</option>
                                            <option value="Kg">Kg</option>
                                            <option value="Gram">Gram</option>
                                            <option value="Liter">Liter</option>
                                            <option value="Meter">Meter</option>
                                            <option value="Lembar">Lembar</option>
                                            <option value="Pcs">Pcs</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="bbaku_harga[]" class="form-control form-control-sm bg-white"></td>
                                    <td><input type="text" name="bbaku_asal[]" class="form-control form-control-sm bg-white"></td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="wizard-step d-none" data-step="3">
                    <label class="fw-bold mb-2">17. Konsumsi Bahan Bakar</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 35%">Nama Bahan Bakar</th>
                                    <th style="width: 20%">Jumlah</th>
                                    <th style="width: 20%">Satuan</th>
                                    <th style="width: 20%">Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="bb_nama[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="number" name="bb_jml[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td>
                                        <select name="bb_sat[]" class="form-select form-select-sm bg-white">
                                            <option value="">Pilih...</option>
                                            <option value="Liter">Liter</option>
                                            <option value="Tabung">Tabung</option>
                                            <option value="Kg">Kg</option>
                                            <option value="kWh">kWh</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="bb_hrg[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <label class="fw-bold mt-4 mb-2">18. Jenis Mesin / Peralatan</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 30%">Nama Mesin</th>
                                    <th style="width: 20%">Kapasitas</th>
                                    <th style="width: 15%">Unit</th>
                                    <th style="width: 15%">Harga (Rp)</th>
                                    <th style="width: 15%">Perolehan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="m_nama[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="m_kap[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="number" name="m_unit[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="number" name="m_hrg[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td>
                                        <select name="m_per[]" class="form-select form-select-sm bg-white">
                                            <option value="">Pilih...</option>
                                            <option value="Mandiri">Mandiri</option>
                                            <option value="Bantuan">Bantuan</option>
                                        </select>
                                    </td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <label class="fw-bold mt-4 mb-2">19. Pembinaan / Bimtek yang pernah diterima</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 30%">Nama Penyelenggara</th>
                                    <th style="width: 30%">Instansi</th>
                                    <th style="width: 35%">Nama Tema</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="bim_penyelenggara[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="bim_instansi[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="bim_tema[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 4: RIWAYAT & DOKUMEN (No. 20 - 25)    -->
                <!-- ========================================== -->
                <div class="wizard-step d-none" data-step="4">
                    <label class="fw-bold mb-2">20. Pameran / Promosi yang pernah diikuti</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 30%">Nama Penyelenggara</th>
                                    <th style="width: 25%">Lokasi</th>
                                    <th style="width: 15%">Tahun</th>
                                    <th style="width: 25%">Tema</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="pro_penyelenggara[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="pro_lokasi[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="number" name="pro_tahun[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="pro_tema[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <label class="fw-bold mt-4 mb-2">21. Piagam / Penghargaan</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 50%">Instansi Penyelenggara</th>
                                    <th style="width: 45%">Nomor Sertifikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="pia_instansi[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="pia_nomor[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <label class="fw-bold mt-4 mb-2">22. Hak Kekayaan Intelektual (HKI)</label>
                    <div class="table-responsive bg-white rounded">
                        <table class="table table-bordered table-sm small text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 50%">HKI yang dimiliki</th>
                                    <th style="width: 45%">Nomor Sertifikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1; $i<=2; $i++) 
                                <tr>
                                    <td class="align-middle">{{$i}}</td>
                                    <td><input type="text" name="hki_nama[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                    <td><input type="text" name="hki_nomor[]" class="form-control form-control-sm bg-white" placeholder=""></td>
                                </tr> 
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4"><label class="fw-bold">23. Permasalahan yang dihadapi :</label><textarea name="masalah" class="form-control bg-white" rows="2">{{ old('masalah') }}</textarea></div>
                    <div class="mt-3"><label class="fw-bold">24. Kebutuhan untuk pengembangan :</label><textarea name="kebutuhan_dev" class="form-control bg-white" rows="2">{{ old('kebutuhan_dev') }}</textarea></div>

                    <div class="mt-4 p-3 bg-white rounded border border-secondary border-opacity-25">
                        <label class="fw-bold mb-3 text-danger"><i class="bi bi-file-earmark-arrow-up me-2"></i>25. Lampiran Dokumen (Upload) :</label>
                        <div class="ms-md-4">
                            <div class="row mb-3 align-items-center"><div class="col-12 col-md-4 small">Foto Produk Print Berwarna <span class="text-danger">*</span></div><div class="col-12 col-md-8"><input type="file" name="f_foto" class="form-control form-control-sm bg-white" required></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-12 col-md-4 small">Sample Kemasan</div><div class="col-12 col-md-8"><input type="file" name="f_kemasan" class="form-control form-control-sm bg-white"></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-12 col-md-4 small">Fotocopy KTP Pemilik <span class="text-danger">*</span></div><div class="col-12 col-md-8"><input type="file" name="f_ktp" class="form-control form-control-sm bg-white" required></div></div>
                            <div class="row mb-3 align-items-center"><div class="col-12 col-md-4 small">Fotocopy Legalitas (NIB/Dll) <span class="text-danger">*</span></div><div class="col-12 col-md-8"><input type="file" name="f_legalitas" class="form-control form-control-sm bg-white" required></div></div>
                            <div class="row align-items-center"><div class="col-12 col-md-4 small">Lainnya :</div><div class="col-12 col-md-8"><input type="file" name="f_lainnya" class="form-control form-control-sm bg-white"></div></div>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL NAVIGASI WIZARD --}}
                <div class="d-flex justify-content-between mt-5 pt-3 border-top border-secondary border-opacity-25">
                    <button type="button" class="btn btn-secondary shadow-none px-4 bg-white text-dark" id="prevBtn" style="display:none;"><i class="bi bi-arrow-left me-2"></i>Sebelumnya</button>
                    <button type="button" class="btn btn-success shadow-sm px-5 ms-auto" id="nextBtn">Lanjut<i class="bi bi-arrow-right ms-2"></i></button>
                    <button type="submit" class="btn btn-primary shadow-sm px-5 d-none ms-auto" id="submitBtn"><i class="bi bi-send-check me-2"></i>Kirim Formulir Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- Memanggil file JavaScript dari folder public/js/ --}}
    <script src="{{ asset('js/form-ikm.js') }}"></script>
@endpush