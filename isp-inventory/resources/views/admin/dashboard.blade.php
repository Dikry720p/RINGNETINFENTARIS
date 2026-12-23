@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Inventaris')
@section('page_subtitle', 'Ringkasan stok alat, bahan/material, dan aktivitas tim teknisi')

@section('content')
    {{-- Baris 1: Metrik Alat --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small">Total Alat</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($totalTools) }}</div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary p-2 rounded-3">
                            <i class="bi bi-tools fs-5"></i>
                        </span>
                    </div>
                    <div class="small text-muted mt-2">Unit aktif terdaftar</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small">Alat Tersedia</div>
                            <div class="fs-3 fw-bold text-success">{{ number_format($availableTools) }}</div>
                        </div>
                        <span class="badge bg-success-subtle text-success p-2 rounded-3">
                            <i class="bi bi-check2-circle fs-5"></i>
                        </span>
                    </div>
                    <div class="small text-muted mt-2">Siap dipakai tim</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small">Sedang Dipinjam</div>
                            <div class="fs-3 fw-bold text-warning">{{ number_format($borrowedTools) }}</div>
                        </div>
                        <span class="badge bg-warning-subtle text-warning-emphasis p-2 rounded-3">
                            <i class="bi bi-clock-history fs-5"></i>
                        </span>
                    </div>
                    <div class="small text-muted mt-2">Belum kembali penuh: {{ $pendingReturnsCount }} item</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small">Rusak / Perawatan</div>
                            <div class="fs-3 fw-bold text-danger">{{ number_format($damagedOrMaintenanceTools) }}</div>
                        </div>
                        <span class="badge bg-danger-subtle text-danger p-2 rounded-3">
                            <i class="bi bi-wrench-adjustable fs-5"></i>
                        </span>
                    </div>
                    <div class="small text-muted mt-2">Perlu tindak lanjut admin</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Metrik Bahan & Transaksi --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Jenis Bahan/Material</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($materialTypesCount) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Stok Bahan</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($totalMaterialStock, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Transaksi Hari Ini</div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($todayTransactionsCount) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Stok Minimum</div>
                    <div class="fs-4 fw-bold {{ $lowStockMaterials->count() > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $lowStockMaterials->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: Grafik & Peringatan Stok Minimum --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card stat-card h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h2 class="h6 fw-semibold mb-0">Distribusi Status Unit Alat</h2>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 260px;">
                    <canvas id="toolStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card stat-card h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-semibold mb-0">Peringatan Stok Bahan Minimum</h2>
                    <span class="badge bg-danger-subtle text-danger">{{ $lowStockMaterials->count() }} item</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Bahan</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Stok</th>
                                    <th class="text-end">Min</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockMaterials as $material)
                                    <tr>
                                        <td class="text-nowrap small fw-semibold">{{ $material->code }}</td>
                                        <td>{{ $material->name }}</td>
                                        <td class="small text-muted">{{ $material->category?->name ?? '-' }}</td>
                                        <td class="text-end text-danger fw-semibold">
                                            {{ number_format($material->stock_qty, 2) }} {{ $material->unit }}</td>
                                        <td class="text-end text-muted">{{ number_format($material->min_stock_qty, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Seluruh stok bahan masih di atas batas minimum.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 4: Aktivitas Transaksi Terbaru --}}
    <div class="card stat-card">
        <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">Aktivitas Transaksi Terbaru</h2>
            <span class="small text-muted">10 transaksi terakhir</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Tim / Teknisi</th>
                            <th>Ringkasan Item</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $trx)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $trx->code }}</td>
                                <td>
                                    @if ($trx->type === 'outbound')
                                        <span class="badge bg-primary-subtle text-primary">Pengambilan</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info-emphasis">Pengembalian</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $trx->technicians->pluck('name')->join(', ') ?: $trx->team_name ?? '-' }}
                                </td>
                                <td class="small text-muted">
                                    Alat: {{ $trx->toolLoanDetails->sum('borrowed_qty') }} unit ·
                                    Bahan: {{ $trx->materialOutboundDetails->count() }} jenis
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-dark">{{ $trx->status }}</span>
                                </td>
                                <td class="small text-nowrap text-muted">
                                    {{ $trx->transacted_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada transaksi inventaris tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('toolStatusChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Tersedia', 'Dipinjam', 'Rusak', 'Dalam Perawatan'],
                    datasets: [{
                        data: [
                            {{ $chartData['tools']['tersedia'] }},
                            {{ $chartData['tools']['dipinjam'] }},
                            {{ $chartData['tools']['rusak'] }},
                            {{ $chartData['tools']['perawatan'] }},
                        ],
                        backgroundColor: ['#198754', '#ffc107', '#dc3545', '#0dcaf0'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    </script>
@endpush
