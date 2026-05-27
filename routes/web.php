<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingsController; // <-- Agrega esta línea
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderPdfController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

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
    

    // Rutas para la funcionalidad de pedidos (usuarios normales)
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
    
});
// Rutas para la funcionalidad de pedidos (usuarios normales)
Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');

// Rutas para el administrador
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Rutas para el CRUD de productos, accesibles solo para administradores
    Route::resource('products', ProductController::class);

    // Rutas para la gestión de pedidos del administrador
    Route::get('/pedidos', [AdminController::class, 'index'])->name('admin.pedidos.index');
    Route::get('/pedidos/{order}', [AdminController::class, 'show'])->name('admin.pedidos.show');
    Route::post('/pedidos/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.pedidos.update_status');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // ... otras rutas del administrador
    Route::get('/settings', [SettingsController::class, 'show'])->name('admin.settings.show');
    Route::post('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
});

// En routes/web.php
Route::middleware('auth')->group(function () {
    // ... otras rutas del grupo
    Route::get('/pedidos/historial', [OrderController::class, 'history'])->name('orders.history');
});
// En routes/web.php


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // ...
    // Ruta para descargar el PDF de un pedido
    Route::get('/pedidos/{order}/pdf', [OrderPdfController::class, 'download'])->name('admin.pedidos.download-pdf');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    

require __DIR__.'/auth.php';


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Este grupo aplica el middleware 'monday.only' a las rutas
Route::middleware(['auth', 'monday.only'])->group(function () {
    
});
