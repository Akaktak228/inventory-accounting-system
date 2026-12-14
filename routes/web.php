<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\InventorySheetController;
use App\Http\Controllers\InventoryLineController;
use App\Http\Controllers\DiscrepancyController;
use App\Http\Controllers\UserController;


Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    Route::middleware('role:admin')->group(function () {

        Route::resource('departments', DepartmentController::class);
        Route::resource('rooms', RoomController::class);

        Route::resource(
            'inventory-items',
            InventoryItemController::class
        );

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::patch('/users/{user}/toggle-block', [
            UserController::class,
            'toggleBlock',
        ])->name('users.toggle-block');
    });


    Route::middleware('role:admin,chairman')->group(function () {

        Route::get('/inventory-sheets/create', [
            InventorySheetController::class,
            'create',
        ])->name('inventory-sheets.create');

        Route::post('/inventory-sheets', [
            InventorySheetController::class,
            'store',
        ])->name('inventory-sheets.store');

        Route::post('/inventory-sheets/{inventorySheet}/close', [
            InventorySheetController::class,
            'close',
        ])->name('inventory-sheets.close');

        Route::get('/discrepancies', [
            DiscrepancyController::class,
            'index',
        ])->name('discrepancies.index');

        Route::patch('/discrepancies/{discrepancy}/resolve', [
            DiscrepancyController::class,
            'resolve',
        ])->name('discrepancies.resolve');
    });

    Route::get('/inventory-sheets', [
        InventorySheetController::class,
        'index',
    ])->name('inventory-sheets.index');

    Route::get('/inventory-sheets/{inventorySheet}', [
        InventorySheetController::class,
        'show',
    ])->name('inventory-sheets.show');

    Route::post('/inventory-lines/{inventoryLine}/inspect', [
        InventoryLineController::class,
        'inspect',
    ])->name('inventory-lines.inspect');

    Route::post('/inventory-sheets/{inventorySheet}/surplus', [
        InventoryLineController::class,
        'addSurplus',
    ])->name('inventory-sheets.surplus');
});
