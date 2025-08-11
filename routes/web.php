<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanySelectorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\TaxController;

Route::middleware('auth')->group(
  function () {
    Route::get('/', [Analytics::class, 'index'])->name('dashboard');

    Route::group(['prefix' => 'select-company', 'as' => 'select-company.'], function () {
      Route::get('/', [CompanySelectorController::class, 'index'])->name('index');
      Route::get('/list', [CompanySelectorController::class, 'show'])->name('show');
    });

    Route::group(['prefix' => 'company', 'as' => 'company.'], function () {
      Route::get('/create', [CompanyController::class, 'index'])->name('index');
      Route::post('/store', [CompanyController::class, 'store'])->name('store');
    });

    Route::prefix('lookup')->group(function () {
      Route::get('/states', [LookupController::class, 'states'])->name('lookup.states');
    });

    Route::prefix('lookup')->group(function () {
      Route::get('/states', [LookupController::class, 'states'])->name('lookup.states');
    });

    //Master 
    Route::prefix('masters')->group(function () {
      // dd(111);s
      Route::group(['prefix' => 'tax-category', 'as' => 'tax-category.'], function () {
        Route::get('/', [TaxController::class, 'index'])->name('index');
        Route::get('/create', [TaxController::class, 'create'])->name('create');
      });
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
