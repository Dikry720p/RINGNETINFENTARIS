@extends('layouts.admin')

@section('title', 'Input Stok Masuk')
@section('page_title', 'Input Stok Masuk')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.stock-ins.store') }}" id="stockInForm">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Kode Referensi</label><input type="text"
                            name="reference_code" class="form-control" value="{{ old('reference_code', $suggestedCode) }}"
                            required></div>
                    <div class="col-md-4"><label class="form-label">Tanggal Terima</label><input type="date"
                            name="received_date" class="form-control"
                            value="{{ old('received_date', now()->toDateString()) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Supplier / Vendor</label><input type="text"
                            name="supplier_name" class="form-control" value="{{ old('supplier_name') }}"></div>
                    <div class="col-12"><label class="form-label">Catatan</label><input type="text" name="notes"
                            class="form-control" value="{{ old('notes') }}"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-semibold mb-0">Daftar Item Masuk</h2>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn"><i class="bi bi-plus"></i>
                        Tambah Baris</button>
                </div>

                <div id="itemsContainer" class="vstack gap-3">
                    <div class="border rounded-3 p-3 bg-light-subtle item-row">
                        <div class="row g-2">
                            <div class="col-md-2">
                                <label class="form-label small">Jenis</label>
                                <select name="items[0][item_type]" class="form-select form-select-sm item-type">
                                    <option value="material">Bahan</option>
                                    <option value="tool">Alat</option>
                                </select>
                            </div>
                            <div class="col-md-4 material-picker">
                                <label class="form-label small">Bahan</label>
                                <select name="items[0][material_id]" class="form-select form-select-sm">
                                    @foreach ($materials as $m)
                                        <option value="{{ $m->id }}">{{ $m->code }} - {{ $m->name }}
                                            ({{ $m->unit }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 tool-picker d-none">
                                <label class="form-label small">Alat</label>
                                <select name="items[0][tool_id]" class="form-select form-select-sm">
                                    @foreach ($tools as $t)
                                        <option value="{{ $t->id }}">{{ $t->code }} - {{ $t->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Qty</label>
                                <input type="number" step="0.01" min="0.01" name="items[0][qty]"
                                    class="form-control form-select-sm" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Kondisi</label>
                                <select name="items[0][condition]" class="form-select form-select-sm">
                                    <option value="baik">baik</option>
                                    <option value="perlu_kalibrasi">perlu_kalibrasi</option>
                                    <option value="rusak_ringan">rusak_ringan</option>
                                    <option value="rusak_berat">rusak_berat</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger w-100 remove-row-btn">Hapus</button>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Serial Number / MAC Address Modem (opsional, 1 baris per
                                    unit: <code>SN|MAC</code>)</label>
                                <textarea name="items[0][serials_text]" rows="2" class="form-control form-control-sm"
                                    placeholder="Contoh: ZTEG112233|AA:BB:CC:DD:EE:01"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="submitStockInBtn">Simpan Stok Masuk</button>
                    <a href="{{ route('admin.stock-ins.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let rowIdx = 1;
        const container = document.getElementById('itemsContainer');

        function bindRowEvents(row) {
            const typeSel = row.querySelector('.item-type');
            const matPick = row.querySelector('.material-picker');
            const toolPick = row.querySelector('.tool-picker');
            const remBtn = row.querySelector('.remove-row-btn');

            const sync = () => {
                const isTool = typeSel.value === 'tool';
                toolPick.classList.toggle('d-none', !isTool);
                matPick.classList.toggle('d-none', isTool);
            };
            typeSel.addEventListener('change', sync);
            sync();

            remBtn.addEventListener('click', () => {
                if (container.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                }
            });
        }

        container.querySelectorAll('.item-row').forEach(bindRowEvents);

        document.getElementById('addItemBtn').addEventListener('click', () => {
            const first = container.querySelector('.item-row');
            const clone = first.cloneNode(true);
            clone.innerHTML = clone.innerHTML.replaceAll(`items[0]`, `items[${rowIdx}]`);
            rowIdx++;
            container.appendChild(clone);
            bindRowEvents(clone);
        });

        document.getElementById('stockInForm').addEventListener('submit', function() {
            document.getElementById('submitStockInBtn').disabled = true;
        });
    </script>
@endpush
