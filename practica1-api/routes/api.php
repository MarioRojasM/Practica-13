<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\PedidoController;

// ── Versión 1 (estable, nunca se rompe) ──────────────────
Route::prefix('v1')->name('v1.')->group(function () {
    
    // --- RUTAS PÚBLICAS ---
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Las vistas de los productos se quedan públicas para que cualquiera vea el catálogo [cite: 161-174]
    Route::apiResource('productos', ProductoController::class)->only(['index', 'show']);

    // --- RUTAS PROTEGIDAS (Requieren inicio de sesión) ---
    Route::middleware('auth:sanctum')->group(function () {
        
        // 1. Aquí está nuestra ruta /me apuntando a tu función
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        
        // 2. Protegemos las acciones de administrador (crear, actualizar, borrar)
        Route::apiResource('productos', ProductoController::class)->except(['index', 'show']);

        Route::apiResource('categorias', CategoriaController::class);
        Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);

        Route::post('/pedidos', [PedidoController::class, 'store']);
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show']);
    });
});

// ── Versión 2 (nuevas funcionalidades, puede incluir cambios) ──
Route::prefix('v2')->name('v2.')->group(function () { // [cite: 176]
    // La v2 de productos (usando el nuevo controlador) [cite: 178]
    Route::apiResource('productos', \App\Http\Controllers\Api\V2\ProductoController::class); // [cite: 179]
});