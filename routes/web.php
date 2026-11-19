<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::inertia('/about', 'About')->name('about');

Route::get('/new-arrivals', [CollectionController::class, 'newArrivals'])->name('collections.new-arrivals');
Route::get('/best-sellers', [CollectionController::class, 'bestSellers'])->name('collections.best-sellers');
Route::get('/accessories', [CollectionController::class, 'accessories'])->name('collections.accessories');
Route::get('/deals', [CollectionController::class, 'deals'])->name('collections.deals');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/confirmation/{order:order_number}', [CheckoutController::class, 'confirmation'])
    ->name('checkout.confirmation');

Route::get('/chat/history', [ChatController::class, 'history'])->name('chat.history');
Route::post('/chat', [ChatController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('chat.store');

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::get('/account/wishlist', [WishlistController::class, 'index'])->name('account.wishlist');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product:id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/account/orders', [OrderHistoryController::class, 'index'])->name('account.orders');
    Route::get('/account/orders/{order:order_number}', [OrderHistoryController::class, 'show'])->name('account.orders.show');
});

require __DIR__.'/auth.php';
