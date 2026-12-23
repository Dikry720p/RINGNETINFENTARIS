{{-- resources/views/admin/materials/form.blade.php --}}
@extends('layouts.admin')

@php $isEdit = $material->exists; @endphp
@section('title', $isEdit ? 'Edit Bahan' : 'Tambah Bahan')
@section('page_title', $isEdit ? 'Edit Bahan / Material' : 'Tambah Bahan / Material')

@section('content')
    <div class="card stat-card" style="max-width: 780px;">
        <div class="card-body">
            <form method="POST"
                action="{{ $isEdit ? route('admin.materials.update', $material) : route('admin.materials.store') }}">
                @csrf @if ($isEdit)
                    @method('PUT')
                @endif
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Kode Bahan</label><input type="text" name="code"
                            class="form-control" value="{{ old('code', $material->code) }}" required></div>
                    <div class="col-md-8"><label class="form-label">Nama Bahan</label><input type="text" name="name"
                            class="form-control" value="{{ old('name', $material->name) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $material->category_id) == $cat->id)>{{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Satuan</label>
                        <select name="unit" class="form-select" required>
                            @foreach (['Unit', 'Pcs', 'Meter', 'Roll', 'Box'] as $unit)
                                <option value="{{ $unit }}" @selected(old('unit', $material->unit) === $unit)>{{ $unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Stok Tersedia</label><input type="number"
                            step="0.01" min="0" name="stock_qty" class="form-control"
                            value="{{ old('stock_qty', $material->stock_qty) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Stok Minimum</label><input type="number" step="0.01"
                            min="0" name="min_stock_qty" class="form-control"
                            value="{{ old('min_stock_qty', $material->min_stock_qty) }}" required></div>
                    <div class="col-12"><label class="form-label">Keterangan</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $material->notes) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="requires_serial"
                                value="1" id="matSerial" @checked(old('requires_serial', $material->requires_serial))><label class="form-check-label"
                                for="matSerial">Catat Serial Number / MAC (mis. Modem ONU)</label></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active"
                                value="1" id="matActive" @checked(old('is_active', $material->is_active))><label class="form-check-label"
                                for="matActive">Aktif</label></div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a href="{{ route('admin.materials.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
