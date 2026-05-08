<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
use App\Http\Controllers\GestionUsuariosController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

Route::middleware(['auth', 'role:administrador,supervisor,almacenista'])->group(function () {
    Route::resource('usuarios', GestionUsuariosController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('proveedores', ProveedorController::class);
    Route::resource('productos', ProductoController::class);
});

use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\ReporteController;

Route::middleware(['auth', 'role:administrador,supervisor,vendedor'])->group(function () {
    Route::resource('ventas', VentaController::class);
    Route::resource('devoluciones', DevolucionController::class);
});

Route::middleware(['auth', 'role:administrador,supervisor'])->group(function () {
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
    Route::get('reportes/devoluciones', [ReporteController::class, 'devoluciones'])->name('reportes.devoluciones');
});
require __DIR__.'/auth.php';
