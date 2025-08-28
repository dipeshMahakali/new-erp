<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\TaxCategoryController;


// Protected routes - company and year selected
Route::middleware(['check.company.year'])->group(function () {
    // Route::get('/', [Analytics::class, 'index'])->name('dashboard');
    // Route::prefix('lookup')->group(function () {
    //    Route::get('/states', [LookupController::class, 'states'])->name('lookup.states');
    // });
    Route::prefix('masters')->group(function () {
        Route::prefix('tax-category')->as('tax-category.')->group(function () {
            Route::get('/', [TaxCategoryController::class, 'index'])->name('index');
            Route::get('/create', [TaxCategoryController::class, 'create'])->name('create');
            Route::post('/', [TaxCategoryController::class, 'store'])->name('store');
            Route::get('/{taxCategory}/edit', [TaxCategoryController::class, 'edit'])->name('edit');
            Route::put('/{taxCategory}', [TaxCategoryController::class, 'update'])->name('update');
            Route::delete('/{taxCategory}', [TaxCategoryController::class, 'destroy'])->name('destroy');
            Route::get('/{taxCategory}/show', [TaxCategoryController::class, 'show'])->name('show');
        });
    });
});
