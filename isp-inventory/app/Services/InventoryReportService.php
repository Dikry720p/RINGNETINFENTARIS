<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialOutboundDetail;
use App\Models\StockInDetail;
use App\Models\Technician;
use App\Models\Tool;
use App\Models\ToolLoanDetail;
use App\Models\ToolReturnDetail;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class InventoryReportService
{
    /**
     * @return array<string, string>
     */
    public static function reportTypes(): array
    {
        return [
            'tools_inventory' => '1. Laporan Seluruh Inventaris Alat',
            'materials_inventory' => '2. Laporan Seluruh Inventaris Bahan',
            'stock_ins' => '3. Laporan Stok Masuk',
            'stock_outs' => '4. Laporan Stok Keluar',
            'tool_loans' => '5. Laporan Peminjaman Alat',
            'tool_returns' => '6. Laporan Pengembalian Alat',
            'unreturned_tools' => '7. Laporan Alat yang Belum Dikembalikan',
            'material_outbounds' => '8. Laporan Pengambilan Bahan',
            'usage_by_technician' => '9. Laporan Penggunaan Inventaris per Teknisi',
            'usage_by_team' => '10. Laporan Penggunaan Inventaris per Tim',
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{title: string, columns: array<int, string>, rows: Collection<int, array<int, string|int|float>>}
     */
    public function build(string $reportType, array $filters = []): array
    {
        $types = self::reportTypes();
        $title = $types[$reportType] ?? $types['tools_inventory'];

        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;
        $technicianId = ! empty($filters['technician_id']) ? (int) $filters['technician_id'] : null;
        $itemKind = $filters['item_kind'] ?? null; // tool | material | null
        $status = $filters['status'] ?? null;

        return match ($reportType) {
            'materials_inventory' => $this->materialsInventory($itemKind),
            'stock_ins' => $this->stockIns($dateFrom, $dateTo, $itemKind),
            'stock_outs' => $this->stockOuts($dateFrom, $dateTo, $technicianId, $itemKind, $status),
            'tool_loans' => $this->toolLoans($dateFrom, $dateTo, $technicianId, $status),
            'tool_returns' => $this->toolReturns($dateFrom, $dateTo, $technicianId, $status),
            'unreturned_tools' => $this->unreturnedTools($technicianId),
            'material_outbounds' => $this->materialOutbounds($dateFrom, $dateTo, $technicianId, $status),
            'usage_by_technician' => $this->usageByTechnician($dateFrom, $dateTo, $technicianId, $status),
            'usage_by_team' => $this->usageByTeam($dateFrom, $dateTo, $status),
            default => $this->toolsInventory($itemKind, $status),
        };
    }

    private function toolsInventory(?string $itemKind, ?string $status): array
    {
        if ($itemKind === 'material') {
            return ['title' => self::reportTypes()['tools_inventory'], 'columns' => ['Kode', 'Nama', 'Status'], 'rows' => collect()];
        }

        $rows = Tool::query()
            ->with('category')
            ->when($status, fn($q) => $q->where('availability_status', $status))
            ->orderBy('name')
            ->get()
            ->map(fn(Tool $t) => [
                $t->code,
                $t->name,
                $t->category?->name ?? '-',
                $t->brand ?? '-',
                $t->serial_number ?? '-',
                $t->total_qty,
                $t->available_qty,
                $t->borrowed_qty,
                $t->damaged_qty + $t->maintenance_qty,
                $t->availability_status,
            ]);

        return [
            'title' => self::reportTypes()['tools_inventory'],
            'columns' => ['Kode', 'Nama Alat', 'Kategori', 'Merek', 'S/N', 'Total', 'Tersedia', 'Dipinjam', 'Rusak/Rawat', 'Status'],
            'rows' => $rows,
        ];
    }

    private function materialsInventory(?string $itemKind): array
    {
        if ($itemKind === 'tool') {
            return ['title' => self::reportTypes()['materials_inventory'], 'columns' => ['Kode', 'Nama', 'Status'], 'rows' => collect()];
        }

        $rows = Material::query()
            ->with('category')
            ->orderBy('name')
            ->get()
            ->map(fn(Material $m) => [
                $m->code,
                $m->name,
                $m->category?->name ?? '-',
                $m->unit,
                (float) $m->stock_qty,
                (float) $m->min_stock_qty,
                $m->requires_serial ? 'Ya' : 'Tidak',
                $m->stock_qty <= $m->min_stock_qty ? 'Stok Minimum' : 'Aman',
            ]);

        return [
            'title' => self::reportTypes()['materials_inventory'],
            'columns' => ['Kode', 'Nama Bahan', 'Kategori', 'Satuan', 'Stok', 'Min Stok', 'SN/MAC', 'Keterangan'],
            'rows' => $rows,
        ];
    }

    private function stockIns(?string $dateFrom, ?string $dateTo, ?string $itemKind): array
    {
        $rows = StockInDetail::query()
            ->with(['stockIn', 'tool', 'material'])
            ->whereHas('stockIn', function ($q) use ($dateFrom, $dateTo) {
                $q->when($dateFrom, fn($d) => $d->whereDate('received_date', '>=', $dateFrom))
                    ->when($dateTo, fn($d) => $d->whereDate('received_date', '<=', $dateTo));
            })
            ->when(in_array($itemKind, ['tool', 'material'], true), fn($q) => $q->where('item_type', $itemKind))
            ->latest('id')
            ->get()
            ->map(fn(StockInDetail $d) => [
                $d->stockIn?->reference_code ?? '-',
                $d->stockIn?->received_date?->format('Y-m-d') ?? '-',
                $d->stockIn?->supplier_name ?? '-',
                strtoupper($d->item_type),
                $d->item_type === 'tool' ? ($d->tool?->name ?? '-') : ($d->material?->name ?? '-'),
                (float) $d->qty,
                $d->condition,
            ]);

        return [
            'title' => self::reportTypes()['stock_ins'],
            'columns' => ['Referensi', 'Tanggal', 'Supplier', 'Jenis', 'Item', 'Qty', 'Kondisi'],
            'rows' => $rows,
        ];
    }

    private function stockOuts(?string $dateFrom, ?string $dateTo, ?int $technicianId, ?string $itemKind, ?string $status): array
    {
        $rows = collect();

        if ($itemKind !== 'material') {
            $loans = ToolLoanDetail::query()
                ->with(['transaction.technicians', 'tool'])
                ->whereHas('transaction', function ($q) use ($dateFrom, $dateTo, $technicianId, $status) {
                    $q->where('type', 'outbound')
                        ->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                        ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                        ->when($status, fn($d) => $d->where('status', $status))
                        ->when($technicianId, fn($d) => $d->whereHas('technicians', fn($t) => $t->where('technicians.id', $technicianId)));
                })
                ->get()
                ->map(fn(ToolLoanDetail $l) => [
                    $l->transaction?->code ?? '-',
                    $l->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                    $l->transaction?->technicians->pluck('name')->join(', ') ?: '-',
                    'Alat',
                    $l->tool?->name ?? '-',
                    $l->borrowed_qty,
                    'Unit',
                    $l->transaction?->status ?? '-',
                ]);
            $rows = $rows->concat($loans);
        }

        if ($itemKind !== 'tool') {
            $materials = MaterialOutboundDetail::query()
                ->with(['transaction.technicians', 'material'])
                ->whereHas('transaction', function ($q) use ($dateFrom, $dateTo, $technicianId, $status) {
                    $q->where('type', 'outbound')
                        ->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                        ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                        ->when($status, fn($d) => $d->where('status', $status))
                        ->when($technicianId, fn($d) => $d->whereHas('technicians', fn($t) => $t->where('technicians.id', $technicianId)));
                })
                ->get()
                ->map(fn(MaterialOutboundDetail $m) => [
                    $m->transaction?->code ?? '-',
                    $m->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                    $m->transaction?->technicians->pluck('name')->join(', ') ?: '-',
                    'Bahan',
                    $m->material?->name ?? '-',
                    (float) $m->qty,
                    $m->material?->unit ?? '-',
                    $m->transaction?->status ?? '-',
                ]);
            $rows = $rows->concat($materials);
        }

        return [
            'title' => self::reportTypes()['stock_outs'],
            'columns' => ['Kode', 'Waktu', 'Tim / Teknisi', 'Jenis', 'Item', 'Qty', 'Satuan', 'Status'],
            'rows' => $rows->values(),
        ];
    }

    private function toolLoans(?string $dateFrom, ?string $dateTo, ?int $technicianId, ?string $status): array
    {
        $rows = ToolLoanDetail::query()
            ->with(['transaction.technicians', 'tool'])
            ->whereHas('transaction', function ($q) use ($dateFrom, $dateTo, $technicianId, $status) {
                $q->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                    ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                    ->when($status, fn($d) => $d->where('status', $status))
                    ->when($technicianId, fn($d) => $d->whereHas('technicians', fn($t) => $t->where('technicians.id', $technicianId)));
            })
            ->latest('id')
            ->get()
            ->map(fn(ToolLoanDetail $l) => [
                $l->transaction?->code ?? '-',
                $l->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                $l->transaction?->technicians->pluck('name')->join(', ') ?: '-',
                $l->tool?->name ?? '-',
                $l->borrowed_qty,
                $l->returned_qty,
                $l->remaining_qty,
                $l->status,
            ]);

        return [
            'title' => self::reportTypes()['tool_loans'],
            'columns' => ['Kode Pinjam', 'Waktu', 'Tim', 'Alat', 'Dipinjam', 'Kembali', 'Sisa', 'Status'],
            'rows' => $rows,
        ];
    }

    private function toolReturns(?string $dateFrom, ?string $dateTo, ?int $technicianId, ?string $status): array
    {
        $rows = ToolReturnDetail::query()
            ->with(['transaction.technicians', 'loanDetail.transaction', 'tool'])
            ->whereHas('transaction', function ($q) use ($dateFrom, $dateTo, $technicianId, $status) {
                $q->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                    ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                    ->when($status, fn($d) => $d->where('status', $status))
                    ->when($technicianId, fn($d) => $d->whereHas('technicians', fn($t) => $t->where('technicians.id', $technicianId)));
            })
            ->latest('id')
            ->get()
            ->map(fn(ToolReturnDetail $r) => [
                $r->transaction?->code ?? '-',
                $r->loanDetail?->transaction?->code ?? '-',
                $r->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                $r->transaction?->technicians->pluck('name')->join(', ') ?: '-',
                $r->tool?->name ?? '-',
                $r->returned_qty,
                $r->condition_on_return,
                $r->verification_status,
            ]);

        return [
            'title' => self::reportTypes()['tool_returns'],
            'columns' => ['Kode Kembali', 'Pinjaman Asal', 'Waktu', 'Tim', 'Alat', 'Qty', 'Kondisi', 'Verifikasi'],
            'rows' => $rows,
        ];
    }

    private function unreturnedTools(?int $technicianId): array
    {
        $rows = ToolLoanDetail::query()
            ->with(['transaction.technicians', 'tool'])
            ->unreturned()
            ->when($technicianId, fn($q) => $q->whereHas('transaction.technicians', fn($t) => $t->where('technicians.id', $technicianId)))
            ->latest('id')
            ->get()
            ->map(fn(ToolLoanDetail $l) => [
                $l->transaction?->code ?? '-',
                $l->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                $l->transaction?->technicians->pluck('name')->join(', ') ?: ($l->transaction?->team_name ?? '-'),
                $l->tool?->code ?? '-',
                $l->tool?->name ?? '-',
                $l->borrowed_qty,
                $l->returned_qty,
                $l->remaining_qty,
            ]);

        return [
            'title' => self::reportTypes()['unreturned_tools'],
            'columns' => ['Kode Pinjam', 'Tanggal Pinjam', 'Tim / Teknisi', 'Kode Alat', 'Nama Alat', 'Dipinjam', 'Kembali', 'Belum Kembali'],
            'rows' => $rows,
        ];
    }

    private function materialOutbounds(?string $dateFrom, ?string $dateTo, ?int $technicianId, ?string $status): array
    {
        $rows = MaterialOutboundDetail::query()
            ->with(['transaction.technicians', 'material', 'serials'])
            ->whereHas('transaction', function ($q) use ($dateFrom, $dateTo, $technicianId, $status) {
                $q->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                    ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                    ->when($status, fn($d) => $d->where('status', $status))
                    ->when($technicianId, fn($d) => $d->whereHas('technicians', fn($t) => $t->where('technicians.id', $technicianId)));
            })
            ->latest('id')
            ->get()
            ->map(fn(MaterialOutboundDetail $m) => [
                $m->transaction?->code ?? '-',
                $m->transaction?->transacted_at?->format('Y-m-d H:i') ?? '-',
                $m->transaction?->technicians->pluck('name')->join(', ') ?: '-',
                $m->material?->name ?? '-',
                (float) $m->qty,
                $m->material?->unit ?? '-',
                $m->serials->map(fn($s) => ($s->serial_number ?? '-') . ($s->mac_address ? '/' . $s->mac_address : ''))->join(', ') ?: '-',
            ]);

        return [
            'title' => self::reportTypes()['material_outbounds'],
            'columns' => ['Kode', 'Waktu', 'Tim', 'Bahan', 'Qty', 'Satuan', 'SN / MAC'],
            'rows' => $rows,
        ];
    }

    private function usageByTechnician(?string $dateFrom, ?string $dateTo, ?int $technicianId, ?string $status): array
    {
        $techs = Technician::query()
            ->withTrashed()
            ->when($technicianId, fn($q) => $q->where('id', $technicianId))
            ->with(['transactions' => function ($q) use ($dateFrom, $dateTo, $status) {
                $q->with(['toolLoanDetails', 'materialOutboundDetails'])
                    ->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
                    ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
                    ->when($status, fn($d) => $d->where('status', $status));
            }])
            ->orderBy('name')
            ->get();

        $rows = $techs->map(function (Technician $t) {
            $txCount = $t->transactions->count();
            $loanUnits = $t->transactions->sum(fn(Transaction $tr) => $tr->toolLoanDetails->sum('borrowed_qty'));
            $matRows = $t->transactions->sum(fn(Transaction $tr) => $tr->materialOutboundDetails->count());

            return [$t->code, $t->name, $t->team_label ?? '-', $txCount, $loanUnits, $matRows];
        });

        return [
            'title' => self::reportTypes()['usage_by_technician'],
            'columns' => ['Kode', 'Nama Teknisi', 'Tim', 'Jumlah Transaksi', 'Unit Alat Dipinjam', 'Jenis Bahan Diambil'],
            'rows' => $rows,
        ];
    }

    private function usageByTeam(?string $dateFrom, ?string $dateTo, ?string $status): array
    {
        $transactions = Transaction::query()
            ->with(['technicians', 'toolLoanDetails', 'materialOutboundDetails'])
            ->when($dateFrom, fn($d) => $d->whereDate('transacted_at', '>=', $dateFrom))
            ->when($dateTo, fn($d) => $d->whereDate('transacted_at', '<=', $dateTo))
            ->when($status, fn($d) => $d->where('status', $status))
            ->get();

        $grouped = $transactions->groupBy(function (Transaction $tr) {
            if ($tr->team_name) {
                return $tr->team_name;
            }
            $names = $tr->technicians->pluck('name')->sort()->values()->join(', ');

            return $names !== '' ? $names : 'Tanpa Label Tim';
        });

        $rows = $grouped->map(function (Collection $items, string $teamLabel) {
            return [
                $teamLabel,
                $items->count(),
                $items->where('type', 'outbound')->count(),
                $items->where('type', 'return')->count(),
                $items->sum(fn(Transaction $tr) => $tr->toolLoanDetails->sum('borrowed_qty')),
                $items->sum(fn(Transaction $tr) => $tr->materialOutboundDetails->sum(fn($m) => (float) $m->qty)),
            ];
        })->values();

        return [
            'title' => self::reportTypes()['usage_by_team'],
            'columns' => ['Tim / Anggota', 'Total Transaksi', 'Pengambilan', 'Pengembalian', 'Unit Alat', 'Total Qty Bahan'],
            'rows' => $rows,
        ];
    }
}
