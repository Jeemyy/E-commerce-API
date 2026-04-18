<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ShippingMethodController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('register',        [AuthController::class, 'register']);
    Route::post('login',           [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password',  [AuthController::class, 'resetPassword']);
    Route::get('email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])->name('verification.verify');
});

Route::get('categories',         [CategoryController::class, 'index']);
Route::get('categories/{category}', [CategoryController::class, 'show']);

Route::get('products',           [ProductController::class, 'index']);
Route::get('products/{id}',      [ProductController::class, 'show']);

Route::get('shipping-methods',   [ShippingMethodController::class, 'index']);

Route::post('payments/webhook',  [PaymentController::class, 'webhook']);

// Guest cart (session-based)
Route::get('cart',               [CartController::class, 'show']);
Route::post('cart',              [CartController::class, 'add']);
Route::put('cart/{item}',        [CartController::class, 'update']);
Route::delete('cart/{item}',     [CartController::class, 'remove']);
Route::delete('cart',            [CartController::class, 'clear']);

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout',  [AuthController::class, 'logout']);
    Route::get('auth/me',       [AuthController::class, 'me']);

    Route::get('profile',       [ProfileController::class, 'show']);
    Route::put('profile',       [ProfileController::class, 'update']);

    Route::apiResource('addresses', AddressController::class)->except(['show']);

    Route::get('wishlist',                   [WishlistController::class, 'index']);
    Route::post('wishlist',                  [WishlistController::class, 'store']);
    Route::delete('wishlist/{product}',      [WishlistController::class, 'destroy']);

    Route::get('orders',                     [OrderController::class, 'index']);
    Route::post('orders',                    [OrderController::class, 'store']);
    Route::get('orders/{order}',             [OrderController::class, 'show']);
    Route::post('orders/{order}/cancel',     [OrderController::class, 'cancel']);
    Route::get('orders/{order}/invoice',     [OrderController::class, 'invoice']);

    Route::post('payments/checkout',         [PaymentController::class, 'checkout']);
    Route::post('coupons/apply',             [CouponController::class, 'apply']);

    /*
    |---------------------------------------------------------------------
    | Vendor (or Admin) – product management
    |---------------------------------------------------------------------
    */
    Route::middleware('role:vendor,admin')->group(function () {
        Route::post('products',              [ProductController::class, 'store']);
        Route::put('products/{product}',     [ProductController::class, 'update']);
        Route::delete('products/{product}',  [ProductController::class, 'destroy']);
    });

    /*
    |---------------------------------------------------------------------
    | Admin only
    |---------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('dashboard',                 [AdminDashboardController::class, 'index']);

        Route::apiResource('users',             AdminUserController::class)->except(['store']);

        Route::get('orders',                    [AdminOrderController::class, 'index']);
        Route::get('orders/{order}',            [AdminOrderController::class, 'show']);
        Route::patch('orders/{order}/status',   [AdminOrderController::class, 'updateStatus']);

        Route::apiResource('categories',        CategoryController::class)->except(['index','show']);
        Route::apiResource('coupons',           CouponController::class);
        Route::apiResource('shipping-methods',  ShippingMethodController::class)->except(['index']);
    });
});
