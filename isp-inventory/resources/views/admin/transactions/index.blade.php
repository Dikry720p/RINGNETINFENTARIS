@extends('layouts.admin')

@section('title', 'Monitoring Transaksi')
@section('page_title', 'Monitoring Transaksi & Log Aktivitas')
@section('page_subtitle', 'Pantau peminjaman alat, pengembalian parsial, pengambilan bahan + SN/MAC, dan jejak audit')

@section('content')
    {{-- Ringkasan --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Transaksi (Filter)</div>
                    <div class="fs-4 fw-bold">{{ number_format($summary['total_filtered']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Pengambilan</div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($summary['outbound_count']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Pengembalian</div>
                    <div class="fs-4 fw-bold text-info">{{ number_format($summary['return_count']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small">Unit Alat Belum Kembali</div>
                    <div class="fs-4 fw-bold text-warning">{{ number_format($summary['active_loans_qty']) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card stat-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Cari Kode / Tim / Teknisi</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control form-control-sm"
                        placeholder="TRX-..., Tim A, nama...">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Jenis</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="outbound" @selected($filters['type'] === 'outbound')>Pengambilan</option>
                        <option value="return" @selected($filters['type'] === 'return')>Pengembalian</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (['submitted', 'partially_returned', 'completed', 'pending_verification', 'verified', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Teknisi</label>
                    <select name="technician_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}" @selected($filters['technician_id'] === $tech->id)>{{ $tech->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small mb-1">Dari</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small mb-1">Sampai</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tab Monitoring --}}
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabAll" type="button">Semua
                Transaksi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLoans" type="button">Peminjaman Aktif
                ({{ $activeLoans->count() }})</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabMaterials" type="button">Bahan &amp;
                SN/MAC</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLogs" type="button">Log Aktivitas</button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Tab 1: Semua Transaksi --}}
        <div class="tab-pane fade show active" id="tabAll">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Jenis</th>
                                    <th>Anggota Tim</th>
                                    <th>Alat</th>
                                    <th>Bahan</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $trx)
                                    <tr>
                                        <td class="fw-semibold text-nowrap">{{ $trx->code }}</td>
                                        <td>
                                            <span
                                                class="badge {{ $trx->type === 'outbound' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info-emphasis' }}">
                                                {{ $trx->type === 'outbound' ? 'Pengambilan' : 'Pengembalian' }}
                                            </span>
                                        </td>
                                        <td class="small">
                                            {{ $trx->technicians->pluck('name')->join(', ') ?: $trx->team_name ?? '-' }}
                                        </td>
                                        <td class="small">
                                            @if ($trx->type === 'outbound')
                                                {{ $trx->toolLoanDetails->sum('borrowed_qty') }} unit
                                            @else
                                                {{ $trx->toolReturnDetails->sum('returned_qty') }} unit kembali
                                            @endif
                                        </td>
                                        <td class="small">{{ $trx->materialOutboundDetails->count() }} jenis</td>
                                        <td><span class="badge bg-secondary-subtle text-dark">{{ $trx->status }}</span>
                                        </td>
                                        <td class="small text-nowrap text-muted">
                                            {{ $trx->transacted_at?->format('d/m/Y H:i') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.transactions.show', $trx) }}"
                                                class="btn btn-sm btn-outline-secondary">Lihat</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi sesuai
                                            filter.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $transactions->links() }}</div>
                </div>
            </div>
        </div>

        {{-- Tab 2: Peminjaman Aktif --}}
        <div class="tab-pane fade" id="tabLoans">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Transaksi</th>
                                    <th>Tim</th>
                                    <th>Alat</th>
                                    <th class="text-center">Dipinjam</th>
                                    <th class="text-center">Kembali</th>
                                    <th class="text-center">Sisa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($activeLoans as $loan)
                                    <tr>
                                        <td class="fw-semibold">{{ $loan->transaction?->code }}</td>
                                        <td class="small">
                                            {{ $loan->transaction?->technicians->pluck('name')->join(', ') ?: '-' }}</td>
                                        <td>{{ $loan->tool?->name }}</td>
                                        <td class="text-center">{{ $loan->borrowed_qty }}</td>
                                        <td class="text-center">{{ $loan->returned_qty }}</td>
                                        <td class="text-center fw-bold text-warning">{{ $loan->remaining_qty }}</td>
                                        <td><span
                                                class="badge bg-warning-subtle text-warning-emphasis">{{ $loan->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Tidak ada peminjaman aktif.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 3: Bahan & SN/MAC --}}
        <div class="tab-pane fade" id="tabMaterials">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Transaksi</th>
                                    <th>Tim</th>
                                    <th>Bahan</th>
                                    <th class="text-end">Qty</th>
                                    <th>Serial Number / MAC</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($materialOutbounds as $out)
                                    <tr>
                                        <td class="fw-semibold">{{ $out->transaction?->code }}</td>
                                        <td class="small">
                                            {{ $out->transaction?->technicians->pluck('name')->join(', ') ?: '-' }}</td>
                                        <td>{{ $out->material?->name }}</td>
                                        <td class="text-end">{{ $out->qty }} {{ $out->material?->unit }}</td>
                                        <td class="small">
                                            @forelse ($out->serials as $s)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $s->serial_number ?? '-' }}
                                                    {{ $s->mac_address ? '/ ' . $s->mac_address : '' }}
                                                </span>
                                            @empty
                                                <span class="text-muted">-</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengambilan
                                            bahan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 4: Log Aktivitas --}}
        <div class="tab-pane fade" id="tabLogs">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Transaksi</th>
                                    <th>Aksi</th>
                                    <th>Pelaku</th>
                                    <th>Payload</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td class="small text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                        <td class="fw-semibold">{{ $log->transaction?->code ?? '-' }}</td>
                                        <td><span class="badge bg-dark-subtle text-dark">{{ $log->action }}</span></td>
                                        <td class="small">{{ $log->actor?->name ?? ($log->actor_label ?? '-') }}</td>
                                        <td class="small text-muted"><code>{{ json_encode($log->payload) }}</code></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada log aktivitas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $logs->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
