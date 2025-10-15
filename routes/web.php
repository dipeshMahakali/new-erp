<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\CompanySwitchController;
use App\Http\Controllers\DairyAnalysisController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;

// Route::get('/session-status', function () {
//     return response()->json([
//         'company_id' => session('company_id') ?? null,
//         'logged_in' => Auth::check(),
//     ]);
// })->name('session.status');

Route::middleware('auth')->group(
   function () {
      Route::prefix('company-selection')->as('company-selection.')->group(function () {
         Route::get('/', [CompanySwitchController::class, 'index'])->name('index');
         Route::get('/list', [CompanySwitchController::class, 'show'])->name('show');
         Route::post('/', [CompanySwitchController::class, 'store'])->name('store');
         Route::get('/exit', [CompanySwitchController::class, 'exit'])->name('exit');
      });

      Route::prefix('roles')->as('roles.')->group(function () {
         Route::get('/', [RoleController::class, 'index'])->name('index');
         Route::get('/create', [RoleController::class, 'create'])->name('create');
         Route::post('/', [RoleController::class, 'store'])->name('store');
         Route::get('/{roles}/edit', [RoleController::class, 'edit'])->name('edit');
         Route::put('/{roles}', [RoleController::class, 'update'])->name('update');
         Route::delete('/{roles}', [RoleController::class, 'destroy'])->name('destroy');
         Route::get('/{roles}/show', [RoleController::class, 'show'])->name('show');
         Route::post('/{roles}/restore', [RoleController::class, 'restore'])->name('restore');
         Route::get('/list', [RoleController::class, 'list'])->name('list');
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

         Route::prefix('vouchers')->group(function () {
            Route::prefix('purchase-orders')->as('purchase-orders.')->group(function () {
               Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
               Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
               Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
               // Route::get('/{purchaseOrder}/edit', [PurchaseOrderController::class, 'edit'])->name('edit');
               // Route::put('/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('update');
               // Route::delete('/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('destroy');
               // Route::get('/{purchaseOrder}/show', [PurchaseOrderController::class, 'show'])->name('show');
               // Route::post('/{purchaseOrder}/restore', [PurchaseOrderController::class, 'restore'])->name('restore');
               Route::get('/list', [PurchaseOrderController::class, 'list'])->name('list');
           });
         });

         Route::prefix('analysis')->group(function () {
            Route::prefix('dairy-analysis')->as('dairy-analysis.')->group(function () {
               Route::get('/', [DairyAnalysisController::class, 'index'])->name('index');
               Route::get('/create', [DairyAnalysisController::class, 'create'])->name('create');
               Route::post('/', [DairyAnalysisController::class, 'store'])->name('store');
               // Route::get('/list', [DairyAnalysisController::class, 'list'])->name('list');
               // Route::get('/{dairyAnalysis}/edit', [DairyAnalysisController::class, 'edit'])->name('edit');
               // Route::put('/{dairyAnalysis}', [DairyAnalysisController::class, 'update'])->name('update');
               // Route::delete('/{dairyAnalysis}', [DairyAnalysisController::class, 'destroy'])->name('destroy');
               // Route::get('/{dairyAnalysis}/show', [DairyAnalysisController::class, 'show'])->name('show');
               // Route::post('/{dairyAnalysis}/restore', [DairyAnalysisController::class, 'restore'])->name('restore');
               Route::post('/get-details', [DairyAnalysisController::class, 'getSalesInv']);
               Route::get('/get-parameter-details', [DairyAnalysisController::class, 'getParameterDetails']);
            });
         });
         
      });
   }
);

Route::prefix('users')->as('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
         Route::get('/create', [UserController::class, 'create'])->name('create');
         Route::post('/', [UserController::class, 'store'])->name('store');
         Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
         Route::put('/{user}/update', [UserController::class, 'update'])->name('update');
         Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
         Route::get('/{user}/show', [UserController::class, 'show'])->name('show');
         Route::post('/{user}/restore', [UserController::class, 'restore'])->name('restore');
         Route::get('/list', [UserController::class, 'list'])->name('list');
      });   

Route::fallback(function () {
   return response()->view('errors.404', [], 404);
});

require __DIR__ . '/old_route.php';
require __DIR__ . '/auth.php';
