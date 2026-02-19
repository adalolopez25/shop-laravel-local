<?php

use App\Http\Controllers\Web\ProductViewController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\Product;
use App\Models\User;

// 1. RUTA PÚBLICA
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/run-migrations', function () {
    abort_if(!auth()->check() || auth()->user()->role !== 'admin', 403);
    Artisan::call('migrate');
    return "Migraciones ejecutadas con éxito";
})->middleware(['auth:sanctum', config('jetstream.auth_session')]);

Route::get('/products', [ProductViewController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductViewController::class, 'show'])->name('products.show');


// 2. CAPA DE USUARIOS LOGUEADOS (Con datos para Actividad)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        $recentProducts = Product::select('id', 'name', 'price', 'image', 'user_id')
            ->whereNull('user_id')
            ->latest()
            ->paginate(5);

        $recentUsers = User::select('id', 'name', 'email', 'profile_photo_path')
            ->latest()
            ->paginate(5);

        return view('dashboard', compact('recentProducts', 'recentUsers'));
    })->name('dashboard');

});

// 3. CAPA DE ADMINISTRADORES (Sin requerir email verificado para desarrollo local)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'admin',
])->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/products/create', [ProductViewController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductViewController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductViewController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductViewController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductViewController::class, 'destroy'])->name('products.destroy');
});
