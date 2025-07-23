<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanySelectorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\LookupController;

Route::middleware('auth')->group(
  function () {
    Route::get('/', [Analytics::class, 'index'])->name('dashboard');

    Route::prefix('select-company')->group(function () {
      Route::get('/', [CompanySelectorController::class, 'index'])->name('select-company.index');
      Route::get('/modal', [CompanySelectorController::class, 'show'])->name('select-company.show');
    });

    Route::prefix('company')->group(function () {
      Route::get('/create', [CompanyController::class, 'index'])->name('company.index');
      Route::post('/store', [CompanyController::class, 'store'])->name('company.store');
    });

    Route::prefix('lookup')->group(function () {
      Route::get('/states', [LookupController::class, 'states'])->name('lookup.states');
    });




    // Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    // Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
  }
);


Route::fallback(function () {
  return response()->view('errors.404', [], 404);
});

require __DIR__ . '/old_route.php';
require __DIR__ . '/auth.php';
