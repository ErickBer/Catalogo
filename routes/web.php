<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Rutas Web
|--------------------------------------------------------------------------
*/

// --------- Vista pública ---------
Route::get('/', [ProductoController::class, 'index'])->name('productos.index');


// --------- Login administrador ---------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // importante el nombre 'login'
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --------- CRUD administrador protegido por middleware ---------
Route::middleware('auth.session')->group(function () {

    // Panel de administración
    Route::get('/admin/productos', [ProductoController::class, 'indexAdmin'])->name('productos.indexAdmin');
    Route::resource('admin/productos', ProductoController::class)->except(['index', 'show']);
    // CRUD de productos
    Route::get('/admin/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/admin/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/admin/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/admin/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/admin/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

});