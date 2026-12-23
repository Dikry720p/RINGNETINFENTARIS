<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StockInController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Technician\OutboundTransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReturnVerificationController;
use App\Http\Controllers\Technician\ToolReturnController;
use App\Http\Controllers\Admin\TransactionMonitoringController;
use App\Http\Controllers\Admin\ReportController;


// Halaman utama mengarah ke portal teknisi (LAN)
Route::middleware('lan.only')->group(function () {
    Route::get('/', fn() => redirect()->route('technician.transactions.create'));

    Route::prefix('teknisi')->name('technician.')->group(function () {

        // Di dalam Route::prefix('teknisi')->name('technician.')->group(...):
        Route::get('/pengambilan', [OutboundTransactionController::class, 'create'])->name('transactions.create');
        Route::post('/pengambilan', [OutboundTransactionController::class, 'store'])->name('transactions.store');
        Route::get('/riwayat', [OutboundTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/pengembalian', [ToolReturnController::class, 'index'])->name('returns.index');
        Route::post('/pengembalian', [ToolReturnController::class, 'store'])->name('returns.store');
    });
});

// Area Admin (wajib login Breeze)
Route::middleware(['auth', 'admin.auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::patch('technicians/{technician}/toggle', [TechnicianController::class, 'toggleActive'])->name('technicians.toggle');
        Route::resource('technicians', TechnicianController::class)->except(['show']);

        Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggleActive'])->name('categories.toggle');
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::patch('tools/{tool}/toggle', [ToolController::class, 'toggleActive'])->name('tools.toggle');
        Route::resource('tools', ToolController::class)->except(['show']);

        Route::patch('materials/{material}/toggle', [MaterialController::class, 'toggleActive'])->name('materials.toggle');
        Route::resource('materials', MaterialController::class)->except(['show']);
        Route::resource('stock-ins', StockInController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('stock-adjustments', [StockAdjustmentController::class, 'index'])->name('stock-adjustments.index');
        Route::post('stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');
        Route::get('returns', [ReturnVerificationController::class, 'index'])->name('returns.index');
        Route::post('returns/{returnDetail}/verify', [ReturnVerificationController::class, 'verify'])->name('returns.verify');
        Route::get('transactions', [TransactionMonitoringController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [TransactionMonitoringController::class, 'show'])->name('transactions.show');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    });

// Kompatibilitas redirect bawaan Breeze (/dashboard -> /admin/dashboard)
Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'admin.auth'])
    ->name('dashboard');

require __DIR__ . '/auth.php';
