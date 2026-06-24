<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;

// Raíz del sitio: si ya inició sesión, va directo al panel
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/panel');
    }

    return view('landing');
});

// Rutas para usuarios no autenticados (Invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Rutas protegidas (Requieren inicio de sesión)
Route::middleware('auth')->group(function () {
    
    // Módulos principales tipo Resource
    Route::resource('productos', ProductoController::class);
    Route::post('/categorias/ajax', [ProductoController::class, 'storeCategoria']);
    Route::resource('clientes', ClienteController::class)->except(['show']);
    Route::resource('proveedores', ProveedorController::class)->except(['show']);

    // Módulo de Ventas (Estructurado como lista por el agente)
    Route::get('/ventas', [VentaController::class, 'index']);
    Route::get('/ventas/create', [VentaController::class, 'create']);
    Route::post('/ventas', [VentaController::class, 'store']);

    // Módulo de Compras (Modificado sin edición manual de stock)
    Route::get('/compras', [CompraController::class, 'index']);
    Route::get('/compras/create', [CompraController::class, 'create']);
    Route::post('/compras', [CompraController::class, 'store']);
    Route::get('/compras/{id}/edit', [CompraController::class, 'edit']);
    Route::put('/compras/{id}', [CompraController::class, 'update']);

    // Dashboard de la Empresa (Cambiado de /dashboard a /panel)
    Route::get('/panel', [DashboardController::class, 'index']);
    Route::post('/panel/cierre', [DashboardController::class, 'cierreCaja']);

    // Impresión de Facturas desde la lista
    Route::get('/factura/{id}', [FacturaController::class, 'generar']);
});