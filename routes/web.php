<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', fn() => redirect()->route('menus.index'));

Route::resource('menus', MenuController::class);
Route::resource('pesanan', OrderController::class)->only(['index','create','store','show']);
Route::get('/pesanan/{order}/receipt', [OrderController::class, 'receipt'])->name('pesanan.receipt');