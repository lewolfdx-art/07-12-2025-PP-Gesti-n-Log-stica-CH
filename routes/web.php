<?php

use Illuminate\Support\Facades\Route;

// Controladores públicos
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DeudaMasivaController;
use App\Http\Controllers\EstadisticaController;
use App\Http\Controllers\AlcanceController;
use App\Http\Controllers\LibroReclamacionesController;
use App\Http\Controllers\PublicProductoController;
use App\Http\Controllers\ContactoController;

// Controladores admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\PagoController as AdminPagoController;
use App\Http\Controllers\Admin\EmpleadoController as AdminEmpleadoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\Auth\LoginController;

// Página principal
Route::get('/', fn() => view('inicio'))->name('inicio');

// Redirecciona /dashboard al panel admin
Route::get('/dashboard', fn() => redirect()->route('admin.inicio'))
    ->middleware('auth')
    ->name('dashboard');

// ==================== RUTAS PÚBLICAS ====================
Route::resource('clientes', ClienteController::class);

Route::get('clientes/{cliente}/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('clientes/{cliente}/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('clientes/{cliente}/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');

// Alcance
Route::get('/alcance', [AlcanceController::class, 'index'])->name('alcance.index');
Route::get('/alcance/create', [AlcanceController::class, 'create'])->name('alcance.create');
Route::post('/alcance', [AlcanceController::class, 'store'])->name('alcance.store');

// Deuda masiva
Route::get('/deuda-masiva', [DeudaMasivaController::class, 'index'])->name('deuda-masiva.index');

// Libro de Reclamaciones (público - solo formulario)
Route::get('/libro-reclamaciones', [LibroReclamacionesController::class, 'create'])
    ->name('libro-reclamaciones.create');

Route::post('/libro-reclamaciones', [LibroReclamacionesController::class, 'store'])
    ->name('libro-reclamaciones.store'); // ← CORREGIDO

Route::get('/libro-reclamaciones/pdf/{id}', [LibroReclamacionesController::class, 'generarPdf'])
    ->name('libro-reclamaciones.generar-pdf');

// Contacto
Route::get('/contacto', fn() => view('public.contacto'))->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

// Páginas estáticas
Route::view('/nosotros', 'public.nosotros')->name('nosotros');
Route::view('/sostenibilidad', 'public.sostenibilidad')->name('sostenibilidad');
Route::view('/experiencia', 'public.experiencia')->name('experiencia');
Route::view('/concretips', 'public.concretips')->name('concretips');

// Productos públicos
Route::get('/productos', [PublicProductoController::class, 'index'])->name('productos.publico');

// ==================== PANEL ADMIN ====================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'checkrole:admin'])
    ->group(function () {

        Route::get('/inicio', [DashboardController::class, 'index'])->name('inicio');
        Route::get('/estadisticas', [EstadisticaController::class, 'index'])->name('estadisticas.index');

        Route::resource('productos', AdminProductoController::class);
        Route::resource('pagos', AdminPagoController::class);
        Route::resource('empleados', AdminEmpleadoController::class);
        Route::resource('vehiculos', VehiculoController::class);

        // Lista de reclamos solo para administradores
        Route::get('/reclamos', [LibroReclamacionesController::class, 'index'])->name('reclamos.index');

        // Boleta
        Route::get('/pagos/{pago}/boleta', [AdminPagoController::class, 'boleta'])->name('pagos.boleta');
    });

// ==================== LOGIN / LOGOUT ====================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
