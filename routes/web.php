<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountGroupController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanySelectorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\TaxCategoryController;

Route::middleware('auth')->group(
   function () {
      Route::group(['prefix' => 'select-company', 'as' => 'select-company.'], function () {
         Route::get('/', [CompanySelectorController::class, 'index'])->name('index');
         Route::get('/list', [CompanySelectorController::class, 'show'])->name('show');
         Route::post('/store', [CompanySelectorController::class, 'store'])->name('store');
      });


      Route::group(['prefix' => 'company', 'as' => 'company.'], function () {
         Route::get('/create', [CompanyController::class, 'index'])->name('index');
         Route::post('/store', [CompanyController::class, 'store'])->name('store');
      });

      Route::middleware(['check.company.year'])->group(function () {
         Route::get('/', [Analytics::class, 'index'])->name('dashboard');


         
         Route::prefix('lookup')->as('lookup.')->group(function () {
            Route::get('/tax-categories', [LookupController::class, 'taxCategories'])->name('taxCategories');
            Route::get('/tax-categories-type', [LookupController::class, 'taxCategoriesType'])->name('taxCategoriesType');
            Route::get('/account-group-type', [LookupController::class, 'accountGroupType'])->name('accountGroupType');
            Route::get('/account-parent-group', [LookupController::class, 'accountParentGroup'])->name('accountParentGroup');
         });
         

         //Master
         // Route::prefix('masters')->group(function () {
         //    Route::group(['prefix' => 'tax-category', 'as' => 'tax-category.'], function () {
         //       Route::get('/', [TaxCategoryController::class, 'index'])->name('index');
         //       Route::get('/create', [TaxCategoryController::class, 'create'])->name('create');
         //       Route::post('/store', [TaxCategoryController::class, 'store'])->name('store');
         //       Route::post('/edit', [TaxCategoryController::class, 'edit'])->name('edit');
         //       Route::post('/destroy', [TaxCategoryController::class, 'destroy'])->name('destroy');
         //    });
         // });
         Route::prefix('masters')->group(function () {
            Route::prefix('tax-category')->as('tax-category.')->group(function () {
               Route::get('/', [TaxCategoryController::class, 'index'])->name('index');       // DataTable
               Route::get('/create', [TaxCategoryController::class, 'create'])->name('create'); // load create modal
               Route::post('/', [TaxCategoryController::class, 'store'])->name('store');       // store new
               Route::get('/{taxCategory}/edit', [TaxCategoryController::class, 'edit'])->name('edit'); // load edit modal
               Route::put('/{taxCategory}', [TaxCategoryController::class, 'update'])->name('update');   // update
               Route::delete('/{taxCategory}', [TaxCategoryController::class, 'destroy'])->name('destroy'); // delete
               Route::get('/{taxCategory}/show', [TaxCategoryController::class, 'show'])->name('show'); // load view modal
               Route::get('/list', [TaxCategoryController::class, 'list'])->name('list');
               Route::post('/{taxCategory}/restore', [TaxCategoryController::class, 'restore'])->name('restore');
            });

            Route::prefix('account')->as('account.')->group(function () {
               Route::get('/', [AccountController::class, 'index'])->name('index');
               // Route::get('/create', [TaxCategoryController::class, 'create'])->name('create'); // load create modal
               // Route::post('/', [TaxCategoryController::class, 'store'])->name('store');       // store new
               // Route::get('/{taxCategory}/edit', [TaxCategoryController::class, 'edit'])->name('edit'); // load edit modal
               // Route::put('/{taxCategory}', [TaxCategoryController::class, 'update'])->name('update');   // update
               // Route::delete('/{taxCategory}', [TaxCategoryController::class, 'destroy'])->name('destroy'); // delete
               // Route::get('/{taxCategory}/show', [TaxCategoryController::class, 'show'])->name('show'); // load view modal

            });

            Route::prefix('account-group')->as('account-group.')->group(function () {
               Route::get('/', [AccountGroupController::class, 'index'])->name('index');
               Route::get('/create', [AccountGroupController::class, 'create'])->name('create'); // load create modal
               Route::post('/', [AccountGroupController::class, 'store'])->name('store');       // store new
               Route::get('/{accountGroup}/edit', [AccountGroupController::class, 'edit'])->name('edit'); // load edit modal
               Route::put('/{accountGroup}', [AccountGroupController::class, 'update'])->name('update');   // update
               Route::delete('/{accountGroup}', [AccountGroupController::class, 'destroy'])->name('destroy'); // delete
               Route::get('/{accountGroup}/show', [AccountGroupController::class, 'show'])->name('show'); // load view modal

            });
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
