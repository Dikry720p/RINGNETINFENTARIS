{{-- resources/views/admin/tools/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Data Alat')
@section('page_title', 'Data Alat ISP')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <form method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm"
                        placeholder="Kode, nama, S/N...">
                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                        <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                        <option value="rusak" @selected($status === 'rusak')>Rusak</option>
                        <option value="dalam_perawatan" @selected($status === 'dalam_perawatan')>Dalam Perawatan</option>
                    </select>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                </form>
                <a href="{{ route('admin.tools.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i>
                    Tambah Alat</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Tersedia</th>
                            <th class="text-center">Dipinjam</th>
                            <th>Aktif</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tools as $tool)
                            <tr>
                                <td class="fw-semibold">{{ $tool->code }}</td>
                                <td>{{ $tool->name }}<div class="small text-muted">{{ $tool->brand }}
                                        {{ $tool->model_type }}</div>
                                </td>
                                <td>{{ $tool->category?->name ?? '-' }}</td>
                                <td class="text-center">{{ $tool->total_qty }}</td>
                                <td class="text-center text-success fw-semibold">{{ $tool->available_qty }}</td>
                                <td class="text-center text-warning fw-semibold">{{ $tool->borrowed_qty }}</td>
                                <td><span
                                        class="badge {{ $tool->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $tool->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.tools.edit', $tool) }}"
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.tools.toggle', $tool) }}" method="POST"
                                        class="d-inline">@csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning"
                                            type="submit">{{ $tool->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Arsipkan alat ini?')">@csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Arsipkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data alat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $tools->links() }}</div>
        </div>
    </div>
@endsection
