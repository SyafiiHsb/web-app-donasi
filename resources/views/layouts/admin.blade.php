<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'DonasiKita')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --hijau-tua: #1a6b3c; --hijau-muda: #28a745; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }

        /* Sidebar */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1a6b3c 0%, #155c33 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            overflow-y: auto;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        #sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.3s;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }
        #sidebar .nav-link i { width: 20px; }

        /* Main content */
        #content {
            margin-left: 260px;
            min-height: 100vh;
        }
        .topbar {
            background: white;
            padding: 12px 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 20px;
            color: white;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .table th { background-color: #f8f9fa; font-weight: 600; }

        /* Mobile responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- ===================== SIDEBAR ===================== --}}
    <nav id="sidebar">
        <div class="sidebar-header">
            <h5 class="text-white fw-bold mb-0">
                <i class="bi bi-heart-fill me-2"></i>DonasiKita
            </h5>
            <small class="text-white-50">Panel Administrator</small>
        </div>

        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>

            <li class="px-3 py-2">
                <small class="text-white-50 text-uppercase fw-bold" style="font-size:0.7rem;">KAMPANYE</small>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}"
                   href="{{ route('admin.campaigns.index') }}">
                    <i class="bi bi-megaphone me-2"></i>Campaign
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"
                   href="{{ route('admin.requests.index') }}">
                    <i class="bi bi-inbox me-2"></i>Request Campaign
                    @php
                        $pendingCount = \App\Models\CampaignRequest::where('status','pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="badge bg-warning text-dark float-end">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>

            <li class="px-3 py-2">
                <small class="text-white-50 text-uppercase fw-bold" style="font-size:0.7rem;">TRANSAKSI</small>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}"
                   href="{{ route('admin.donations.index') }}">
                    <i class="bi bi-cash-stack me-2"></i>Donasi
                    @php
                        $pendingDonations = \App\Models\Donation::where('status','pending')->count();
                    @endphp
                    @if($pendingDonations > 0)
                        <span class="badge bg-warning text-dark float-end">{{ $pendingDonations }}</span>
                    @endif
                </a>
            </li>

            <li class="px-3 py-2">
                <small class="text-white-50 text-uppercase fw-bold" style="font-size:0.7rem;">LAPORAN</small>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                   href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                </a>
            </li>

            <li class="px-3 py-2 mt-3">
                <hr style="border-color: rgba(255,255,255,0.2);">
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="bi bi-house me-2"></i>Ke Website
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent text-start w-100" style="color: rgba(255,100,100,0.9);">
                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- ===================== MAIN CONTENT ===================== --}}
    <div id="content">
        {{-- Top Bar --}}
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-semibold text-muted">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-person-circle me-2 text-success fs-5"></i>
                <span class="fw-semibold">{{ Auth::user()->name }}</span>
                <span class="badge bg-success ms-2">Admin</span>
            </div>
        </div>

        <div class="p-4">
            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Konten halaman admin --}}
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar untuk mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>