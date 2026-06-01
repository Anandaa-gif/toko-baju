<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Auth Routes
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password/update', [AuthController::class, 'updatePassword'])->name('password.update');
    
    // Standard User Routes
    Route::get('/dashboard', function() {
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/settings', function() {
        return view('user.settings');
    })->name('user.settings');

    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('user.orders');

    // Cart & Checkout
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});

// Admin Routes
    Route::middleware('is_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('/categories', \App\Livewire\Admin\Category\Index::class)->name('categories.index');
        Route::get('/products', \App\Livewire\Admin\Product\Index::class)->name('products.index');
        Route::get('/orders', \App\Livewire\Admin\Order\Index::class)->name('orders.index');
        Route::get('/settings', function() {
            $whatsapp_number = \App\Models\Setting::where('key', 'whatsapp_number')->first()->value ?? '6281234567890';
            return view('admin.settings', compact('whatsapp_number'));
        })->name('settings');
        Route::post('/settings/wa', [\App\Http\Controllers\Admin\SettingController::class, 'updateWa'])->name('settings.wa');
        Route::post('/orders/{order}/status', function(\Illuminate\Http\Request $request, \App\Models\Order $order) {
            $order->update(['status' => $request->status]);
            return back()->with('message', 'Order status updated successfully.');
        })->name('orders.updateStatus');
    });
