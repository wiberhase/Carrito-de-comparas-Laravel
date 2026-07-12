<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\VendorDashboardController;
use App\Http\Controllers\VendorProductController;
use App\Http\Controllers\OperatorOrderController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/producto/{product}', [DashboardController::class, 'show'])->name('products.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Carrito
    Route::get('/cart', [CartController::class, 'index'])->name('users.cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('users.cart.add');
    Route::patch('/cart/{item}', [CartController::class, 'update'])->name('users.cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('users.cart.remove');

    // Comprar ahora
    Route::post('/comprar-ahora/{product}', [CartController::class, 'buyNow'])->name('products.buy-now');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('cash.checkout');
    Route::post('/checkout', [CheckoutController::class, 'pay'])->name('cash.pay');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('cash.success');
});

// Rutas de VENDEDOR
Route::middleware(['auth', 'role:vendedor,administrador'])->prefix('vendedor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/productos', VendorProductController::class)->except(['index', 'show']);
});

// Rutas de OPERADOR
Route::middleware(['auth', 'role:operador,administrador'])->prefix('operador')->name('operator.')->group(function () {
    Route::get('/pedidos', [OperatorOrderController::class, 'index'])->name('orders');
});

// Rutas de ADMINISTRADOR
Route::middleware(['auth', 'role:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/usuarios', AdminUserController::class)->only(['index', 'edit', 'update']);
});

Route::middleware(['auth', 'role:vendedor,administrador'])->prefix('vendedor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/productos', VendorProductController::class)->except(['index', 'show']);
    Route::delete('/imagenes/{image}', [VendorProductController::class, 'destroyImage'])->name('productos.images.destroy');
});