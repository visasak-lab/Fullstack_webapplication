<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\ContactController;

// ── Public ────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::get('/categories',               [CategoryController::class, 'index']);
Route::get('/products',                 [ProductController::class,  'index']);
Route::get('/products/{id}',            [ProductController::class,  'show']);
Route::get('/products/{id}/reviews',    [ReviewController::class,   'index']);
Route::post('/contact',                 [ContactController::class,  'store']);

// ── Protected ─────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile',                  [ProfileController::class, 'show']);
    Route::put('/profile',                  [ProfileController::class, 'update']);
    Route::post('/profile',                 [ProfileController::class, 'update']); // FormData method spoofing
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);

    Route::get('/cart',               [CartController::class, 'index']);
    Route::post('/cart',              [CartController::class, 'store']);
    Route::put('/cart/{id}',          [CartController::class, 'update']);
    Route::delete('/cart/{id}',       [CartController::class, 'destroy']);

    Route::get('/wishlist',                [WishlistController::class, 'index']);
    Route::post('/wishlist/{productId}',   [WishlistController::class, 'store']);
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'destroy']);

    Route::post('/checkout',       [OrderController::class, 'checkout']);
    Route::get('/orders',          [OrderController::class, 'index']);
    Route::get('/orders/{id}',     [OrderController::class, 'show']);

    Route::post('/products/{id}/reviews', [ReviewController::class, 'store']);
});
