<?php
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama mengarah ke portal teknisi (LAN)
Route::middleware('lan.only')->group(function () {
    Route::get('/', fn () => redirect()->route('technician.transactions.create'));

    Route::prefix('teknisi')->name('technician.')->group(function () {
        Route::get('/pengambilan', function () {
            return response('Portal Teknisi: Form Pengambilan Inventaris (Tahap 8)', 200);
        })->name('transactions.create');

        Route::post('/pengambilan', function () {
            return response('Submit Pengambilan (Tahap 8)', 201);
        })->name('transactions.store');

        Route::get('/pengembalian', function () {
            return response('Portal Teknisi: Checklist Pengembalian Alat (Tahap 9)', 200);
        })->name('returns.index');

        Route::post('/pengembalian', function () {
            return response('Submit Pengembalian (Tahap 9)', 201);
        })->name('returns.store');

        Route::get('/riwayat', function () {
            return response('Portal Teknisi: Status & Riwayat Transaksi Tim (Tahap 8/10)', 200);
        })->name('transactions.index');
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
    });

// Kompatibilitas redirect bawaan Breeze (/dashboard -> /admin/dashboard)
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'admin.auth'])
    ->name('dashboard');

require __DIR__.'/auth.php';