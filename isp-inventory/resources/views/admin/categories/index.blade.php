{{-- resources/views/admin/categories/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kategori Inventaris')
@section('page_title', 'Kategori Inventaris')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <form method="GET" class="d-flex gap-2">
                    <select name="type" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Semua Jenis</option>
                        <option value="tool" @selected($type === 'tool')>Alat</option>
                        <option value="material" @selected($type === 'material')>Bahan</option>
                        <option value="both" @selected($type === 'both')>Keduanya</option>
                    </select>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                </form>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary"><i
                        class="bi bi-plus-lg"></i> Tambah Kategori</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Item Terkait</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $cat)
                            <tr>
                                <td class="fw-semibold">{{ $cat->name }}</td>
                                <td><span class="badge bg-info-subtle text-dark">{{ $cat->type }}</span></td>
                                <td class="small text-muted">Alat: {{ $cat->tools_count }} · Bahan:
                                    {{ $cat->materials_count }}</td>
                                <td><span
                                        class="badge {{ $cat->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $cat) }}"
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.categories.toggle', $cat) }}" method="POST"
                                        class="d-inline">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning"
                                            type="submit">{{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                                        class="d-inline">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus/Arsip</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $categories->links() }}</div>
        </div>
    </div>
@endsection
