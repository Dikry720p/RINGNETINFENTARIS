<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockAdjustmentRequest;
use App\Models\Material;
use App\Models\StockAdjustment;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function index(): View
    {
        $adjustments = StockAdjustment::query()
            ->with(['tool', 'material', 'adjuster'])
            ->latest('id')
            ->paginate(15);

        $tools = Tool::query()->where('is_active', true)->orderBy('name')->get();
        $materials = Material::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.stock_adjustments.index', compact('adjustments', 'tools', 'materials'));
    }

    public function store(StockAdjustmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $qtyAfter = (float) $validated['qty_after'];

            if ($qtyAfter < 0) {
                throw ValidationException::withMessages(['qty_after' => 'Stok tidak boleh negatif.']);
            }

            if ($validated['item_type'] === 'tool') {
                /** @var Tool $tool */
                $tool = Tool::query()->lockForUpdate()->findOrFail($validated['tool_id']);
                $qtyBefore = (float) $tool->available_qty;
                $targetAvailable = (int) round($qtyAfter);

                $newTotal = $targetAvailable + $tool->borrowed_qty + $tool->damaged_qty + $tool->maintenance_qty;
                if ($newTotal < 0) {
                    throw ValidationException::withMessages(['qty_after' => 'Total unit alat tidak valid.']);
                }

                $tool->update([
                    'available_qty' => $targetAvailable,
                    'total_qty' => $newTotal,
                    'availability_status' => $targetAvailable > 0 ? 'tersedia' : ($tool->borrowed_qty > 0 ? 'dipinjam' : $tool->availability_status),
                ]);

                StockAdjustment::query()->create([
                    'item_type' => 'tool',
                    'tool_id' => $tool->id,
                    'material_id' => null,
                    'qty_before' => $qtyBefore,
                    'qty_after' => $targetAvailable,
                    'reason' => $validated['reason'],
                    'adjusted_by' => Auth::id(),
                ]);
            } else {
                /** @var Material $material */
                $material = Material::query()->lockForUpdate()->findOrFail($validated['material_id']);
                $qtyBefore = (float) $material->stock_qty;

                $material->update([
                    'stock_qty' => $qtyAfter,
                ]);

                StockAdjustment::query()->create([
                    'item_type' => 'material',
                    'tool_id' => null,
                    'material_id' => $material->id,
                    'qty_before' => $qtyBefore,
                    'qty_after' => $qtyAfter,
                    'reason' => $validated['reason'],
                    'adjusted_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('admin.stock-adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil dicatat beserta alasannya.');
    }
}
