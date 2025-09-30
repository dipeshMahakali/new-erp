<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LookupController;


Route::prefix('lookup')->as('lookup.')->group(function () {
    Route::get('/tax-categories', [LookupController::class, 'taxCategories'])->name('taxCategories');
    Route::get('/tax-categories-type', [LookupController::class, 'taxCategoriesType'])->name('taxCategoriesType');
    Route::get('/account-group-type', [LookupController::class, 'accountGroupType'])->name('accountGroupType');
    Route::get('/account-parent-group', [LookupController::class, 'accountParentGroup'])->name('accountParentGroup');
});
