<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DevolucionController;

// ---------------------------------------------------------
// RUTAS PÚBLICAS
// ---------------------------------------------------------
Route::get('/', function () {
    return redirect()->route('login');
});

// ---------------------------------------------------------
// RUTAS PROTEGIDAS
// ---------------------------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Clientes
    Route::resource('clientes', ClienteController::class);

    // Artículos
    Route::resource('articulos', ArticuloController::class);

    // Categorías
    Route::resource('categorias', CategoriaController::class);

    // Proveedores
    Route::resource('proveedores', ProveedorController::class);

    // ---------------------------------------------------------
    // FACTURAS
    // ---------------------------------------------------------
    // ANULAR FACTURA
    Route::put('/facturas/{factura}/anular', [FacturaController::class, 'anular'])
        ->name('facturas.anular');
        
    Route::resource('facturas', FacturaController::class);

    // PDF Factura general
    Route::get('/facturas/{factura}/pdf', [FacturaController::class, 'pdf'])
        ->name('facturas.pdf');

    // BOLETA A4
    Route::get('/facturas/{factura}/boleta-a4', [FacturaController::class, 'boletaA4'])
        ->name('facturas.boleta.a4');

    // BOLETA TICKET 80mm
    Route::get('/facturas/{factura}/boleta-ticket', [FacturaController::class, 'boletaTicket'])
        ->name('facturas.boleta.ticket');

    

        // Buscar artículo (AJAX)
    Route::post('/buscar-articulo', [FacturaController::class, 'buscarArticulo'])
        ->name('buscar.articulo');


    // ---------------------------------------------------------
    // INVENTARIO
    // ---------------------------------------------------------
    Route::resource('inventario', InventarioController::class)
        ->only(['index', 'show']);

    // Ajuste de inventario
    Route::get('/inventario/{articulo}/ajustar', [InventarioController::class, 'ajustar'])
        ->name('inventario.ajustar');

    Route::post('/inventario/{articulo}/ajustar', [InventarioController::class, 'guardarAjuste'])
        ->name('inventario.guardarAjuste');

    // Movimientos / Kardex
    Route::get('/inventario/{articulo}/movimientos',
        [InventarioController::class, 'movimientos'])
        ->name('inventario.movimientos');

    // Movimientos generales
    Route::resource('movimientos', MovimientoInventarioController::class)
        ->only(['index']);

    // ---------------------------------------------------------
    // REPORTES
    // ---------------------------------------------------------
    Route::get('/reportes/ventas', [ReporteController::class, 'ventas'])
        ->name('reportes.ventas');

    Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])
        ->name('reportes.inventario');

    Route::get('/reportes/clientes', [ReporteController::class, 'clientes'])
        ->name('reportes.clientes');

    Route::get('/reportes/productos', [ReporteController::class, 'productos'])
        ->name('reportes.productos');

    Route::get('/reportes/ranking', [ReporteController::class, 'ranking'])
        ->name('reportes.ranking');

    // ---------------------------------------------------------
    // USUARIOS
    // ---------------------------------------------------------
    Route::resource('usuarios', UserController::class);

    // ---------------------------------------------------------
    // DEVOLUCIONES
    // ---------------------------------------------------------
    Route::resource('devoluciones', DevolucionController::class);

    // PDF de devolución
    Route::get('/devoluciones/{devolucion}/pdf', [DevolucionController::class, 'pdf'])
        ->name('devoluciones.pdf');

});

// Autenticación
require __DIR__.'/auth.php';
