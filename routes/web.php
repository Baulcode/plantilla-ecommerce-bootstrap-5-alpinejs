<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

// Selector de plantillas
Route::get('/', [TiendaController::class, 'plantillas'])->name('plantillas');

// Las tres tiendas comparten rutas: /moda, /tecnologia y /hogar
Route::prefix('{plantilla}')
    ->whereIn('plantilla', array_keys(config('plantillas.disponibles')))
    ->name('tienda.')
    ->group(function () {
        Route::get('/', [TiendaController::class, 'inicio'])->name('inicio');
        Route::get('/productos', [TiendaController::class, 'catalogo'])->name('catalogo');
        Route::get('/productos/{slug}', [TiendaController::class, 'producto'])->name('producto');
        Route::get('/checkout', [PedidoController::class, 'create'])->name('checkout');
        Route::post('/pedidos', [PedidoController::class, 'store'])->middleware('throttle:20,1')->name('pedidos.store');
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedido');
    });
