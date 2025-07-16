<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controladores públicos
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DeudaMasivaController;
use App\Http\Controllers\EstadisticaController;
use App\Http\Controllers\AlcanceController;
use App\Http\Controllers\LibroReclamacionesController;
use App\Http\Controllers\PublicProductoController;
use App\Http\Controllers\ProduccionController;

// Controladores admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\PagoController as AdminPagoController;
use App\Http\Controllers\Admin\EmpleadoController as AdminEmpleadoController;
use App\Http\Controllers\Admin\DeudaController;

// Vehículos
use App\Http\Controllers\VehiculoController;

// Pedidos
use App\Http\Controllers\PedidoController;

// Login
use App\Http\Controllers\Auth\LoginController;

// Página de bienvenida
Route::get('/', function () {
    return view('inicio'); // ← Esto cargará resources/views/inicio.blade.php
});

// ✅ Redirige /dashboard al panel admin
Route::get('/dashboard', function () {
    return redirect()->route('admin.inicio');
})->middleware(['auth'])->name('dashboard');

// 📌 Clientes (sin prefijo)
Route::resource('clientes', ClienteController::class);

// 📌 Pedidos por Cliente (sin prefijo)
Route::get('clientes/{cliente}/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('clientes/{cliente}/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('clientes/{cliente}/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');

// Alcance
Route::get('/alcance', [AlcanceController::class, 'index'])->name('alcance.index');
Route::get('/alcance/create', [AlcanceController::class, 'create'])->name('alcance.create');
Route::post('/alcance', [AlcanceController::class, 'store'])->name('alcance.store');

// Deuda Masiva
Route::get('/deuda-masiva', [DeudaMasivaController::class, 'index'])->name('deuda-masiva.index');

// Libro de Reclamaciones
Route::get('/libro-reclamaciones', [LibroReclamacionesController::class, 'index'])->name('libro-reclamaciones.index');
Route::get('/libro-reclamaciones/crear', [LibroReclamacionesController::class, 'create'])->name('libro-reclamaciones.create');
Route::post('/libro-reclamaciones', [LibroReclamacionesController::class, 'store'])->name('libro-reclamaciones.store');

// Páginas públicas
Route::view('/nosotros', 'public.nosotros')->name('nosotros');
Route::view('/sostenibilidad', 'public.sostenibilidad')->name('sostenibilidad');
Route::view('/experiencia', 'public.experiencia')->name('experiencia');
Route::view('/concretips', 'public.concretips')->name('concretips');
Route::view('/contacto', 'public.contacto')->name('contacto');

// Productos Públicos
Route::get('/productos', [PublicProductoController::class, 'index'])->name('productos.publico');

// 🔐 Panel ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Admin'])
    ->group(function () {
        Route::get('inicio', [DashboardController::class, 'index'])->name('inicio');

        Route::get('estadisticas', [EstadisticaController::class, 'index'])->name('estadisticas.index');
        Route::resource('productos', AdminProductoController::class);
        Route::resource('pagos', AdminPagoController::class);
        Route::resource('empleados', AdminEmpleadoController::class);
        Route::resource('deudas', DeudaController::class);
        Route::get('deudas/resumen', [DeudaController::class, 'resumen'])->name('deudas.resumen');
        Route::resource('vehiculos', VehiculoController::class);
        Route::resource('produccion', ProduccionController::class); // ✅ PRODUCCIÓN
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

// 🔑 Autenticación con LoginController
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
