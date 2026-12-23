<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyReturnRequest;
use App\Models\Tool;
use App\Models\ToolReturnDetail;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReturnVerificationController extends Controller
{
    public function index(): View
    {
        $pendingReturns = ToolReturnDetail::query()
            ->with(['tool', 'transaction.technicians', 'loanDetail.transaction'])
            ->pendingVerification()
            ->latest('id')
            ->paginate(15);

        $recentVerified = ToolReturnDetail::query()
            ->with(['tool', 'transaction.technicians'])
            ->where('verification_status', '!=', 'pending')
            ->latest('updated_at')
            ->limit(15)
            ->get();

        return view('admin.returns.index', compact('pendingReturns', 'recentVerified'));
    }

    public function verify(VerifyReturnRequest $request, ToolReturnDetail $returnDetail): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $returnDetail): void {
            /** @var ToolReturnDetail $detail */
            $detail = ToolReturnDetail::query()->lockForUpdate()->findOrFail($returnDetail->id);

            if ($detail->verification_status !== 'pending') {
                throw ValidationException::withMessages([
                    'return_detail' => 'Detail pengembalian ini sudah diverifikasi sebelumnya.',
                ]);
            }

            /** @var Tool $tool */
            $tool = Tool::query()->lockForUpdate()->findOrFail($detail->tool_id);
            $qty = (int) $detail->returned_qty;
            $status = $validated['verification_status'];

            $updates = [
                'condition' => $validated['condition_on_return'],
            ];

            if ($status === 'approved') {
                $updates['available_qty'] = $tool->available_qty + $qty;
                $updates['availability_status'] = 'tersedia';
            } elseif ($status === 'damaged') {
                $updates['damaged_qty'] = $tool->damaged_qty + $qty;
                if ($tool->available_qty === 0 && $tool->borrowed_qty === 0) {
                    $updates['availability_status'] = 'rusak';
                }
            } elseif ($status === 'maintenance') {
                $updates['maintenance_qty'] = $tool->maintenance_qty + $qty;
                if ($tool->available_qty === 0 && $tool->borrowed_qty === 0) {
                    $updates['availability_status'] = 'dalam_perawatan';
                }
            }

            $tool->update($updates);

            $detail->update([
                'verification_status' => $status,
                'condition_on_return' => $validated['condition_on_return'],
                'notes' => $validated['notes'] ?? $detail->notes,
            ]);

            $tx = Transaction::query()->with('toolReturnDetails')->find($detail->transaction_id);
            if ($tx) {
                $remainingPending = $tx->toolReturnDetails->where('verification_status', 'pending')->count();
                if ($remainingPending === 0) {
                    $tx->update([
                        'status' => 'verified',
                        'verified_by' => Auth::id(),
                        'verified_at' => now(),
                    ]);
                }
            }

            TransactionLog::query()->create([
                'transaction_id' => $detail->transaction_id,
                'action' => 'return_verified',
                'payload' => [
                    'tool_return_detail_id' => $detail->id,
                    'tool_id' => $tool->id,
                    'qty' => $qty,
                    'verification_status' => $status,
                    'condition_on_return' => $validated['condition_on_return'],
                ],
                'actor_user_id' => Auth::id(),
                'actor_label' => 'Admin: ' . Auth::user()->name,
            ]);
        });

        return back()->with('success', 'Kondisi pengembalian alat berhasil diverifikasi dan stok diperbarui.');
    }
}
