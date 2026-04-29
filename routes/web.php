<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\InventoryLotController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TreeSpeciesController;
use App\Http\Controllers\TreeTagController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [PublicPageController::class, 'home'])->name('public.home');
Route::get('/pricing', [PublicPageController::class, 'pricing'])->name('public.pricing');
Route::get('/demo', [PublicPageController::class, 'demo'])->name('public.demo');
Route::post('/demo-login', DemoLoginController::class)->name('demo.login');

// Authenticated app
Route::middleware(['auth', 'set.current.farm'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('farms', FarmController::class);
    Route::resource('fields', FieldController::class);
    Route::resource('tree-species', TreeSpeciesController::class);
    Route::resource('inventory-lots', InventoryLotController::class);
    Route::resource('tree-tags', TreeTagController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('products', ProductController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('tasks', TaskController::class);
    Route::resource('expenses', ExpenseController::class);

    Route::post('/tree-tags/{treeTag}/reserve', [TreeTagController::class, 'reserve'])->name('tree-tags.reserve');
    Route::post('/tree-tags/{treeTag}/sell', [TreeTagController::class, 'sell'])->name('tree-tags.sell');
    Route::post('/tree-tags/{treeTag}/cancel', [TreeTagController::class, 'cancel'])->name('tree-tags.cancel');

    Route::get('/checkout', [SaleController::class, 'checkout'])->name('sales.checkout');
    Route::post('/checkout', [SaleController::class, 'storeCheckout'])->name('sales.storeCheckout');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/inventory-by-field', [ReportController::class, 'inventoryByField'])->name('inventoryByField');
        Route::get('/inventory-by-species', [ReportController::class, 'inventoryBySpecies'])->name('inventoryBySpecies');
        Route::get('/sales-by-day', [ReportController::class, 'salesByDay'])->name('salesByDay');
        Route::get('/reserved-trees', [ReportController::class, 'reservedTrees'])->name('reservedTrees');
        Route::get('/low-inventory', [ReportController::class, 'lowInventory'])->name('lowInventory');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
