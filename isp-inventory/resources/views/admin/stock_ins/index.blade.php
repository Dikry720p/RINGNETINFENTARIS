@extends('layouts.admin')

@section('title', 'Riwayat Stok Masuk')
@section('page_title', 'Riwayat Stok Masuk')

@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-muted small">Penerimaan alat dan bahan/material ke gudang ISP</div>
                <a href="{{ route('admin.stock-ins.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Input Stok Masuk
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Referensi</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Item</th>
                            <th>Admin</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockIns as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->reference_code }}</td>
                                <td>{{ $row->received_date->format('d/m/Y') }}</td>
                                <td>{{ $row->supplier_name ?? '-' }}</td>
                                <td>{{ $row->details_count }} baris</td>
                                <td>{{ $row->creator?->name ?? '-' }}</td>
                                <td class="text-end"><a href="{{ route('admin.stock-ins.show', $row) }}"
                                        class="btn btn-sm btn-outline-secondary">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi stok masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $stockIns->links() }}</div>
        </div>
    </div>
@endsection
