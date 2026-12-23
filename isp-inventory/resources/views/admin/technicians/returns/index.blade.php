@extends('layouts.technician')

@section('title', 'Pengembalian Alat')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Pengembalian Alat (Checklist)</h1>
            <small class="text-muted">Mendukung pengembalian sebagian; riwayat peminjaman awal tetap tersimpan</small>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="technician_id" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Tim / Teknisi</option>
                @foreach ($technicians as $tech)
                    <option value="{{ $tech->id }}" @selected($technicianId === $tech->id)>{{ $tech->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
        </form>
    </div>

    @if ($activeLoans->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5 text-muted">
                Tidak ada alat yang masih tercatat dipinjam saat ini.
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('technician.returns.store') }}" id="returnForm">
            @csrf
            <input type="hidden" name="submission_token" value="{{ old('submission_token', $submissionToken) }}">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h6 fw-bold mb-2">1. Pilih Anggota Tim yang Mengembalikan</h2>
                    <div class="row g-2">
                        @foreach ($technicians as $tech)
                            <div class="col-6 col-md-4 col-lg-3">
                                <label class="check-tile d-flex align-items-center gap-2 h-100">
                                    <input type="checkbox" class="form-check-input mt-0" name="technician_ids[]"
                                        value="{{ $tech->id }}" @checked(in_array($tech->id, old('technician_ids', [])))>
                                    <span class="fw-semibold">{{ $tech->name }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach ($activeLoans as $txId => $loans)
                @php $loanTx = $loans->first()->transaction; @endphp
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-primary">{{ $loanTx?->code }}</span>
                            <span class="text-muted small ms-2">
                                Tim: {{ $loanTx?->technicians->pluck('name')->join(', ') ?: $loanTx?->team_name ?? '-' }}
                            </span>
                        </div>
                        <span class="small text-muted">{{ $loanTx?->transacted_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 55px;">Pilih</th>
                                        <th>Alat</th>
                                        <th class="text-center">Dipinjam</th>
                                        <th class="text-center">Sisa</th>
                                        <th style="width: 110px;">Kembali</th>
                                        <th style="width: 170px;">Kondisi</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($loans as $loan)
                                        @php $remaining = $loan->borrowed_qty - $loan->returned_qty; @endphp
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input"
                                                    name="returns[{{ $loan->id }}][selected]" value="1"
                                                    @checked(old("returns.{$loan->id}.selected", false))>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $loan->tool?->name }}</div>
                                                <div class="small text-muted">{{ $loan->tool?->code }}</div>
                                            </td>
                                            <td class="text-center">{{ $loan->borrowed_qty }}</td>
                                            <td class="text-center fw-semibold text-warning">{{ $remaining }}</td>
                                            <td>
                                                <input type="number" min="1" max="{{ $remaining }}"
                                                    class="form-control form-control-sm text-center"
                                                    name="returns[{{ $loan->id }}][qty]"
                                                    value="{{ old("returns.{$loan->id}.qty", $remaining) }}">
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm"
                                                    name="returns[{{ $loan->id }}][condition]">
                                                    @foreach (['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'] as $cond)
                                                        <option value="{{ $cond }}" @selected(old("returns.{$loan->id}.condition", 'baik') === $cond)>
                                                            {{ $cond }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="returns[{{ $loan->id }}][notes]"
                                                    value="{{ old("returns.{$loan->id}.notes") }}" placeholder="Opsional">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Pengembalian (opsional)</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                    </div>
                    <button type="submit" class="btn btn-success btn-mega w-100" id="submitReturnBtn">
                        <i class="bi bi-check2-square me-1"></i> KIRIM PENGEMBALIAN ALAT
                    </button>
                </div>
            </div>
        </form>
    @endif
@endsection

@push('scripts')
    <script>
        const retForm = document.getElementById('returnForm');
        const retBtn = document.getElementById('submitReturnBtn');
        let retBusy = false;
        if (retForm && retBtn) {
            retForm.addEventListener('submit', (e) => {
                if (retBusy) {
                    e.preventDefault();
                    return;
                }
                retBusy = true;
                retBtn.disabled = true;
                retBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            });
        }
    </script>
@endpush
