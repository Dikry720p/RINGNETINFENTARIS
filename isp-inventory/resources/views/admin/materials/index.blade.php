{{-- resources/views/admin/materials/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Data Bahan')
@section('page_title', 'Data Bahan / Material')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm"
                        placeholder="Kode atau nama bahan...">
                    <div class="form-check ms-1">
                        <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="lowStockFilter"
                            @checked($lowOnly)>
                        <label class="form-check-label small" for="lowStockFilter">Stok Minimum</label>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                </form>
                <a href="{{ route('admin.materials.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i>
                    Tambah Bahan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Bahan</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Min</th>
                            <th>Serial/MAC</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materials as $mat)
                            <tr>
                                <td class="fw-semibold">{{ $mat->code }}</td>
                                <td>{{ $mat->name }}</td>
                                <td>{{ $mat->category?->name ?? '-' }}</td>
                                <td>{{ $mat->unit }}</td>
                                <td
                                    class="text-end fw-semibold {{ $mat->stock_qty <= $mat->min_stock_qty ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($mat->stock_qty, 2) }}</td>
                                <td class="text-end text-muted">{{ number_format($mat->min_stock_qty, 2) }}</td>
                                <td>{!! $mat->requires_serial
                                    ? '<span class="badge bg-primary-subtle text-primary">Wajib</span>'
                                    : '<span class="text-muted small">-</span>' !!}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.materials.edit', $mat) }}"
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.materials.toggle', $mat) }}" method="POST"
                                        class="d-inline">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning"
                                            type="submit">{{ $mat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form action="{{ route('admin.materials.destroy', $mat) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Arsipkan bahan ini?')">@csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Arsipkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data bahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $materials->links() }}</div>
        </div>
    </div>
@endsection
