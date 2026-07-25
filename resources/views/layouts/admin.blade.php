<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','Admin Panel')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* KUNCI 1: Kunci layar utama agar tidak ikut tergulung */
body {
    background: #f9fafb;
    font-family: 'Poppins', sans-serif;
    overflow: hidden; 
    margin: 0;
}

.layout-wrapper {
    display: flex;
    height: 100vh;
    width: 100vw;
}

/* ========================================================= */
/* SIDEBAR                                                   */
/* ========================================================= */
.sidebar {
    width: 250px;
    height: 100vh; /* Pastikan tinggi sidebar 100% layar */
    background-color: #1e293b;
    padding: 20px 12px;
    color: white;
    overflow-y: auto; /* KUNCI 2: Sidebar punya scroll-nya sendiri */
}

/* Mempercantik Scrollbar di Sidebar */
.sidebar::-webkit-scrollbar { width: 6px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 10px; }
.sidebar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }

.brand { text-align: center; margin-bottom: 25px; }
.brand img { width: 60px; }
.brand h5 { font-weight: 600; margin-top: 12px; color: #f8fafc; font-size: 1.1rem; }

.nav-section {
    font-size: 10px;
    text-transform: uppercase;
    opacity: 0.7;
    margin: 20px 15px 8px;
    color: #94a3b8;
    letter-spacing: 1px;
    font-weight: 600;
}
.nav-link {
    color: #cbd5e1;
    border-radius: 8px;
    padding: 10px 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.25s ease;
    font-size: 0.95rem;
    margin-bottom: 4px;
}
.nav-link:hover {
    background: rgba(255, 255, 255, 0.05);
    color: #fff;
    transform: translateX(4px);
}
.nav-link.active {
    background: #0d6efd;
    color: #ffffff;
    font-weight: 500;
    box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
}
.nav-link i { font-size: 1.15rem; }

/* ========================================================= */
/* KONTEN UTAMA (Sisi Kanan)                                 */
/* ========================================================= */
.content-wrapper {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    height: 100vh; /* KUNCI 3: Pastikan bungkus kanan pas 1 layar */
    min-width: 0;
}

header {
    background: white;
    border-bottom: 1px solid #e5e7eb;
    padding: 14px 24px;
    z-index: 1000;
}

/* KUNCI 4: Hanya bagian <main> yang bisa digulir */
main {
    flex-grow: 1;
    overflow-y: auto; 
    padding: 1.5rem;
}

/* Mempercantik Scrollbar di Konten Utama */
main::-webkit-scrollbar { width: 8px; }
main::-webkit-scrollbar-track { background: #f1f5f9; }
main::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
main::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

/* CUSTOM DROPDOWN */
.dropdown-menu {
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    border-radius: 12px;
}
.dropdown-item {
    padding: 10px 20px;
    font-size: 0.9rem;
    transition: 0.2s;
}
.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #0d6efd;
}
</style>

@stack('styles')
</head>

<body>
<div class="layout-wrapper">

    {{-- SIDEBAR KIRI --}}
    <div class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" onerror="this.style.display='none'">
            <h5>SIMBA IKM<br><small class="opacity-75" style="font-size: 0.75rem; font-weight: normal;">Admin Panel</small></h5>
        </div>

        <div class="nav-section">Main</div>
        <ul class="nav flex-column">
            <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        </ul>

        <div class="nav-section">Pengajuan</div>
        <ul class="nav flex-column">
            @php
                $latestSubmission = \App\Models\Submission::latest('id')->first();
                $lastSeenId = session('last_seen_submission_id', 0);
                $hasNewSubmission = $latestSubmission && $latestSubmission->id > $lastSeenId;
            @endphp

            <li>
                <a href="{{ route('admin.pengajuan') }}" class="nav-link {{ request()->routeIs('admin.pengajuan')?'active':'' }} justify-content-between">
                    <div class="d-flex align-items-center" style="gap:12px;">
                        <i class="bi bi-file-earmark-check"></i> Verifikasi
                    </div>
                    
                    @if($hasNewSubmission && !request()->routeIs('admin.pengajuan'))
                        <span class="badge bg-danger rounded-pill shadow-sm" style="font-size: 0.65rem; padding: 0.35em 0.6em;">Baru</span>
                    @endif
                </a>
            </li>

            <li><a href="{{ route('admin.dataterverifikasi') }}" class="nav-link {{ request()->routeIs('admin.dataterverifikasi')?'active':'' }}"><i class="bi bi-patch-check"></i> Data Final</a></li>
        </ul>

        <div class="nav-section">Laporan</div>
        <ul class="nav flex-column">
            <li><a href="{{ route('admin.databaseikm') }}" class="nav-link {{ request()->routeIs('admin.databaseikm')?'active':'' }}"><i class="bi bi-database"></i> Database IKM</a></li>
            <li><a href="{{ route('admin.histori') }}" class="nav-link {{ request()->routeIs('admin.histori')?'active':'' }}"><i class="bi bi-clock-history"></i> Histori</a></li>
            <li><a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan')?'active':'' }}"><i class="bi bi-bar-chart-line"></i> Laporan</a></li>
        </ul>
    </div>

    {{-- KONTEN KANAN --}}
    <div class="content-wrapper">
        <header class="d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <h6 class="fw-bold mb-0">@yield('page-title','Dashboard')</h6>
                <small class="text-muted">@yield('page-desc')</small>
            </div>

            <div class="dropdown">
                <a class="dropdown-toggle text-decoration-none text-dark d-flex align-items-center gap-2 shadow-sm bg-light px-3 py-2 rounded-pill" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5 text-primary"></i> 
                    <span class="fw-semibold">Admin</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><h6 class="dropdown-header">Kontrol Panel</h6></li>
                    
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people text-primary"></i> Manajemen Pengguna
                        </a>
                    </li>
                    
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.profile') }}">
                            <i class="bi bi-person-badge text-primary"></i> Profil Saya
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>
                    
                    <li>
                        <a class="dropdown-item text-danger d-flex align-items-center gap-2" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                    </li>
                </ul>
            </div>
        </header>

        <main>
            @yield('content')
        </main>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>