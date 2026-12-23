@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $transaction->code)
@section('page_title', 'Detail Transaksi ' . $transaction->code)

@section('content')
    <div class="card stat-card mb-3">
        <div class="card-body">
            <div class="row g-2 small">
                <div class="col-md-3"><strong>Jenis:</strong> {{ $transaction->type }}</div>
                <div class="col-md-3"><strong>Status:</strong> {{ $transaction->status }}</div>
                <div class="col-md-3"><strong>Waktu:</strong> {{ $transaction->transacted_at?->format('d/m/Y H:i:s') }}</div>
                <div class="col-md-3"><strong>IP LAN:</strong> {{ $transaction->client_ip ?? '-' }}</div>
                <div class="col-md-6"><strong>Anggota Tim:</strong>
                    {{ $transaction->technicians->pluck('name')->join(', ') ?: $transaction->team_name ?? '-' }}</div>
                <div class="col-md-6"><strong>Catatan:</strong> {{ $transaction->notes ?? '-' }}</div>
            </div>
        </div>
    </div>

    @if ($transaction->toolLoanDetails->isNotEmpty())
        <div class="card stat-card mb-3">
            <div class="card-body">
                <h2 class="h6 fw-semibold mb-2">Detail Peminjaman Alat</h2>
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Alat</th>
                            <th class="text-center">Dipinjam</th>
                            <th class="text-center">Dikembalikan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->toolLoanDetails as $loan)
                            <tr>
                                <td>{{ $loan->tool?->name }}</td>
                                <td class="text-center">{{ $loan->borrowed_qty }}</td>
                                <td class="text-center">{{ $loan->returned_qty }}</td>
                                <td>{{ $loan->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($transaction->toolReturnDetails->isNotEmpty())
        <div class="card stat-card mb-3">
            <div class="card-body">
                <h2 class="h6 fw-semibold mb-2">Detail Pengembalian Alat</h2>
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pinjaman Asal</th>
                            <th>Alat</th>
                            <th class="text-center">Qty</th>
                            <th>Kondisi</th>
                            <th>Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->toolReturnDetails as $ret)
                            <tr>
                                <td>{{ $ret->loanDetail?->transaction?->code ?? '-' }}</td>
                                <td>{{ $ret->tool?->name }}</td>
                                <td class="text-center">{{ $ret->returned_qty }}</td>
                                <td>{{ $ret->condition_on_return }}</td>
                                <td>{{ $ret->verification_status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($transaction->materialOutboundDetails->isNotEmpty())
        <div class="card stat-card mb-3">
            <div class="card-body">
                <h2 class="h6 fw-semibold mb-2">Detail Pengambilan Bahan &amp; SN/MAC</h2>
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Bahan</th>
                            <th class="text-end">Qty</th>
                            <th>Serial / MAC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->materialOutboundDetails as $out)
                            <tr>
                                <td>{{ $out->material?->name }}</td>
                                <td class="text-end">{{ $out->qty }} {{ $out->material?->unit }}</td>
                                <td>
                                    @forelse ($out->serials as $s)
                                        <span class="badge bg-light text-dark border">{{ $s->serial_number }}
                                            {{ $s->mac_address ? '/ ' . $s->mac_address : '' }}</span>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <a href="{{ route('admin.transactions.index') }}" class="btn btn-light border">Kembali ke Monitoring</a>
@endsection
