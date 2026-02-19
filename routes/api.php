<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// RUTA DE USUARIO (YA ESTABA BIEN)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 1. RUTAS PÚBLICAS (Cualquiera puede ver los productos)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// 2. RUTAS PROTEGIDAS (Solo usuarios logueados pueden crear/editar/borrar)
Route::middleware('auth:sanctum')->group(function () {

    // Al estar aquí dentro, el ProductController podrá usar auth()->id()
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::patch('/products/{id}', [ProductController::class, 'updatePartial']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

});
