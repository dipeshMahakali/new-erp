<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\CompanySwitchController;

Route::middleware('auth')->group(
   function () {
      Route::prefix('company-selection')->as('company-selection.')->group(function () {
         Route::get('/', [CompanySwitchController::class, 'index'])->name('index');
         Route::get('/list', [CompanySwitchController::class, 'show'])->name('show');
         Route::post('/', [CompanySwitchController::class, 'store'])->name('store');
      });

      Route::prefix('companies')->as('companies.')->group(function () {
         Route::get('/', [CompanyController::class, 'index'])->name('index');
         Route::get('/create', [CompanyController::class, 'create'])->name('create');
         Route::post('/', [CompanyController::class, 'store'])->name('store');
         // Route::get('/{company}/edit', [CompanyController::class, 'edit'])->name('edit');
         // Route::put('/{company}', [CompanyController::class, 'update'])->name('update');
         // Route::delete('/{company}', [CompanyController::class, 'destroy'])->name('destroy');
         // Route::get('/{company}/show', [CompanyController::class, 'show'])->name('show');
         // Route::post('/{company}/restore', [CompanyController::class, 'restore'])->name('restore');
         // Route::get('/list', [CompanyController::class, 'list'])->name('list');
      });

      Route::middleware(['check.company.year'])->group(function () {
         Route::get('/', [Analytics::class, 'index'])->name('dashboard');


         require __DIR__ . '/lookup.php'; // Including lookup routes

         Route::prefix('masters')->group(function () {
            require __DIR__ . '/master.php';
         });
      });
   }
);


Route::fallback(function () {
   return response()->view('errors.404', [], 404);
});

require __DIR__ . '/old_route.php';
require __DIR__ . '/auth.php';
