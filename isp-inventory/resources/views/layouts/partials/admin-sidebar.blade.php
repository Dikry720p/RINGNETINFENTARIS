<div class="d-flex align-items-center gap-2 px-2 pb-3 mb-2 border-bottom border-secondary border-opacity-25">
    <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center"
        style="width: 36px; height: 36px;">
        <i class="bi bi-hdd-network fs-5"></i>
    </div>
    <div>
        <div class="fw-bold text-white lh-1">ISP Inventory</div>
        <small class="text-secondary" style="font-size: 0.72rem;">LAN Operations</small>
    </div>
</div>

<nav class="nav flex-column">
    <div class="sidebar-section">Utama</div>
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
        href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section">Master Inventaris</div>
    <a class="nav-link {{ request()->routeIs('admin.technicians.*') ? 'active' : '' }}"
        href="{{ route('admin.technicians.index') }}">
        <i class="bi bi-people"></i> Data Teknisi
    </a>
    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
        href="{{ route('admin.categories.index') }}">
        <i class="bi bi-tags"></i> Kategori
    </a>
    <a class="nav-link {{ request()->routeIs('admin.tools.*') ? 'active' : '' }}"
        href="{{ route('admin.tools.index') }}">
        <i class="bi bi-tools"></i> Data Alat
    </a>
    <a class="nav-link {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}"
        href="{{ route('admin.materials.index') }}">
        <i class="bi bi-box-seam"></i> Data Bahan
    </a>

    <div class="sidebar-section">Stok &amp; Transaksi</div>
    <a class="nav-link {{ request()->routeIs('admin.stock-ins.*') ? 'active' : '' }}"
        href="{{ route('admin.stock-ins.index') }}">
        <i class="bi bi-arrow-down-circle"></i> Stok Masuk
    </a>
    <a class="nav-link {{ request()->routeIs('admin.stock-adjustments.*') ? 'active' : '' }}"
        href="{{ route('admin.stock-adjustments.index') }}">
        <i class="bi bi-sliders"></i> Penyesuaian Stok
    </a>
    <a class="nav-link disabled" href="#" aria-disabled="true" title="Tahap 10">
        <i class="bi bi-arrow-left-right"></i> Monitoring Transaksi
    </a>
    <a class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}"
        href="{{ route('admin.returns.index') }}">
        <i class="bi bi-arrow-return-left"></i> Verifikasi Kembali
    </a>

    <div class="sidebar-section">Pelaporan</div>
    <a class="nav-link disabled" href="#" aria-disabled="true" title="Tahap 11">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Excel &amp; PDF
    </a>
</nav>
