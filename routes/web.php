<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/checkout/{product}', [StoreController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{product}', [StoreController::class, 'processCheckout'])->name('checkout.process');

// Esta es la ruta clave para la galería conectada al nuevo botón:
Route::get('/galeria-asesinos', [StoreController::class, 'galeria'])->name('killers.index');