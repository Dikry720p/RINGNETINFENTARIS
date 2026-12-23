@extends('layouts.admin')

@php $isEdit = $technician->exists; @endphp
@section('title', $isEdit ? 'Edit Teknisi' : 'Tambah Teknisi')
@section('page_title', $isEdit ? 'Edit Teknisi' : 'Tambah Teknisi')

@section('content')
    <div class="card stat-card" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST"
                action="{{ $isEdit ? route('admin.technicians.update', $technician) : route('admin.technicians.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Teknisi</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $technician->code) }}"
                            required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $technician->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Label Tim</label>
                        <input type="text" name="team_label" class="form-control"
                            value="{{ old('team_label', $technician->team_label) }}" placeholder="Contoh: Tim A / PSB">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon / WA</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $technician->phone) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $technician->notes) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="techActive"
                                @checked(old('is_active', $technician->is_active))>
                            <label class="form-check-label" for="techActive">Aktif di checklist tim</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a href="{{ route('admin.technicians.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
