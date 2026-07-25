{{-- =============================================== --}}
{{-- MODAL LENGKAPI PROFIL (COLORFUL COMPACT UI) --}}
{{-- =============================================== --}}
<div class="modal fade" id="modalLengkapiProfil" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 premium-modal rounded-4">
            
            {{-- Header Modal Gradient Emerald --}}
            <div class="modal-header premium-header text-white rounded-top-4 border-0 shadow-sm py-3">
                <h6 class="modal-title fw-bold m-0"><i class="bi bi-person-bounding-box me-2"></i> Lengkapi Identitas Diri</h6>
            </div>
            
            <form action="{{ route('profile.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <div class="bg-light text-success rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Langkah Wajib Pendaftaran</h6>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Silakan isi data diri secara lengkap dan valid sesuai KTP.</p>
                        </div>
                    </div>
        
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm rounded-3 border-0 bg-danger text-white py-2">
                            <ul class="mb-0 small fw-semibold">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        {{-- NAMA: Biru Pastel --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Nama Lengkap</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text border-end-0 py-1 icon-nama"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama_lengkap" class="form-control border-start-0 py-2 input-nama" value="{{ old('nama_lengkap') }}" placeholder="Sesuai KTP" required>
                            </div>
                        </div>
                        
                        {{-- NIK: Ungu Pastel --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Nomor Induk Kependudukan</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text border-end-0 py-1 icon-nik"><i class="bi bi-credit-card-2-front"></i></span>
                                <input type="text" name="nik" maxlength="16" class="form-control border-start-0 py-2 input-nik" value="{{ old('nik') }}" placeholder="16 Digit NIK" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                            </div>
                        </div>
                        
                        {{-- WA: Hijau Pastel --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text border-end-0 py-1 icon-wa"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" name="phone_number" class="form-control border-start-0 py-2 input-wa" value="{{ old('phone_number') }}" placeholder="Contoh: 081234567890" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                            </div>
                        </div>

                        {{-- TEMPAT LAHIR: Oranye Pastel --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Tempat Lahir</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text border-end-0 py-1 icon-tempat"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="tempat_lahir" class="form-control border-start-0 py-2 input-tempat" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Batam" required>
                            </div>
                        </div>
                        
                        {{-- TANGGAL LAHIR: Tosca Pastel --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Tanggal Lahir</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text border-end-0 py-1 icon-tgl"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" name="tanggal_lahir" class="form-control border-start-0 py-2 input-tgl text-muted" value="{{ old('tanggal_lahir') }}" required>
                            </div>
                        </div>

                        {{-- JENIS KELAMIN (Tetap gaya modern bawaan) --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small text-uppercase d-block mb-2" style="font-size: 0.75rem;">Jenis Kelamin</label>
                            <div class="d-flex gap-2">
                                <div class="form-check custom-radio-box flex-fill m-0 p-0">
                                    <input class="form-check-input d-none" type="radio" name="jenis_kelamin" id="jk_pria" value="Pria" {{ old('jenis_kelamin') == 'Pria' ? 'checked' : '' }} required>
                                    <label class="form-check-label w-100 text-center py-2 rounded-3 shadow-sm border fw-bold text-secondary transition-all m-0" for="jk_pria">
                                        <i class="bi bi-gender-male fs-5 me-1 text-primary"></i> Pria
                                    </label>
                                </div>
                                <div class="form-check custom-radio-box flex-fill m-0 p-0">
                                    <input class="form-check-input d-none" type="radio" name="jenis_kelamin" id="jk_wanita" value="Wanita" {{ old('jenis_kelamin') == 'Wanita' ? 'checked' : '' }}>
                                    <label class="form-check-label w-100 text-center py-2 rounded-3 shadow-sm border fw-bold text-secondary transition-all m-0" for="jk_wanita">
                                        <i class="bi bi-gender-female fs-5 me-1 text-danger"></i> Wanita
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- ALAMAT: Pink Pastel --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small text-uppercase mb-1" style="font-size: 0.75rem;">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" class="form-control shadow-sm rounded-3 py-2 input-alamat" rows="2" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan..." required>{{ old('alamat_lengkap') }}</textarea>
                        </div>
                    </div>
                
                </div>
                <div class="modal-footer bg-light rounded-bottom-4 border-top-0 py-2 px-4 justify-content-end">
                    <button type="submit" class="btn premium-btn rounded-pill px-4 py-2 shadow-sm fw-bold text-uppercase tracking-wide" style="font-size: 0.85rem;">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    /* ========================================================= */
    /* MODAL PREMIUM UI (GLASSMORPHISM & EMERALD)                */
    /* ========================================================= */
    .modal-backdrop.show {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        background-color: rgba(15, 23, 42, 0.6) !important;
        opacity: 1 !important;
    }

    .premium-modal {
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid rgba(16, 185, 129, 0.2);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
    }

    .premium-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    /* ========================================================= */
    /* WARNA PASTEL KHUSUS KOLOM INPUT                           */
    /* ========================================================= */
    .form-control { font-size: 0.95rem; }

    /* 1. Nama Lengkap (Biru) */
    .input-nama { background-color: #eff6ff !important; border-color: #bfdbfe !important; }
    .icon-nama { background-color: #eff6ff !important; border-color: #bfdbfe !important; color: #3b82f6 !important; }
    .input-nama:focus { border-color: #3b82f6 !important; box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15) !important; background-color: #ffffff !important; }

    /* 2. NIK (Ungu) */
    .input-nik { background-color: #faf5ff !important; border-color: #e9d5ff !important; }
    .icon-nik { background-color: #faf5ff !important; border-color: #e9d5ff !important; color: #a855f7 !important; }
    .input-nik:focus { border-color: #a855f7 !important; box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.15) !important; background-color: #ffffff !important; }

    /* 3. WhatsApp (Hijau) */
    .input-wa { background-color: #f0fdf4 !important; border-color: #bbf7d0 !important; }
    .icon-wa { background-color: #f0fdf4 !important; border-color: #bbf7d0 !important; color: #22c55e !important; }
    .input-wa:focus { border-color: #22c55e !important; box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.15) !important; background-color: #ffffff !important; }

    /* 4. Tempat Lahir (Oranye/Kuning) */
    .input-tempat { background-color: #fffbeb !important; border-color: #fde68a !important; }
    .icon-tempat { background-color: #fffbeb !important; border-color: #fde68a !important; color: #f59e0b !important; }
    .input-tempat:focus { border-color: #f59e0b !important; box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.15) !important; background-color: #ffffff !important; }

    /* 5. Tanggal Lahir (Tosca) */
    .input-tgl { background-color: #f0fdfa !important; border-color: #99f6e4 !important; }
    .icon-tgl { background-color: #f0fdfa !important; border-color: #99f6e4 !important; color: #14b8a6 !important; }
    .input-tgl:focus { border-color: #14b8a6 !important; box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.15) !important; background-color: #ffffff !important; }

    /* 6. Alamat (Pink) */
    .input-alamat { background-color: #fff1f2 !important; border-color: #fecdd3 !important; }
    .input-alamat:focus { border-color: #f43f5e !important; box-shadow: 0 0 0 0.2rem rgba(244, 63, 94, 0.15) !important; background-color: #ffffff !important; }

    /* ========================================================= */
    /* CUSTOM RADIO & BUTTONS                                    */
    /* ========================================================= */
    .custom-radio-box label {
        background-color: #f8fafc;
        cursor: pointer;
        font-size: 0.9rem;
    }
    .custom-radio-box input[type="radio"]:checked + label {
        border-color: #10b981 !important;
        background-color: #ecfdf5 !important;
        color: #059669 !important;
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.1);
    }

    .premium-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    .premium-btn:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var needsCompletion = @json($needsProfileCompletion ?? false);
        var hasErrors = @json($errors->any());

        var isPelakuIKM = @json(auth()->check() && auth()->user()->role == 'pelaku_ikm');

        if (isPelakuIKM && (needsCompletion || hasErrors)) {
            var modalElement = document.getElementById('modalLengkapiProfil');
            if (modalElement) {
                var myModal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false
                });
                myModal.show();
            }
        }
    });
</script>