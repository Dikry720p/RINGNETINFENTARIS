@extends('layouts.technician')

@section('title', 'Pengambilan Inventaris')

@section('content')
    <form method="POST" action="{{ route('technician.transactions.store') }}" id="outboundForm">
        @csrf
        <input type="hidden" name="submission_token" value="{{ old('submission_token', $submissionToken) }}">

        {{-- 1. Pemilihan Tim --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h1 class="h5 fw-bold mb-0">1. Pilih Anggota Tim Teknisi</h1>
                        <small class="text-muted">Centang semua anggota tim yang turun ke lapangan</small>
                    </div>
                    <input type="text" name="team_name" class="form-control" style="max-width: 240px;"
                        value="{{ old('team_name') }}" placeholder="Label Tim (opsional, mis. Tim A)">
                </div>

                <div class="row g-2">
                    @foreach ($technicians as $tech)
                        @php $checked = in_array($tech->id, old('technician_ids', [])); @endphp
                        <div class="col-6 col-md-4 col-lg-3">
                            <label class="check-tile d-flex align-items-center gap-2 h-100 cursor-pointer">
                                <input type="checkbox" class="form-check-input mt-0" name="technician_ids[]"
                                    value="{{ $tech->id }}" @checked($checked)>
                                <div>
                                    <div class="fw-semibold">{{ $tech->name }}</div>
                                    @if ($tech->team_label)
                                        <div class="small text-muted">{{ $tech->team_label }}</div>
                                    @endif
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 2. Checklist Alat --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 fw-bold mb-1">2. Checklist Alat Dipinjam</h2>
                <p class="text-muted small mb-3">Centang alat yang dibawa dan sesuaikan jumlah unit bila lebih dari 1.</p>

                <div class="row g-2">
                    @forelse ($tools as $tool)
                        @php
                            $isChecked = (bool) old("tools.{$tool->id}.selected", false);
                            $qtyVal = old("tools.{$tool->id}.qty", 1);
                        @endphp
                        <div class="col-md-6">
                            <div class="check-tile d-flex justify-content-between align-items-center gap-3">
                                <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1">
                                    <input type="checkbox" class="form-check-input tool-checkbox"
                                        name="tools[{{ $tool->id }}][selected]" value="1"
                                        @checked($isChecked)>
                                    <div>
                                        <div class="fw-semibold">{{ $tool->name }}</div>
                                        <div class="small text-muted">{{ $tool->code }} · Tersedia:
                                            <strong>{{ $tool->available_qty }}</strong></div>
                                    </div>
                                </label>
                                <div style="width: 95px;">
                                    <input type="number" min="1" max="{{ $tool->available_qty }}"
                                        class="form-control form-control-sm text-center"
                                        name="tools[{{ $tool->id }}][qty]" value="{{ $qtyVal }}"
                                        aria-label="Jumlah {{ $tool->name }}">
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted small">Tidak ada alat tersedia saat ini.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- 3. Pengambilan Bahan/Material --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 fw-bold mb-1">3. Pengambilan Bahan / Material</h2>
                <p class="text-muted small mb-3">Isi jumlah hanya pada bahan yang diperlukan. Biarkan kosong atau 0 jika
                    tidak dipakai.</p>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Bahan</th>
                                <th class="text-end">Stok</th>
                                <th style="width: 140px;">Jumlah</th>
                                <th style="min-width: 240px;">Serial / MAC (Modem/ONU)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materials as $mat)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $mat->name }}</div>
                                        <div class="small text-muted">{{ $mat->code }} · Satuan: {{ $mat->unit }}
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">{{ number_format($mat->stock_qty, 2) }}</td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="{{ $mat->stock_qty }}"
                                            class="form-control" name="materials[{{ $mat->id }}][qty]"
                                            value="{{ old("materials.{$mat->id}.qty", '') }}" placeholder="0">
                                    </td>
                                    <td>
                                        @if ($mat->requires_serial)
                                            @if ($mat->serials->isNotEmpty())
                                                <select class="form-select form-select-sm mb-1"
                                                    name="materials[{{ $mat->id }}][serial_ids][]" multiple
                                                    size="2">
                                                    @foreach ($mat->serials as $s)
                                                        <option value="{{ $s->id }}">{{ $s->serial_number }}
                                                            {{ $s->mac_address ? '| ' . $s->mac_address : '' }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                            <textarea class="form-control form-control-sm" rows="1" name="materials[{{ $mat->id }}][serials_manual]"
                                                placeholder="Manual SN|MAC per baris">{{ old("materials.{$mat->id}.serials_manual") }}</textarea>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 4. Catatan & Kirim --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Pekerjaan / Lokasi (opsional)</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes') }}"
                        placeholder="Contoh: PSB Cluster Melati / Gangguan ODP-04">
                </div>
                <button type="submit" class="btn btn-primary btn-mega w-100" id="submitOutboundBtn">
                    <i class="bi bi-send-check me-1"></i> KIRIM TRANSAKSI
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('outboundForm');
        const submitBtn = document.getElementById('submitOutboundBtn');
        let isSubmitting = false;

        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim Transaksi...';
        });
    </script>
@endpush
