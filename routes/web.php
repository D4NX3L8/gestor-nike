<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Models\Producto;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/productos');

Route::middleware(['auth'])->group(function () {
    Route::redirect('/dashboard', '/productos')->name('dashboard');

    Route::get('productos', [ProductoController::class, 'index'])
        ->middleware('can:viewAny,'.Producto::class)
        ->name('productos.index');

    Route::get('productos/create', [ProductoController::class, 'create'])
        ->middleware('can:create,'.Producto::class)
        ->name('productos.create');

    Route::post('productos', [ProductoController::class, 'store'])
        ->middleware('can:create,'.Producto::class)
        ->name('productos.store');

    Route::get('productos/{producto}/edit', [ProductoController::class, 'edit'])
        ->middleware('can:update,producto')
        ->name('productos.edit');

    Route::put('productos/{producto}', [ProductoController::class, 'update'])
        ->middleware('can:update,producto')
        ->name('productos.update');

    Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])
        ->middleware('can:delete,producto')
        ->name('productos.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });

require __DIR__.'/auth.php';
