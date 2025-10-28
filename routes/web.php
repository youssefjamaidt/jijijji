<?php

use App\Http\Controllers\TrainingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : view('welcome');
})->name('welcome');

// Routes d'authentification Breeze
require __DIR__.'/auth.php';

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/home', [TrainingController::class, 'index'])->name('home');
    Route::get('/training/calendar', [TrainingController::class, 'calendar'])->name('training.calendar');
    Route::get('/training/plan', [TrainingController::class, 'plan'])->name('training.plan');
    Route::get('/training/stats', [TrainingController::class, 'stats'])->name('training.stats');
    Route::get('/training/settings', [TrainingController::class, 'settings'])->name('training.settings');
    Route::post('/training/settings', [TrainingController::class, 'updateSettings'])->name('training.updateSettings');
    Route::post('/training/reset', [TrainingController::class, 'reset'])->name('training.reset');
    Route::post('/training/export', [TrainingController::class, 'export'])->name('training.export');
    
    // Tableau de bord interactif des nageurs
    Route::get('/swimmers-dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/swimmer/{swimmer}', [DashboardController::class, 'getSwimmerData'])->name('dashboard.swimmer.data');
    Route::post('/dashboard/daily-data', [DashboardController::class, 'storeDailyData'])->name('dashboard.daily-data.store');
    Route::post('/dashboard/swimmer', [DashboardController::class, 'storeSwimmer'])->name('dashboard.swimmer.store');
}); // ← L'ACCOLADE MANQUANTE ICI !