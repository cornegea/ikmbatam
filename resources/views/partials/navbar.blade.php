<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3 sticky-top">
    <div class="container-fluid p-0">
        
        {{-- Judul Halaman Dinamis (Menerima dari @section('page_title') di masing-masing view) --}}
        <h5 class="fw-bold mb-0 text-success">@yield('page_title', 'SIMBA IKM')</h5>

        {{-- Bagian Kanan Navbar --}}
        <div class="d-flex align-items-center ms-auto">
            
            {{-- Tombol Notifikasi --}}
            <button class="btn btn-light position-relative rounded-circle me-3 border-0 bg-transparent p-2">
                <i class="bi bi-bell fs-5 text-muted"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                    <span class="visually-hidden">New alerts</span>
                </span>
            </button>

            {{-- Pemisah Garis Vertikal --}}
            <div class="vr mx-2 text-muted" style="height: 30px;"></div>

            {{-- Profil / Dropdown User --}}
            <div class="dropdown ms-3">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    
                    @php
                        // Mengambil data username dari database untuk user yang sedang login
                        $namaUser = Auth::user()->username ?? 'User';
                        // Membuat inisial otomatis (2 huruf pertama)
                        $inisial = strtoupper(substr($namaUser, 0, 2));
                    @endphp

                    {{-- Inisial Nama Otomatis --}}
                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-2 shadow-sm" style="width: 38px; height: 38px; font-weight: bold;">
                        {{ $inisial }}
                    </div>
                    
                    <div class="d-none d-md-block text-start">
                        <p class="mb-0 fw-semibold lh-1">{{ $namaUser }}</p>
                        
                        {{-- Logika status/role dinamis --}}
                        <small class="text-muted" style="font-size: 12px;">
                            {{ Auth::user()->role === 'admin' ? 'Disperindag Batam' : 'Pelaku Usaha IKM' }}
                        </small>
                    </div>
                </a>
                
                {{-- Isi Dropdown Menu --}}
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="dropdownUser">
                    <li><h6 class="dropdown-header">Manajemen Akun</h6></li>
                    <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        {{-- Form Logout --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
            
        </div>
    </div>
</nav>