{{-- resources/views/admin/categories/form.blade.php --}}
@extends('layouts.admin')

@php $isEdit = $category->exists; @endphp
@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="card stat-card" style="max-width: 640px;">
        <div class="card-body">
            <form method="POST"
                action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf @if ($isEdit)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Inventaris</label>
                    <select name="type" class="form-select" required>
                        <option value="tool" @selected(old('type', $category->type) === 'tool')>Alat</option>
                        <option value="material" @selected(old('type', $category->type) === 'material')>Bahan/Material</option>
                        <option value="both" @selected(old('type', $category->type) === 'both')>Keduanya</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="catActive"
                        @checked(old('is_active', $category->is_active))>
                    <label class="form-check-label" for="catActive">Aktif</label>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">Batal</a>
            </form>
        </div>
    </div>
@endsection
