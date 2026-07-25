<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Admin Panel | SPI Batam' }}</title>
  
  {{-- Bootstrap & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background:#f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .sidebar { width:250px; min-height:100vh; background:#198754; }
    .sidebar .nav-link { color:white; border-radius:8px; padding:10px 15px; transition:0.3s; }
    .sidebar .nav-link:hover { background:#157347; }
    .sidebar .nav-link.active { background:#20c997; font-weight:bold; border-left:4px solid white; }
    
    .header { 
        background:white; 
        padding:12px 20px; 
        box-shadow:0 2px 4px rgba(0,0,0,0.05); 
        display:flex; 
        justify-content:space-between; 
        align-items:center;
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    
    .header .dropdown-toggle::after { display: none; }
    .header .dropdown-menu {
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border: none;
    }
    .header .dropdown-item { display: flex; align-items: center; padding: 0.7rem 1rem; }
    .header .dropdown-item i { width: 25px; }

    /* Gaya Khusus untuk Badge Notifikasi */
    .notif-badge {
        font-size: 0.65rem;
        padding: 0.35em 0.5em;
        transform: translate(20%, -20%);
    }
  </style>
</head>
<body>
  <div class="d-flex">
    
    {{-- Sidebar (Pastikan file partials/sidebar.blade.php Anda berisi menu Admin) --}}
    @include('partials.sidebar')

    {{-- Main Content Area --}}
    <div class="flex-grow-1" style="min-width: 0;">
      
      {{-- Header --}}
      <div class="header">
        <h5 class="mb-0 fw-bold text-success">{{ $title ?? 'Dashboard Admin' }}</h5>
        
        <div class="d-flex align-items-center">
          
          {{-- LOGIKA NOTIFIKASI LONCENG KHUSUS ADMIN --}}
          <div class="dropdown me-3">
            <a href="#" class="text-secondary position-relative" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell fs-5"></i>
                
                @php
                    // Admin menghitung SEMUA pengajuan yang berstatus "Menunggu Verifikasi"
                    $pendingCount = \App\Models\Submission::where('status', 'Menunggu Verifikasi')->count();
                @endphp

                @if($pendingCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>
            
            <ul class="dropdown-menu dropdown-menu-end shadow mt-3 py-0 overflow-hidden" aria-labelledby="notifDropdown" style="width: 320px;">
                <li class="px-3 py-3 fw-bold bg-light border-bottom">Notifikasi Masuk</li>
                
                <div style="max-height: 350px; overflow-y: auto;">
                    @if($pendingCount > 0)
                        <li>
                            <a class="dropdown-item py-3 border-bottom" href="{{ route('admin.pengajuan') }}">
                                <div class="d-flex align-items-start">
                                    <div class="bg-warning bg-opacity-10 p-2 rounded-circle me-3">
                                        <i class="bi bi-inbox-fill text-warning"></i>
                                    </div>
                                    <div style="white-space: normal;">
                                        <small class="d-block fw-bold text-dark">Ada {{ $pendingCount }} Antrean IKM Baru!</small>
                                        <small class="text-muted">Menunggu proses verifikasi dokumen dan validasi oleh Anda.</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @else
                        <li class="p-5 text-center">
                            <i class="bi bi-check-circle text-success d-block fs-1 mb-2"></i>
                            <p class="text-muted small mb-0">Semua pengajuan sudah dikerjakan. Tidak ada antrean.</p>
                        </li>
                    @endif
                </div>
                <li class="bg-light text-center py-2">
                    <a href="{{ route('admin.pengajuan') }}" class="text-success small fw-bold text-decoration-none">Buka Antrean Verifikasi</a>
                </li>
            </ul>
          </div>
          {{-- END NOTIFIKASI ADMIN --}}

          {{-- Dropdown Profile User --}}
          <div class="dropdown border-start ps-3">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->username ?? 'Admin') }}&background=198754&color=fff" class="rounded-circle me-2" width="35" height="35" alt="avatar">
              <div class="d-none d-md-block">
                  <small class="d-block text-dark fw-bold lh-1">{{ Auth::user()->username ?? 'Administrator' }}</small>
                  <small class="text-muted" style="font-size: 0.7rem;">Disperindag Batam</small>
              </div>
            </a>

            <ul class="dropdown-menu dropdown-menu-end mt-3 shadow">
              <li>
                <div class="dropdown-header">
                    <h6 class="mb-0 text-dark">{{ Auth::user()->email ?? 'admin@disperindag.go.id' }}</h6>
                </div>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                  <i class="bi bi-people me-2 text-success"></i> Manajemen Pengguna
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                  <i class="bi bi-person-circle me-2 text-success"></i> Profil Admin
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
              </li>
            </ul>
          </div>
          {{-- End Dropdown Profile --}}

        </div>
      </div>

      {{-- Page Content Wrapper --}}
      <div class="p-4">
        @yield('content')
      </div>

    </div>
  </div>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>