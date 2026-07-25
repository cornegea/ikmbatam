<div class="sidebar d-flex flex-column p-3 text-white shadow-sm" style="width: 280px; min-width: 280px; flex-shrink: 0; min-height: 100vh; background-color: #2c3e50;">

    <div class="text-center mb-4 mt-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" width="80" class="mb-2 bg-white rounded-circle p-1">
        <h5 class="m-0 fw-bold mt-2">SIMBA IKM</h5>
        <small class="text-white-50">Sistem Manajemen Binaan IKM</small>
    </div>

    <ul class="nav nav-pills flex-column mb-auto mt-3">
        
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" 
               class="nav-link text-white d-flex align-items-center mb-2 {{ request()->routeIs('dashboard') ? 'active bg-primary shadow-sm' : '' }}">
                <i class="bi bi-grid me-3"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('pengajuan.index') }}" 
               class="nav-link text-white d-flex align-items-center mb-2 {{ request()->routeIs('pengajuan*') ? 'active bg-primary shadow-sm' : '' }}">
                <i class="bi bi-file-earmark-text me-3"></i> Pengajuan Saya
            </a>
        </li>

    </ul>

</div>