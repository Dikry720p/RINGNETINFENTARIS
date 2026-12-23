<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Teknisi') - {{ config('app.name', 'Inventaris ISP') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
        }

        .check-tile {
            border: 1.5px solid #cbd5e1;
            border-radius: 0.75rem;
            padding: 0.85rem 1rem;
            background: #ffffff;
            transition: border-color .15s, background-color .15s;
        }

        .check-tile:has(.form-check-input:checked) {
            border-color: #0d6efd;
            background-color: #eff6ff;
        }

        .btn-mega {
            min-height: 54px;
            font-size: 1.05rem;
            font-weight: 700;
            border-radius: 0.75rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2"
                href="{{ route('technician.transactions.create') }}">
                <i class="bi bi-hdd-network text-info"></i> Portal Teknisi ISP
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('technician.transactions.create') }}"
                    class="btn btn-sm {{ request()->routeIs('technician.transactions.create') ? 'btn-primary' : 'btn-outline-light' }}">
                    Pengambilan
                </a>
                <a href="{{ route('technician.returns.index') }}"
                    class="btn btn-sm {{ request()->routeIs('technician.returns.*') ? 'btn-primary' : 'btn-outline-light' }}">
                    Pengembalian
                </a>
                <a href="{{ route('technician.transactions.index') }}"
                    class="btn btn-sm {{ request()->routeIs('technician.transactions.index') ? 'btn-primary' : 'btn-outline-light' }}">
                    Riwayat Tim
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Periksa kembali isian:
                </div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
