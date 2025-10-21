<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\BrokerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource routes
    Route::resource('companies', CompanyController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('lots', LotController::class);
    Route::resource('brokers', BrokerController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('users', UserController::class);
    Route::resource('payment-types', PaymentTypeController::class);

    // Rota para buscar parcelas de uma venda
    Route::get('sales/{sale}/installments', [SaleController::class, 'installments'])->name('sales.installments');

    // Special routes
    Route::get('/available-lots', [LotController::class, 'available'])->name('lots.available');
    Route::post('/lots/{lot}/update-status', [LotController::class, 'updateStatus'])->name('lots.update-status');
    Route::get('/projects/{project}/map', [ProjectController::class, 'map'])->name('projects.map');
    Route::post('/projects/{project}/upload-kml', [ProjectController::class, 'uploadKml'])->name('projects.upload-kml');
    Route::get('/projects/{project}/kml-preview', [ProjectController::class, 'kmlPreview'])->name('projects.kml-preview');
    Route::post('/projects/{project}/confirm-kml', [ProjectController::class, 'confirmKml'])->name('projects.confirm-kml');

    // Special user routes
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Company settings routes (admin only)
    Route::get('/company-settings', [App\Http\Controllers\CompanySettingsController::class, 'edit'])->name('company-settings.edit');
    Route::put('/company-settings', [App\Http\Controllers\CompanySettingsController::class, 'update'])->name('company-settings.update');

// API routes for AJAX
Route::get('/api/projects/{project}/lots', [ProjectController::class, 'getLots'])->name('api.projects.lots');
Route::get('/api/projects/{project}/available-lots', [ProjectController::class, 'getAvailableLots'])->name('api.projects.available-lots');
});

require __DIR__.'/auth.php';
