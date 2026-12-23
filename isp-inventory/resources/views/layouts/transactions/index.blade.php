@extends('layouts.technician')

@section('title', 'Status & Riwayat Transaksi Tim')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h1 class="h5 fw-bold mb-0">Status &amp; Riwayat Transaksi Tim</h1>
                <form method="GET" class="d-flex gap-2">
                    <select name="technician_id" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Semua Teknisi</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}" @selected($technicianId === $tech->id)>{{ $tech->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Anggota Tim</th>
                            <th>Alat Dipinjam</th>
                            <th>Bahan Diambil</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $trx->code }}</td>
                                <td class="small text-nowrap">{{ $trx->transacted_at?->format('d/m/Y H:i') }}</td>
                                <td class="small">
                                    {{ $trx->technicians->pluck('name')->join(', ') ?: $trx->team_name ?? '-' }}</td>
                                <td class="small">
                                    @forelse ($trx->toolLoanDetails as $loan)
                                        <div>{{ $loan->tool?->name }} ({{ $loan->returned_qty }}/{{ $loan->borrowed_qty }}
                                            kembali)</div>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td class="small">
                                    @forelse ($trx->materialOutboundDetails as $mat)
                                        <div>{{ $mat->material?->name }}: {{ $mat->qty }} {{ $mat->material?->unit }}
                                        </div>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $trx->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $transactions->links() }}</div>
        </div>
    </div>
@endsection
