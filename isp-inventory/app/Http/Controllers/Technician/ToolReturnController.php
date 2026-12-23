<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\ReturnToolRequest;
use App\Models\Technician;
use App\Models\Tool;
use App\Models\ToolLoanDetail;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ToolReturnController extends Controller
{
    public function index(Request $request): View
    {
        $technicianId = $request->integer('technician_id') ?: null;
        $technicians = Technician::query()->active()->orderBy('name')->get();

        $activeLoans = ToolLoanDetail::query()
            ->with(['tool.category', 'transaction.technicians'])
            ->unreturned()
            ->when($technicianId, function ($query) use ($technicianId) {
                $query->whereHas('transaction.technicians', fn($q) => $q->where('technicians.id', $technicianId));
            })
            ->latest('id')
            ->get()
            ->groupBy('transaction_id');

        $submissionToken = (string) Str::uuid();

        return view('technician.returns.index', compact(
            'technicians',
            'technicianId',
            'activeLoans',
            'submissionToken'
        ));
    }

    public function store(ReturnToolRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $token = $validated['submission_token'];

        $existing = TransactionLog::query()
            ->where('action', 'return_submitted')
            ->where('payload->submission_token', $token)
            ->first();

        if ($existing) {
            return redirect()
                ->route('technician.returns.index')
                ->with('success', 'Pengembalian sudah tercatat sebelumnya (cegah duplikasi).');
        }

        $selectedReturns = collect($validated['returns'])
            ->filter(fn($row) => ! empty($row['selected']) && (int) ($row['qty'] ?? 0) > 0);

        if ($selectedReturns->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['returns' => 'Centang minimal satu alat yang dikembalikan beserta jumlah unitnya.']);
        }

        $returnTx = DB::transaction(function () use ($validated, $request, $token, $selectedReturns): Transaction {
            $lockedDup = TransactionLog::query()
                ->where('action', 'return_submitted')
                ->where('payload->submission_token', $token)
                ->lockForUpdate()
                ->exists();

            if ($lockedDup) {
                throw ValidationException::withMessages([
                    'submission_token' => 'Transaksi pengembalian dengan token ini sudah diproses.',
                ]);
            }

            $returnTx = Transaction::query()->create([
                'code' => $this->generateReturnCode(),
                'type' => 'return',
                'status' => 'pending_verification',
                'client_ip' => $request->ip(),
                'notes' => $validated['notes'] ?? null,
                'transacted_at' => now(),
            ]);

            $techIds = array_values(array_unique(array_map('intval', $validated['technician_ids'])));
            $pivot = [];
            foreach ($techIds as $index => $techId) {
                $pivot[$techId] = ['is_submitter' => $index === 0];
            }
            $returnTx->technicians()->sync($pivot);

            $loanTxIds = [];

            foreach ($selectedReturns as $loanDetailId => $row) {
                $qty = (int) $row['qty'];
                $condition = $row['condition'] ?? 'baik';

                /** @var ToolLoanDetail $loanDetail */
                $loanDetail = ToolLoanDetail::query()
                    ->with('transaction')
                    ->lockForUpdate()
                    ->findOrFail((int) $loanDetailId);

                $remaining = $loanDetail->borrowed_qty - $loanDetail->returned_qty;
                if ($qty > $remaining) {
                    throw ValidationException::withMessages([
                        "returns.$loanDetailId.qty" => "Jumlah kembali ({$qty}) melebihi sisa pinjaman ({$remaining}).",
                    ]);
                }

                // Riwayat peminjaman awal tidak dihapus; hanya returned_qty & status yang diupdate
                $newReturnedQty = $loanDetail->returned_qty + $qty;
                $loanDetail->update([
                    'returned_qty' => $newReturnedQty,
                    'status' => $newReturnedQty >= $loanDetail->borrowed_qty ? 'returned' : 'partial',
                ]);

                $returnTx->toolReturnDetails()->create([
                    'tool_loan_detail_id' => $loanDetail->id,
                    'tool_id' => $loanDetail->tool_id,
                    'returned_qty' => $qty,
                    'condition_on_return' => $condition,
                    'verification_status' => 'pending',
                    'notes' => $row['notes'] ?? null,
                ]);

                // Kurangi unit dipinjam pada master tool (menunggu verifikasi admin untuk masuk tersedia/rusak/perawatan)
                /** @var Tool $tool */
                $tool = Tool::query()->lockForUpdate()->findOrFail($loanDetail->tool_id);
                $newBorrowed = max(0, $tool->borrowed_qty - $qty);
                $tool->update([
                    'borrowed_qty' => $newBorrowed,
                ]);

                $loanTxIds[] = $loanDetail->transaction_id;
            }

            // Perbarui status transaksi peminjaman asal
            foreach (array_unique($loanTxIds) as $loanTxId) {
                $loanTx = Transaction::query()->with('toolLoanDetails')->find($loanTxId);
                if (! $loanTx) {
                    continue;
                }
                $allReturned = $loanTx->toolLoanDetails->every(fn($d) => $d->returned_qty >= $d->borrowed_qty);
                $loanTx->update([
                    'status' => $allReturned ? 'completed' : 'partially_returned',
                ]);
            }

            TransactionLog::query()->create([
                'transaction_id' => $returnTx->id,
                'action' => 'return_submitted',
                'payload' => [
                    'submission_token' => $token,
                    'loan_transaction_ids' => array_values(array_unique($loanTxIds)),
                    'returned_items_count' => $selectedReturns->count(),
                ],
                'actor_user_id' => null,
                'actor_label' => 'Teknisi (LAN ' . $request->ip() . ')',
            ]);

            return $returnTx;
        });

        return redirect()
            ->route('technician.returns.index')
            ->with('success', "Pengembalian {$returnTx->code} terkirim. Menunggu pemeriksaan & konfirmasi kondisi oleh admin.");
    }

    private function generateReturnCode(): string
    {
        $prefix = 'RTN-' . now()->format('Ymd') . '-';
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
}
