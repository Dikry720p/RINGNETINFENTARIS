@extends('layouts.admin')

@section('title', 'Detail Stok Masuk')
@section('page_title', 'Detail ' . $stockIn->reference_code)

@section('content')
    <div class="card stat-card mb-3">
        <div class="card-body">
            <div class="row g-2 small">
                <div class="col-md-3"><strong>Tanggal:</strong> {{ $stockIn->received_date->format('d/m/Y') }}</div>
                <div class="col-md-3"><strong>Supplier:</strong> {{ $stockIn->supplier_name ?? '-' }}</div>
                <div class="col-md-3"><strong>Admin:</strong> {{ $stockIn->creator?->name ?? '-' }}</div>
                <div class="col-md-3"><strong>Catatan:</strong> {{ $stockIn->notes ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="card stat-card">
        <div class="card-body">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jenis</th>
                        <th>Item</th>
                        <th class="text-end">Qty</th>
                        <th>Kondisi</th>
                        <th>Serial / MAC</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stockIn->details as $d)
                        <tr>
                            <td>{{ $d->item_type }}</td>
                            <td>{{ $d->item_type === 'tool' ? $d->tool?->name : $d->material?->name }}</td>
                            <td class="text-end">{{ $d->qty }}</td>
                            <td>{{ $d->condition }}</td>
                            <td class="small">
                                @forelse ($d->serials as $s)
                                    <span class="badge bg-light text-dark border">{{ $s->serial_number }}
                                        {{ $s->mac_address ? '/ ' . $s->mac_address : '' }}</span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
