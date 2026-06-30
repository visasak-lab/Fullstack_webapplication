<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\ContactController;

Route::get('/', fn() => redirect('/admin/login'));

// ── Admin Auth (no middleware) ────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/',      fn() => redirect()->route('admin.login'));
    Route::get('login',  [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login']);
    Route::post('logout',[Admin\AuthController::class, 'logout'])->name('logout');

    // ── Protected admin routes ────────────────────────────────
    Route::middleware('admin')->group(function () {
        Route::get('dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Categories
        Route::resource('categories', Admin\CategoryController::class)->except(['show']);

        // Products
        Route::resource('products', Admin\ProductController::class)->except(['show']);

        // Orders
        Route::get('orders',                         [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}',                 [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order}/status',          [Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // Users
        Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');

        // Messages
        Route::get('messages', [Admin\ContactController::class, 'index'])->name('messages.index');
        Route::get('messages/{id}', [Admin\ContactController::class, 'show'])->name('messages.show');
    });
});
