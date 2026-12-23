@extends('layouts.admin')

@section('title', 'Laporan Inventaris')
@section('page_title', 'Laporan Inventaris ISP')
@section('page_subtitle', 'Pratinjau 10 jenis laporan serta unduh format Excel (.xlsx) dan PDF')

@section('content')
    <div class="card stat-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small mb-1">Jenis Laporan</label>
                    <select name="report_type" class="form-select form-select-sm">
                        @foreach ($reportTypes as $key => $label)
                            <option value="{{ $key }}" @selected($filters['report_type'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Tanggal Awal</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Tanggal Akhir</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Teknisi</label>
                    <select name="technician_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}" @selected($filters['technician_id'] === $tech->id)>{{ $tech->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small mb-1">Jenis Item</label>
                    <select name="item_kind" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="tool" @selected($filters['item_kind'] === 'tool')>Alat</option>
                        <option value="material" @selected($filters['item_kind'] === 'material')>Bahan</option>
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small mb-1">Status</label>
                    <input type="text" name="status" value="{{ $filters['status'] }}"
                        class="form-control form-control-sm" placeholder="opsional">
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-funnel"></i> Tampilkan Laporan
                    </button>
                    <a href="{{ route('admin.reports.export.excel', request()->query()) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-excel"></i> Unduh Excel
                    </a>
                    <a href="{{ route('admin.reports.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-semibold mb-0">{{ $report['title'] }}</h2>
                <span class="badge bg-secondary-subtle text-dark">{{ $report['rows']->count() }} baris</span>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            @foreach ($report['columns'] as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['rows'] as $row)
                            <tr>
                                @foreach ($row as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($report['columns']) }}" class="text-center text-muted py-4">
                                    Tidak ada data untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
