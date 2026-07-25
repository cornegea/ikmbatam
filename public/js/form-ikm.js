document.addEventListener("DOMContentLoaded", function() {
    // ==========================================
    // 1. DATA KELURAHAN SE-KOTA BATAM
    // ==========================================
    const dataKelurahan = {
        "Batam Kota": ["Baloi Permai", "Belian", "Sukajadi", "Sungai Panas", "Taman Baloi", "Teluk Tering"],
        "Batu Aji": ["Bukit Tempayan", "Bulan Mulia", "Kibing", "Tanjung Uncang"],
        "Batu Ampar": ["Batu Merah", "Kampung Seraya", "Tanjung Sengkuang", "Sungai Jodoh"],
        "Belakang Padang": ["Kasu", "Pecong", "Pemping", "Pulau Terong", "Sekanak Raya", "Tanjung Sari"],
        "Bengkong": ["Bengkong Indah", "Bengkong Laut", "Sadai", "Tanjung Buntung"],
        "Bulang": ["Batu Legong", "Bulang Lintang", "Pantai Gelam", "Pulau Buluh", "Setokok", "Temoyong"],
        "Galang": ["Air Raja", "Galang Baru", "Karas", "Pulau Abang", "Rempang Cate", "Sembulang", "Sijantung", "Subang Mas"],
        "Lubuk Baja": ["Baloi Indah", "Batu Selicin", "Lubuk Baja Kota", "Pelita", "Tanjung Uma"],
        "Nongsa": ["Batu Besar", "Kabil", "Ngenang", "Sambau"],
        "Sagulung": ["Sagulung Kota", "Sungai Binti", "Sungai Langkai", "Sungai Lekop", "Sungai Pelunggut", "Tembesi"],
        "Sei Beduk": ["Duriangkang", "Muka Kuning", "Mangkubumi", "Tanjung Piayu"],
        "Sekupang": ["Patam Lestari", "Sungai Harapan", "Tanjung Pinggir", "Tanjung Riau", "Tiban Baru", "Tiban Indah", "Tiban Lama"]
    };

    // ==========================================
    // 2. LOGIKA DEPENDENT DROPDOWN ALAMAT
    // ==========================================
    const kecSelect = document.getElementById('kecamatanSelect');
    const kelSelect = document.getElementById('kelurahanSelect');

    if(kecSelect && kelSelect) {
        kecSelect.addEventListener('change', function() {
            const selectedKec = this.value;
            kelSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';

            if (selectedKec && dataKelurahan[selectedKec]) {
                dataKelurahan[selectedKec].forEach(function(kel) {
                    const opt = document.createElement('option');
                    opt.value = kel;
                    opt.text = kel;
                    kelSelect.add(opt);
                });
            }
        });
        
        const oldKecamatan = kecSelect.getAttribute('data-old-kec');
        const oldKelurahan = kelSelect.getAttribute('data-old-kel');

        if(oldKecamatan) {
            kecSelect.value = oldKecamatan;
            kecSelect.dispatchEvent(new Event('change'));
            setTimeout(() => { kelSelect.value = oldKelurahan; }, 100);
        }
    }

    // ==========================================
    // ==========================================
    // 3. LOGIKA NAVIGASI WIZARD (STEP-BY-STEP) DENGAN VALIDASI
    // ==========================================
    let currentStep = 1;
    const totalSteps = 4;
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    function showStep(n) {
        document.querySelectorAll('.wizard-step').forEach(el => {
            el.classList.add('d-none');
            el.style.opacity = "0";
        });
        
        const activeStep = document.querySelector(`.wizard-step[data-step="${n}"]`);
        if(activeStep) {
            activeStep.classList.remove('d-none');
            setTimeout(() => { activeStep.style.opacity = "1"; }, 50);
        }

        if(prevBtn) prevBtn.style.display = n === 1 ? 'none' : 'inline-block';
        if(nextBtn) nextBtn.style.display = n === totalSteps ? 'none' : 'inline-block';
        if(submitBtn) submitBtn.classList.toggle('d-none', n !== totalSteps);
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    if(nextBtn) {
        nextBtn.addEventListener('click', () => { 
            // 1. Cari Step yang sedang aktif sekarang
            const activeStepElement = document.querySelector(`.wizard-step[data-step="${currentStep}"]`);
            
            // 2. Cari semua input/select yang wajib (required) di Step ini
            const requiredElements = activeStepElement.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            // 3. Cek satu per satu
            for (let el of requiredElements) {
                if (!el.checkValidity()) {
                    el.reportValidity(); // Memunculkan peringatan bawaan browser
                    isValid = false;
                    break; // Hentikan pengecekan dan jangan lanjut ke step berikutnya
                }
            }

            // 4. Jika semua valid, baru boleh lanjut
            if (isValid && currentStep < totalSteps) { 
                currentStep++; 
                showStep(currentStep); 
            } 
        });
    }

    if(prevBtn) {
        prevBtn.addEventListener('click', () => { 
            if (currentStep > 1) { 
                currentStep--; 
                showStep(currentStep); 
            } 
        });
    }
    // ==========================================
    // 4. KALKULASI OTOMATIS TENAGA KERJA
    // ==========================================
    const tkl = document.querySelector('input[name="tk_l"]');
    const tkp = document.querySelector('input[name="tk_p"]');
    const tkt = document.querySelector('input[name="tk_total"]');
    
    if(tkl && tkp && tkt) {
        const hitungTotal = () => { tkt.value = (parseInt(tkl.value) || 0) + (parseInt(tkp.value) || 0); };
        tkl.addEventListener('input', hitungTotal);
        tkp.addEventListener('input', hitungTotal);
    }

    // ==========================================
    // 5. LOGIKA TAMPIL/SEMBUNYI KUBE
    // ==========================================
    const radioKube = document.querySelectorAll('input[name="is_kube"]');
    const kubeDetailSection = document.getElementById('kube_detail_section');

    if(radioKube && kubeDetailSection) {
        radioKube.forEach(radio => {
            radio.addEventListener('change', function() {
                if(this.value === 'Ya') {
                    kubeDetailSection.classList.remove('d-none');
                } else {
                    kubeDetailSection.classList.add('d-none');
                    kubeDetailSection.querySelectorAll('input').forEach(input => input.value = '');
                }
            });
        });
    }

    // ==========================================
    // 6. LOGIKA TABEL PRODUK DINAMIS
    // ==========================================
    const tbodyProduk = document.getElementById('tbody-produk');
    const tbodyPenjualan = document.getElementById('tbody-penjualan');
    const tbodyBahanBaku = document.getElementById('tbody-bahan-baku');
    const btnTambahProduk = document.getElementById('btn-tambah-produk');

    function initExistingRows() {
        if(!tbodyProduk) return;
        const rowsProduk = tbodyProduk.querySelectorAll('tr');
        const rowsPenjualan = tbodyPenjualan.querySelectorAll('tr');
        const rowsBahanBaku = tbodyBahanBaku.querySelectorAll('tr');

        rowsProduk.forEach((row, index) => {
            const rowId = `row-${Date.now()}-${index}`; 
            row.setAttribute('data-row-id', rowId);
            
            row.querySelector('input[name="prod_nama[]"]').classList.add('sync-trigger-nama');
            const satSelect = row.querySelector('select[name="prod_satuan[]"]');
            if(satSelect) satSelect.classList.add('sync-trigger-satuan');
            
            if(rowsPenjualan[index]) {
                rowsPenjualan[index].setAttribute('data-row-id', rowId);
                const inputPenjNama = rowsPenjualan[index].querySelectorAll('td')[1].querySelector('input');
                const inputPenjSat = rowsPenjualan[index].querySelectorAll('td')[4].querySelector('input');
                if(inputPenjNama) inputPenjNama.classList.add('sync-target-nama');
                if(inputPenjSat) inputPenjSat.classList.add('sync-target-satuan');
            }
            if(rowsBahanBaku[index]) {
                rowsBahanBaku[index].setAttribute('data-row-id', rowId);
                const inputBakuNama = rowsBahanBaku[index].querySelectorAll('td')[1].querySelector('input');
                if(inputBakuNama) inputBakuNama.classList.add('sync-target-nama');
            }
        });
        updateRowNumbers();
    }

    function addRow() {
        const rowId = `row-${Date.now()}`;

        // --- Tabel 14 (Produk) ---
        const trProduk = document.createElement('tr');
        trProduk.setAttribute('data-row-id', rowId);
        trProduk.innerHTML = `
            <td class="row-number align-middle"></td>
            <td><input type="text" name="prod_nama[]" class="form-control form-control-sm bg-white sync-trigger-nama" required></td>
            <td><input type="number" name="prod_jml[]" class="form-control form-control-sm bg-white" required></td>
            <td>
                <select name="prod_satuan[]" class="form-select form-select-sm bg-white sync-trigger-satuan">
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
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus"><i class="bi bi-trash"></i></button>
            </td>
        `;
        tbodyProduk.appendChild(trProduk);

        // --- Tabel 15 (Penjualan) ---
        const trPenjualan = document.createElement('tr');
        trPenjualan.setAttribute('data-row-id', rowId);
        trPenjualan.innerHTML = `
            <td class="row-number align-middle"></td>
            <td><input type="text" class="form-control form-control-sm bg-light border-0 sync-target-nama" readonly tabindex="-1"></td>
            <td><input type="text" name="penj_tujuan[]" class="form-control form-control-sm bg-white"></td>
            <td><input type="number" name="penj_jml[]" class="form-control form-control-sm bg-white"></td>
            <td><input type="text" name="penj_satuan[]" class="form-control form-control-sm bg-light border-0 sync-target-satuan" readonly tabindex="-1"></td>
            <td><input type="number" name="penj_harga[]" class="form-control form-control-sm bg-white"></td>
        `;
        tbodyPenjualan.appendChild(trPenjualan);

        // --- Tabel 16 (Bahan Baku) ---
        const trBahanBaku = document.createElement('tr');
        trBahanBaku.setAttribute('data-row-id', rowId);
        trBahanBaku.innerHTML = `
            <td class="row-number align-middle"></td>
            <td><input type="text" class="form-control form-control-sm bg-light border-0 sync-target-nama" readonly tabindex="-1"></td>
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
        `;
        tbodyBahanBaku.appendChild(trBahanBaku);

        updateRowNumbers();
    }

    function updateRowNumbers() {
        const containers = [tbodyProduk, tbodyPenjualan, tbodyBahanBaku];
        containers.forEach(tbody => {
            if(!tbody) return;
            const rows = tbody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                const tdNum = row.querySelector('.row-number');
                if(tdNum) tdNum.innerText = index + 1;

                if(tbody === tbodyProduk) {
                    const btnHapus = row.querySelector('.btn-hapus');
                    if(btnHapus) {
                        if(rows.length <= 2) {
                            btnHapus.setAttribute('disabled', 'disabled');
                            btnHapus.classList.add('opacity-50');
                        } else {
                            btnHapus.removeAttribute('disabled');
                            btnHapus.classList.remove('opacity-50');
                        }
                    }
                }
            });
        });
    }

    if(tbodyProduk) {
        tbodyProduk.addEventListener('input', function(e) {
            if(e.target.classList.contains('sync-trigger-nama')) {
                const rowId = e.target.closest('tr').getAttribute('data-row-id');
                const newValue = e.target.value;
                document.querySelectorAll(`tr[data-row-id="${rowId}"] .sync-target-nama`).forEach(input => {
                    input.value = newValue;
                });
            }
        });

        tbodyProduk.addEventListener('change', function(e) {
            if(e.target.classList.contains('sync-trigger-satuan')) {
                const rowId = e.target.closest('tr').getAttribute('data-row-id');
                const newValue = e.target.value;
                document.querySelectorAll(`tr[data-row-id="${rowId}"] .sync-target-satuan`).forEach(input => {
                    input.value = newValue;
                });
            }
        });

        tbodyProduk.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-hapus');
            if(btn && !btn.hasAttribute('disabled')) {
                const tr = btn.closest('tr');
                const rowId = tr.getAttribute('data-row-id');
                document.querySelectorAll(`tr[data-row-id="${rowId}"]`).forEach(row => row.remove());
                updateRowNumbers();
            }
        });
    }

    if(btnTambahProduk) btnTambahProduk.addEventListener('click', addRow);

    initExistingRows();
    showStep(currentStep);
});