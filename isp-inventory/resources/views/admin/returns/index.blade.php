@extends('layouts.admin')

@section('title', 'Verifikasi Pengembalian Alat')
@section('page_title', 'Verifikasi Pengembalian Alat')

@section('content')
    <div class="card stat-card mb-4">
        <div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Menunggu Pemeriksaan Admin</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Kembali</th>
                            <th>Pinjaman Asal</th>
                            <th>Tim</th>
                            <th>Alat</th>
                            <th class="text-center">Qty</th>
                            <th>Verifikasi Kondisi &amp; Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendingReturns as $ret)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $ret->transaction?->code }}</td>
                                <td class="small text-nowrap">{{ $ret->loanDetail?->transaction?->code ?? '-' }}</td>
                                <td class="small">{{ $ret->transaction?->technicians->pluck('name')->join(', ') ?: '-' }}
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $ret->tool?->name }}</div>
                                    @if ($ret->notes)
                                        <div class="small text-muted">{{ $ret->notes }}</div>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">{{ $ret->returned_qty }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.returns.verify', $ret) }}"
                                        class="d-flex flex-wrap gap-1 align-items-center">
                                        @csrf
                                        <select name="condition_on_return" class="form-select form-select-sm"
                                            style="width: 145px;">
                                            @foreach (['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'] as $cond)
                                                <option value="{{ $cond }}" @selected($ret->condition_on_return === $cond)>
                                                    {{ $cond }}</option>
                                            @endforeach
                                        </select>
                                        <select name="verification_status" class="form-select form-select-sm"
                                            style="width: 140px;">
                                            <option value="approved">Setujui (Tersedia)</option>
                                            <option value="damaged">Rusak</option>
                                            <option value="maintenance">Dalam Perawatan</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Konfirmasi</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada pengembalian yang menunggu
                                    verifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $pendingReturns->links() }}</div>
        </div>
    </div>

    <div class="card stat-card">
        <div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Riwayat Verifikasi Terbaru</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Alat</th>
                            <th class="text-center">Qty</th>
                            <th>Kondisi</th>
                            <th>Hasil</th>
                            <th>Diperbarui</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentVerified as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->transaction?->code }}</td>
                                <td>{{ $row->tool?->name }}</td>
                                <td class="text-center">{{ $row->returned_qty }}</td>
                                <td>{{ $row->condition_on_return }}</td>
                                <td><span
                                        class="badge bg-secondary-subtle text-dark">{{ $row->verification_status }}</span>
                                </td>
                                <td class="small text-muted">{{ $row->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat verifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
