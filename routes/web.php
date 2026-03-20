<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\InformeController;

// Página de inicio
Route::get('/', function () {
    return redirect()->route('pos.index');
});

// =====================
// RUTA /pos - Punto de Venta
// =====================
Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::post('/vender', [PosController::class, 'vender'])->name('vender');
    Route::get('/buscar-cliente', [PosController::class, 'buscarCliente'])->name('buscarCliente');
});

// =====================
// RUTA /admin - Administración
// =====================
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.productos.index');
    });

    // Gestión de Productos (CRUD)
    Route::resource('productos', ProductoController::class);

    // Gestión de Clientes (CRUD)
    Route::resource('clientes', ClienteController::class);

    // Informes de Ventas
    Route::get('/informes', [InformeController::class, 'index'])->name('informes.index');
});
