<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/create', [ProdukController::class, 'create']);
Route::post('/produk/create/{produk?}', [ProdukController::class, 'store']);
Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

Route::get('/login', [LoginController::class, 'index']);

Route::get('/redirect/google', [LoginController::class, 'redirectToGoogle']);
Route::get('/callback/google', [LoginController::class, 'googleCallback']);
