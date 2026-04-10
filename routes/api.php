<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\LayerController;

Route::apiResource('suppliers', SupplierController::class);
Route::get('suppliers/{id}/export', [SupplierController::class, 'export']);
Route::post('suppliers/{id}/import', [SupplierController::class, 'import']);

Route::prefix('suppliers/{supplier}')->group(function () {
    Route::get('layups', [LayupController::class, 'index']);
    Route::post('layups', [LayupController::class, 'store']);
});

Route::get('layups/{id}', [LayupController::class, 'show']);
Route::put('layups/{id}', [LayupController::class, 'update']);
Route::delete('layups/{id}', [LayupController::class, 'destroy']);

Route::prefix('layups/{layup}')->group(function () {
    Route::get('layers', [LayerController::class, 'index']);
    Route::post('layers', [LayerController::class, 'store']);
});

Route::get('layers/{id}', [LayerController::class, 'show']);
Route::put('layers/{id}', [LayerController::class, 'update']);
Route::delete('layers/{id}', [LayerController::class, 'destroy']);
