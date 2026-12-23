<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaterialOutboundDetail;
use App\Models\Technician;
use App\Models\ToolLoanDetail;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionMonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->input('q', '')),
            'type' => $request->input('type', ''),
            'status' => $request->input('status', ''),
            'technician_id' => $request->integer('technician_id') ?: null,
            'date_from' => $request->input('date_from', ''),
            'date_to' => $request->input('date_to', ''),
        ];

        $technicians = Technician::query()->withTrashed()->orderBy('name')->get();

        $transactionsQuery = Transaction::query()
            ->with([
                'technicians',
                'verifier',
                'toolLoanDetails.tool',
                'toolReturnDetails.tool',
                'materialOutboundDetails.material',
                'materialOutboundDetails.serials',
            ])
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $q = $filters['q'];
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('team_name', 'like', "%{$q}%")
                        ->orWhere('notes', 'like', "%{$q}%")
                        ->orWhereHas('technicians', fn($t) => $t->where('name', 'like', "%{$q}%"));
                });
            })
            ->when(in_array($filters['type'], ['outbound', 'return'], true), fn($q) => $q->where('type', $filters['type']))
            ->when($filters['status'] !== '', fn($q) => $q->where('status', $filters['status']))
            ->when($filters['technician_id'], function ($q) use ($filters) {
                $q->whereHas('technicians', fn($t) => $t->where('technicians.id', $filters['technician_id']));
            })
            ->when($filters['date_from'] !== '', fn($q) => $q->whereDate('transacted_at', '>=', $filters['date_from']))
            ->when($filters['date_to'] !== '', fn($q) => $q->whereDate('transacted_at', '<=', $filters['date_to']));

        $summary = [
            'total_filtered' => (clone $transactionsQuery)->count(),
            'outbound_count' => (clone $transactionsQuery)->where('type', 'outbound')->count(),
            'return_count' => (clone $transactionsQuery)->where('type', 'return')->count(),
            'active_loans_qty' => (int) ToolLoanDetail::query()->unreturned()->selectRaw('COALESCE(SUM(borrowed_qty - returned_qty), 0) as s')->value('s'),
        ];

        $transactions = $transactionsQuery
            ->latest('transacted_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $activeLoans = ToolLoanDetail::query()
            ->with(['tool', 'transaction.technicians'])
            ->unreturned()
            ->latest('id')
            ->limit(25)
            ->get();

        $materialOutbounds = MaterialOutboundDetail::query()
            ->with(['material', 'serials', 'transaction.technicians'])
            ->latest('id')
            ->limit(25)
            ->get();

        $logs = TransactionLog::query()
            ->with(['transaction', 'actor'])
            ->latest('id')
            ->paginate(20, ['*'], 'logs_page')
            ->withQueryString();

        return view('admin.transactions.index', compact(
            'filters',
            'technicians',
            'summary',
            'transactions',
            'activeLoans',
            'materialOutbounds',
            'logs'
        ));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load([
            'technicians',
            'verifier',
            'toolLoanDetails.tool',
            'toolLoanDetails.returnDetails.transaction',
            'toolReturnDetails.tool',
            'toolReturnDetails.loanDetail.transaction',
            'materialOutboundDetails.material',
            'materialOutboundDetails.serials',
            'logs.actor',
        ]);

        return view('admin.transactions.show', compact('transaction'));
    }
}
