@extends('layouts.admin')

@section('title', 'Data Teknisi')
@section('page_title', 'Data Teknisi')
@section('page_subtitle', 'Kelola daftar anggota tim teknisi lapangan')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <form method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm"
                        placeholder="Cari kode, nama, tim...">
                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Semua Status</option>
                        <option value="active" @selected($status === 'active')>Aktif</option>
                        <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                    </select>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                </form>
                <a href="{{ route('admin.technicians.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Teknisi
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Tim</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($technicians as $tech)
                            <tr>
                                <td class="fw-semibold">{{ $tech->code }}</td>
                                <td>{{ $tech->name }}</td>
                                <td>{{ $tech->team_label ?? '-' }}</td>
                                <td>{{ $tech->phone ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge {{ $tech->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $tech->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.technicians.edit', $tech) }}"
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.technicians.toggle', $tech) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning" type="submit">
                                            {{ $tech->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.technicians.destroy', $tech) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Arsipkan teknisi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Arsipkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data teknisi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $technicians->links() }}</div>
        </div>
    </div>
@endsection
