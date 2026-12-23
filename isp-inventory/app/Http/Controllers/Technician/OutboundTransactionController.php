<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\OutboundTransactionRequest;
use App\Models\Material;
use App\Models\MaterialSerial;
use App\Models\Technician;
use App\Models\Tool;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OutboundTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $technicianId = $request->integer('technician_id') ?: null;
        $technicians = Technician::query()->active()->orderBy('name')->get();

        $transactions = Transaction::query()
            ->with([
                'technicians',
                'toolLoanDetails.tool',
                'materialOutboundDetails.material',
                'materialOutboundDetails.serials',
            ])
            ->when($technicianId, function ($query) use ($technicianId) {
                $query->whereHas('technicians', fn($q) => $q->where('technicians.id', $technicianId));
            })
            ->latest('transacted_at')
            ->paginate(20)
            ->withQueryString();

        return view('technician.transactions.index', compact('technicians', 'technicianId', 'transactions'));
    }

    public function create(): View
    {
        $technicians = Technician::query()->active()->orderBy('name')->get();
        $tools = Tool::query()
            ->with('category')
            ->active()
            ->where('available_qty', '>', 0)
            ->orderBy('name')
            ->get();

        $materials = Material::query()
            ->with([
                'category',
                'serials' => fn($q) => $q->where('status', 'available')->orderBy('serial_number'),
            ])
            ->active()
            ->where('stock_qty', '>', 0)
            ->orderBy('name')
            ->get();

        $submissionToken = (string) Str::uuid();

        return view('technician.transactions.create', compact(
            'technicians',
            'tools',
            'materials',
            'submissionToken'
        ));
    }

    public function store(OutboundTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $token = $validated['submission_token'];

        // Cegah transaksi ganda akibat klik berulang / refresh dengan token yang sama
        $existing = TransactionLog::query()
            ->where('action', 'outbound_submitted')
            ->where('payload->submission_token', $token)
            ->first();

        if ($existing) {
            return redirect()
                ->route('technician.transactions.index')
                ->with('success', 'Transaksi sudah tercatat sebelumnya (cegah duplikasi).');
        }

        $selectedTools = collect($validated['tools'] ?? [])
            ->filter(fn($row) => ! empty($row['selected']) && (int) ($row['qty'] ?? 0) > 0);

        $selectedMaterials = collect($validated['materials'] ?? [])
            ->filter(fn($row) => (float) ($row['qty'] ?? 0) > 0);

        if ($selectedTools->isEmpty() && $selectedMaterials->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['items' => 'Pilih minimal satu alat atau isi jumlah bahan/material yang diambil.']);
        }

        $transaction = DB::transaction(function () use ($validated, $request, $token, $selectedTools, $selectedMaterials): Transaction {
            // Kunci ulang log token di dalam transaksi untuk menangkal race condition
            $alreadyLocked = TransactionLog::query()
                ->where('action', 'outbound_submitted')
                ->where('payload->submission_token', $token)
                ->lockForUpdate()
                ->exists();

            if ($alreadyLocked) {
                throw ValidationException::withMessages([
                    'submission_token' => 'Transaksi dengan token ini sudah diproses.',
                ]);
            }

            $code = $this->generateTransactionCode();

            $transaction = Transaction::query()->create([
                'code' => $code,
                'type' => 'outbound',
                'status' => 'submitted',
                'team_name' => $validated['team_name'] ?? null,
                'client_ip' => $request->ip(),
                'notes' => $validated['notes'] ?? null,
                'transacted_at' => now(),
            ]);

            $techIds = array_values(array_unique(array_map('intval', $validated['technician_ids'])));
            $pivotData = [];
            foreach ($techIds as $index => $techId) {
                $pivotData[$techId] = ['is_submitter' => $index === 0];
            }
            $transaction->technicians()->sync($pivotData);

            // Proses checklist peminjaman alat
            foreach ($selectedTools as $toolId => $row) {
                $qty = (int) $row['qty'];

                /** @var Tool $tool */
                $tool = Tool::query()->lockForUpdate()->findOrFail((int) $toolId);

                if (! $tool->is_active || $tool->available_qty < $qty) {
                    throw ValidationException::withMessages([
                        "tools.$toolId.qty" => "Stok tersedia untuk {$tool->name} tidak mencukupi (tersedia: {$tool->available_qty}).",
                    ]);
                }

                $transaction->toolLoanDetails()->create([
                    'tool_id' => $tool->id,
                    'borrowed_qty' => $qty,
                    'returned_qty' => 0,
                    'condition_on_loan' => $tool->condition,
                    'status' => 'borrowed',
                ]);

                $newAvailable = $tool->available_qty - $qty;
                $newBorrowed = $tool->borrowed_qty + $qty;

                $tool->update([
                    'available_qty' => $newAvailable,
                    'borrowed_qty' => $newBorrowed,
                    'availability_status' => $newAvailable === 0 ? 'dipinjam' : $tool->availability_status,
                ]);
            }

            // Proses pengambilan bahan/material + SN/MAC modem
            foreach ($selectedMaterials as $materialId => $row) {
                $qty = (float) $row['qty'];

                /** @var Material $material */
                $material = Material::query()->lockForUpdate()->findOrFail((int) $materialId);

                if (! $material->is_active || (float) $material->stock_qty < $qty) {
                    throw ValidationException::withMessages([
                        "materials.$materialId.qty" => "Stok {$material->name} tidak mencukupi (tersedia: {$material->stock_qty} {$material->unit}).",
                    ]);
                }

                $outboundDetail = $transaction->materialOutboundDetails()->create([
                    'material_id' => $material->id,
                    'qty' => $qty,
                    'notes' => null,
                ]);

                $material->update([
                    'stock_qty' => (float) $material->stock_qty - $qty,
                ]);

                // 1) Serial yang dipilih dari stok tersedia
                $serialIds = array_values(array_unique(array_map('intval', $row['serial_ids'] ?? [])));
                if (! empty($serialIds)) {
                    $serials = MaterialSerial::query()
                        ->where('material_id', $material->id)
                        ->where('status', 'available')
                        ->whereIn('id', $serialIds)
                        ->lockForUpdate()
                        ->get();

                    if ($serials->count() !== count($serialIds)) {
                        throw ValidationException::withMessages([
                            "materials.$materialId.serial_ids" => "Beberapa SN/MAC {$material->name} sudah tidak tersedia.",
                        ]);
                    }

                    foreach ($serials as $serial) {
                        $serial->update([
                            'status' => 'assigned',
                            'material_outbound_detail_id' => $outboundDetail->id,
                        ]);
                    }
                }

                // 2) Input manual SN|MAC (jika modem belum terdaftar di material_serials)
                $manualRows = $this->parseManualSerials($row['serials_manual'] ?? '');
                foreach ($manualRows as $pair) {
                    MaterialSerial::query()->create([
                        'material_id' => $material->id,
                        'serial_number' => $pair['sn'],
                        'mac_address' => $pair['mac'],
                        'status' => 'assigned',
                        'material_outbound_detail_id' => $outboundDetail->id,
                    ]);
                }

                $totalAssignedSerials = count($serialIds) + count($manualRows);
                if ($material->requires_serial && $totalAssignedSerials > 0 && $totalAssignedSerials !== (int) round($qty)) {
                    throw ValidationException::withMessages([
                        "materials.$materialId.qty" => "Jumlah SN/MAC ({$totalAssignedSerials}) harus sama dengan qty {$material->name} ({$qty}).",
                    ]);
                }
            }

            TransactionLog::query()->create([
                'transaction_id' => $transaction->id,
                'action' => 'outbound_submitted',
                'payload' => [
                    'submission_token' => $token,
                    'technician_ids' => $techIds,
                    'tools_count' => $selectedTools->count(),
                    'materials_count' => $selectedMaterials->count(),
                ],
                'actor_user_id' => null,
                'actor_label' => 'Teknisi (LAN ' . $request->ip() . ')',
            ]);

            return $transaction;
        });

        return redirect()
            ->route('technician.transactions.index')
            ->with('success', "Transaksi {$transaction->code} berhasil dikirim. Stok alat & bahan telah diperbarui.");
    }

    private function generateTransactionCode(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $lastCode = Transaction::query()
            ->where('code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('code');

        $nextSeq = 1;
        if ($lastCode) {
            $nextSeq = ((int) substr($lastCode, -4)) + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<int, array{sn: ?string, mac: ?string}>
     */
    private function parseManualSerials(string $raw): array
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
}
