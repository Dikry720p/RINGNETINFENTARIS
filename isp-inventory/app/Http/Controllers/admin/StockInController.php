<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockInRequest;
use App\Models\Material;
use App\Models\MaterialSerial;
use App\Models\StockIn;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(): View
    {
        $stockIns = StockIn::query()
            ->with(['creator', 'details.tool', 'details.material'])
            ->withCount('details')
            ->latest('received_date')
            ->latest('id')
            ->paginate(15);

        return view('admin.stock_ins.index', compact('stockIns'));
    }

    public function create(): View
    {
        $tools = Tool::query()->where('is_active', true)->orderBy('name')->get();
        $materials = Material::query()->where('is_active', true)->orderBy('name')->get();
        $suggestedCode = 'IN-' . now()->format('Ymd') . '-' . str_pad((string) (StockIn::query()->whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);

        return view('admin.stock_ins.create', compact('tools', 'materials', 'suggestedCode'));
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['creator', 'details.tool', 'details.material', 'details.serials']);

        return view('admin.stock_ins.show', compact('stockIn'));
    }

    public function store(StockInRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $stockIn = StockIn::query()->create([
                'reference_code' => $validated['reference_code'],
                'supplier_name' => $validated['supplier_name'] ?? null,
                'received_date' => $validated['received_date'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $index => $item) {
                $qty = (float) $item['qty'];

                if ($item['item_type'] === 'tool') {
                    /** @var Tool $tool */
                    $tool = Tool::query()->lockForUpdate()->findOrFail($item['tool_id']);
                    $intQty = (int) round($qty);

                    if ($intQty <= 0) {
                        throw ValidationException::withMessages([
                            "items.$index.qty" => 'Jumlah unit alat minimal 1.',
                        ]);
                    }

                    $detail = $stockIn->details()->create([
                        'item_type' => 'tool',
                        'tool_id' => $tool->id,
                        'material_id' => null,
                        'qty' => $intQty,
                        'condition' => $item['condition'],
                        'notes' => $item['notes'] ?? null,
                    ]);

                    $updates = [
                        'total_qty' => $tool->total_qty + $intQty,
                        'condition' => $item['condition'],
                    ];

                    if ($item['condition'] === 'baik' || $item['condition'] === 'perlu_kalibrasi') {
                        $updates['available_qty'] = $tool->available_qty + $intQty;
                        $updates['availability_status'] = $tool->borrowed_qty > 0 ? 'dipinjam' : 'tersedia';
                    } elseif ($item['condition'] === 'rusak_ringan' || $item['condition'] === 'rusak_berat') {
                        $updates['damaged_qty'] = $tool->damaged_qty + $intQty;
                        if ($tool->available_qty === 0 && $tool->borrowed_qty === 0) {
                            $updates['availability_status'] = 'rusak';
                        }
                    }

                    $tool->update($updates);
                } else {
                    /** @var Material $material */
                    $material = Material::query()->lockForUpdate()->findOrFail($item['material_id']);

                    $detail = $stockIn->details()->create([
                        'item_type' => 'material',
                        'tool_id' => null,
                        'material_id' => $material->id,
                        'qty' => $qty,
                        'condition' => $item['condition'],
                        'notes' => $item['notes'] ?? null,
                    ]);

                    $material->update([
                        'stock_qty' => (float) $material->stock_qty + $qty,
                    ]);

                    $parsedSerials = $this->parseSerialLines($item['serials_text'] ?? '');

                    if ($material->requires_serial && count($parsedSerials) > 0) {
                        if (count($parsedSerials) !== (int) round($qty)) {
                            throw ValidationException::withMessages([
                                "items.$index.serials_text" => "Jumlah baris SN/MAC ({$this->countLines($parsedSerials)}) harus sama dengan qty bahan ({$material->name}).",
                            ]);
                        }

                        foreach ($parsedSerials as $pair) {
                            MaterialSerial::query()->create([
                                'material_id' => $material->id,
                                'serial_number' => $pair['sn'] ?: null,
                                'mac_address' => $pair['mac'] ?: null,
                                'status' => 'available',
                                'stock_in_detail_id' => $detail->id,
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.stock-ins.index')
            ->with('success', 'Transaksi stok masuk berhasil disimpan dan stok telah diperbarui.');
    }

    /**
     * Format per baris: SN atau SN|MAC (contoh: ZTEG12345|AA:BB:CC:DD:EE:FF).
     *
     * @return array<int, array{sn: ?string, mac: ?string}>
     */
    private function parseSerialLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        $rows = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $rows[] = [
                'sn' => $parts[0] !== '' ? $parts[0] : null,
                'mac' => isset($parts[1]) && $parts[1] !== '' ? strtoupper($parts[1]) : null,
            ];
        }

        return $rows;
    }

    private function countLines(array $rows): int
    {
        return count($rows);
    }
}
