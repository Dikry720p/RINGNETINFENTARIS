<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Tool;
use App\Models\ToolLoanDetail;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tools = Tool::query()->where('is_active', true);

        $totalTools = (int) (clone $tools)->sum('total_qty');
        $availableTools = (int) (clone $tools)->sum('available_qty');
        $borrowedTools = (int) (clone $tools)->sum('borrowed_qty');
        $damagedOrMaintenanceTools = (int) (clone $tools)->sum('damaged_qty')
            + (int) (clone $tools)->sum('maintenance_qty');

        $materialTypesCount = Material::query()->where('is_active', true)->count();
        $totalMaterialStock = (float) Material::query()->where('is_active', true)->sum('stock_qty');

        $todayTransactionsCount = Transaction::query()->today()->count();
        $pendingReturnsCount = ToolLoanDetail::query()->unreturned()->count();

        $lowStockMaterials = Material::query()
            ->with('category')
            ->lowStock()
            ->orderBy('stock_qty')
            ->limit(8)
            ->get();

        $recentTransactions = Transaction::query()
            ->with(['technicians', 'toolLoanDetails.tool', 'materialOutboundDetails.material'])
            ->latest('transacted_at')
            ->limit(10)
            ->get();

        $chartData = [
            'tools' => [
                'tersedia' => $availableTools,
                'dipinjam' => $borrowedTools,
                'rusak' => (int) Tool::query()->where('is_active', true)->sum('damaged_qty'),
                'perawatan' => (int) Tool::query()->where('is_active', true)->sum('maintenance_qty'),
            ],
        ];

        return view('admin.dashboard', compact(
            'totalTools',
            'availableTools',
            'borrowedTools',
            'damagedOrMaintenanceTools',
            'materialTypesCount',
            'totalMaterialStock',
            'todayTransactionsCount',
            'pendingReturnsCount',
            'lowStockMaterials',
            'recentTransactions',
            'chartData'
        ));
    }
}
