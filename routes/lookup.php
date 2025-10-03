<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LookupController;


Route::prefix('lookup')->as('lookup.')->group(function () {
    // Route::get('/tax-categories', [LookupController::class, 'taxCategories'])->name('taxCategories');
    // Route::get('/tax-categories-type', [LookupController::class, 'taxCategoriesType'])->name('taxCategoriesType');
    // Route::get('/account-group-type', [LookupController::class, 'accountGroupType'])->name('accountGroupType');
    Route::get('ajax/item', [LookupController::class, 'item'])->name('item');
    Route::get('ajax/account', [LookupController::class, 'account'])->name('account');
});
