<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CltLayupController;
use App\Http\Controllers\CltLayerController;
use App\Http\Controllers\LoginController;


Route::post('login', [LoginController::class, 'login'])->name("login");


Route::middleware('auth:sanctum', 'can:access-admin')->prefix('suppliers')->group(function () {

    Route::post('import', [SupplierController::class, 'import']);
    Route::get('export/{supplier}', [SupplierController::class, 'export']); // 👈 better

    Route::apiResource('', SupplierController::class)
        ->parameters(['' => 'supplier']);

    Route::apiResource('{supplier}/layups', CltLayupController::class);
    Route::apiResource('{supplier}/layups/{layup}/layers', CltLayerController::class);
});

