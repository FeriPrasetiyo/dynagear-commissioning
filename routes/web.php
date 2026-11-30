<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\CommissioningReportController;
use App\Http\Controllers\ElectromotorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    // Jika user biasa, arahkan langsung ke daftar laporan
    if (!auth()->user()->isAdmin()) {
        return redirect()->route('reports.index');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('companies', CompanyController::class);
    Route::resource('devices', DeviceController::class);
    Route::resource('electromotors', ElectromotorController::class);

    // ==========================================
    // ⚠️ RUTE STATIS (LETAKKAN DI PALING ATAS)
    // ==========================================
    Route::get('/reports/print-filter', [CommissioningReportController::class, 'printByFilter'])->name('reports.print.filter');
    Route::get('/reports/print-visual-filter', [CommissioningReportController::class, 'printVisualByFilter'])->name('reports.print.visual.filter');

    // ==========================================
    // ROUTE RESOURCE & DINAMIS (DI BAWAHNYA)
    // ==========================================
    Route::resource('reports', CommissioningReportController::class);

    // Route Manajemen Item Inspeksi
    Route::get('/reports/{report}/items', [CommissioningReportController::class, 'indexItem'])->name('reports.item.index');
    Route::get('/reports/{report}/item/create', [CommissioningReportController::class, 'createItem'])->name('reports.item.create');
    Route::post('/reports/{report}/item', [CommissioningReportController::class, 'storeItem'])->name('reports.item.store');
    Route::get('/reports/{report}/item/{item}/edit', [CommissioningReportController::class, 'editItem'])->name('reports.item.edit');
    Route::put('/reports/{report}/item/{item}', [CommissioningReportController::class, 'updateItem'])->name('reports.item.update');
    Route::delete('/reports/{report}/item/{item}', [CommissioningReportController::class, 'destroyItem'])->name('reports.item.destroy');
    Route::get('/reports/{report_id}/items/print', [CommissioningReportController::class, 'printItems'])->name('reports.item.print');

    // Menu Visual Report per Laporan
    Route::get('/reports/{report_id}/visuals', [CommissioningReportController::class, 'indexVisual'])->name('reports.visual.index');
    Route::get('/reports/{report_id}/visuals/create', [CommissioningReportController::class, 'createVisual'])->name('reports.visual.create');
    Route::post('/reports/{report_id}/visuals', [CommissioningReportController::class, 'storeVisual'])->name('reports.visual.store');
    Route::get('/reports/{report_id}/visuals/{visual_id}/edit', [CommissioningReportController::class, 'editVisual'])->name('reports.visual.edit');
    Route::put('/reports/{report_id}/visuals/{visual_id}', [CommissioningReportController::class, 'updateVisual'])->name('reports.visual.update');
    Route::delete('/reports/{report_id}/visuals/{visual_id}', [CommissioningReportController::class, 'destroyVisual'])->name('reports.visual.destroy');

    // Rute Cetak Khusus Per Laporan
    Route::get('/reports/{report_id}/visuals/print', [CommissioningReportController::class, 'printVisualReport'])->name('reports.visual.print');
});

require __DIR__.'/auth.php';