<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController; // <-- Importa tu nuevo controlador

Route::prefix('v1')->group(function () {
    // Ruta pública de inicio de sesión para obtener el Token
    Route::post('login', [AuthController::class, 'login']);

    // Rutas públicas (lectura del menú)
    Route::get('products/available', [ProductController::class, 'getAvailableProducts']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{product}', [ProductController::class, 'show']);

    // Rutas protegidas con Sanctum y permisos de Spatie (Administradores)
    Route::middleware(['auth:sanctum', 'permission:products.create'])->post('products', [ProductController::class, 'store']);
    Route::middleware(['auth:sanctum', 'permission:products.edit'])->put('products/{product}', [ProductController::class, 'update']);
    Route::middleware(['auth:sanctum', 'permission:products.destroy'])->delete('products/{product}', [ProductController::class, 'destroy']);
});
