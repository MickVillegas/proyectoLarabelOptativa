<?php

use Illuminate\Support\Facades\Route;
 // Esto importa el controlador:
 use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

 // Esto añade las 7 rutas típicas REST en una sola línea
 Route::resource('products', ProductController::class);

  Route::get('/ir-a-productos', function () {
     return redirect()->route('products.index');
 });
