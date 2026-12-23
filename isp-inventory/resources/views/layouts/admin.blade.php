<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Inventaris ISP') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --isp-sidebar-bg: #0f172a;
            --isp-sidebar-width: 260px;
        }

        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--isp-sidebar-width);
            min-height: 100vh;
            background-color: var(--isp-sidebar-bg);
            color: #cbd5e1;
            flex-shrink: 0;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.6rem 0.85rem;
            margin-bottom: 0.15rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.925rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(59, 130, 246, 0.22);
            color: #ffffff;
        }

        .sidebar-section {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0.9rem 0.85rem 0.35rem;
            font-weight: 700;
        }

        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .stat-card {
            border: 0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="d-flex">
        {{-- Sidebar Desktop --}}
        <aside class="sidebar p-3 d-none d-lg-block">
            @include('layouts.partials.admin-sidebar')
        </aside>

        {{-- Offcanvas Sidebar Mobile/Tablet --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="adminSidebarOffcanvas"
            style="background-color: var(--isp-sidebar-bg) !important; width: var(--isp-sidebar-width);">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <h6 class="offcanvas-title fw-semibold mb-0">Menu Admin</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-3">
                @include('layouts.partials.admin-sidebar')
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="main-wrapper">
            <header class="navbar bg-white border-bottom px-3 px-lg-4 py-2 sticky-top">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebarOffcanvas" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h1 class="h6 mb-0 fw-semibold text-dark">@yield('page_title', 'Dashboard')</h1>
                        <small class="text-muted d-none d-sm-inline">@yield('page_subtitle', 'Sistem Informasi Manajemen Inventaris Teknisi ISP')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('technician.transactions.create') }}" target="_blank"
                        class="btn btn-sm btn-outline-primary d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i> Portal Teknisi
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-1 small text-muted">{{ auth()->user()->email }}</li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> Terdapat kesalahan input.
                        <ul class="mb-0 mt-1 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
