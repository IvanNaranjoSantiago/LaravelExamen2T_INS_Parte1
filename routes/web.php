<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductosINSController;

Route::get('/', function () {
    return redirect()->route('productos.index');
});

Route::resource('productos', ProductosINSController::class);