@extends('layouts.admin')

@section('title', 'Penyesuaian Stok')
@section('page_title', 'Penyesuaian Stok & Riwayat')

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card stat-card">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-3">Form Penyesuaian Stok</h2>
                    <form method="POST" action="{{ route('admin.stock-adjustments.store') }}" id="adjForm">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Jenis Inventaris</label>
                            <select name="item_type" id="adjType" class="form-select form-select-sm">
                                <option value="material">Bahan/Material</option>
                                <option value="tool">Alat (Unit Tersedia)</option>
                            </select>
                        </div>
                        <div class="mb-2" id="adjMatWrap">
                            <label class="form-label small">Bahan</label>
                            <select name="material_id" class="form-select form-select-sm">
                                @foreach ($materials as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }} (Stok: {{ $m->stock_qty }}
                                        {{ $m->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2 d-none" id="adjToolWrap">
                            <label class="form-label small">Alat</label>
                            <select name="tool_id" class="form-select form-select-sm">
                                @foreach ($tools as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} (Tersedia:
                                        {{ $t->available_qty }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Stok Setelah Penyesuaian</label>
                            <input type="number" step="0.01" min="0" name="qty_after"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Alasan Penyesuaian (wajib)</label>
                            <textarea name="reason" rows="3" class="form-control form-control-sm" required
                                placeholder="Contoh: hasil stok opname fisik gudang"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100" id="adjSubmitBtn">Simpan
                            Penyesuaian</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card stat-card">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-3">Riwayat Penyesuaian Stok</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Item</th>
                                    <th class="text-end">Sebelum</th>
                                    <th class="text-end">Sesudah</th>
                                    <th>Alasan</th>
                                    <th>Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($adjustments as $adj)
                                    <tr>
                                        <td class="text-nowrap small">{{ $adj->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $adj->item_type === 'tool' ? $adj->tool?->name : $adj->material?->name }}
                                        </td>
                                        <td class="text-end">{{ $adj->qty_before }}</td>
                                        <td class="text-end fw-semibold">{{ $adj->qty_after }}</td>
                                        <td class="small">{{ $adj->reason }}</td>
                                        <td class="small">{{ $adj->adjuster?->name }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada penyesuaian stok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $adjustments->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const adjType = document.getElementById('adjType');
        adjType.addEventListener('change', () => {
            const isTool = adjType.value === 'tool';
            document.getElementById('adjToolWrap').classList.toggle('d-none', !isTool);
            document.getElementById('adjMatWrap').classList.toggle('d-none', isTool);
        });
        document.getElementById('adjForm').addEventListener('submit', () => {
            document.getElementById('adjSubmitBtn').disabled = true;
        });
    </script>
@endpush
