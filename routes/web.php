<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\OutboundController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/api/dashboard-chart-data', [DashboardController::class, 'getChartData'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.chart-data');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute CRUD untuk Kelola Barang
    Route::resource('inventory', InventoryController::class);
    Route::post('/inventory/{inventory}/add-stock', [InventoryController::class, 'addStock'])->name('inventory.add-stock');
    Route::resource('prediction', PredictionController::class)->only(['index', 'show']);
    Route::get('/api/predictions', [PredictionController::class, 'getPredictionsApi'])->name('api.predictions');
    Route::resource('outbound', OutboundController::class)->only(['index', 'store']);
    Route::get('/analisis-tren', [AnalysisController::class, 'index'])->name('analisis.index');

    Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
    Route::get('/laporan/export-pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/laporan/export-excel', [ReportController::class, 'exportExcel'])->name('report.excel');
});

require __DIR__.'/auth.php';