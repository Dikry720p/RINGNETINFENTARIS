{{-- resources/views/admin/tools/form.blade.php --}}
@extends('layouts.admin')

@php $isEdit = $tool->exists; @endphp
@section('title', $isEdit ? 'Edit Alat' : 'Tambah Alat')
@section('page_title', $isEdit ? 'Edit Alat ISP' : 'Tambah Alat ISP')

@section('content')
    <div class="card stat-card" style="max-width: 860px;">
        <div class="card-body">
            <form method="POST" action="{{ $isEdit ? route('admin.tools.update', $tool) : route('admin.tools.store') }}">
                @csrf @if ($isEdit)
                    @method('PUT')
                @endif
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Kode Inventaris</label><input type="text" name="code"
                            class="form-control" value="{{ old('code', $tool->code) }}" required></div>
                    <div class="col-md-8"><label class="form-label">Nama Alat</label><input type="text" name="name"
                            class="form-control" value="{{ old('name', $tool->name) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $tool->category_id) == $cat->id)>{{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Merek</label><input type="text" name="brand"
                            class="form-control" value="{{ old('brand', $tool->brand) }}"></div>
                    <div class="col-md-4"><label class="form-label">Tipe / Model</label><input type="text"
                            name="model_type" class="form-control" value="{{ old('model_type', $tool->model_type) }}"></div>
                    <div class="col-md-6"><label class="form-label">Nomor Seri</label><input type="text"
                            name="serial_number" class="form-control"
                            value="{{ old('serial_number', $tool->serial_number) }}"></div>
                    <div class="col-md-3"><label class="form-label">Kondisi</label>
                        <select name="condition" class="form-select">
                            @foreach (['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'] as $cond)
                                <option value="{{ $cond }}" @selected(old('condition', $tool->condition) === $cond)>{{ $cond }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Status Ketersediaan</label>
                        <select name="availability_status" class="form-select">
                            @foreach (['tersedia', 'dipinjam', 'rusak', 'dalam_perawatan'] as $st)
                                <option value="{{ $st }}" @selected(old('availability_status', $tool->availability_status) === $st)>{{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3"><label class="form-label">Unit Tersedia</label><input type="number"
                            min="0" name="available_qty" class="form-control"
                            value="{{ old('available_qty', $tool->available_qty) }}" required></div>
                    <div class="col-6 col-md-3"><label class="form-label">Unit Dipinjam</label><input type="number"
                            min="0" name="borrowed_qty" class="form-control"
                            value="{{ old('borrowed_qty', $tool->borrowed_qty) }}" required></div>
                    <div class="col-6 col-md-3"><label class="form-label">Unit Rusak</label><input type="number"
                            min="0" name="damaged_qty" class="form-control"
                            value="{{ old('damaged_qty', $tool->damaged_qty) }}" required></div>
                    <div class="col-6 col-md-3"><label class="form-label">Unit Perawatan</label><input type="number"
                            min="0" name="maintenance_qty" class="form-control"
                            value="{{ old('maintenance_qty', $tool->maintenance_qty) }}" required></div>
                    <div class="col-12"><label class="form-label">Keterangan</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $tool->notes) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active"
                                value="1" id="toolActive" @checked(old('is_active', $tool->is_active))><label class="form-check-label"
                                for="toolActive">Aktif</label></div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a href="{{ route('admin.tools.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
