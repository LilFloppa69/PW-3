<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/produk/semuanya', [ProductController::class, 'semuanya']);

Route::get('/produk/tambah', [ProductController::class, 'tambah']);

Route::post('/produk/simpan', [ProductController::class, 'simpan']);

Route::get('/produk/{product}/ubah', [ProductController::class, 'ubah']);

Route::put('/produk/{product}/ubah', [ProductController::class, 'update']);