<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Public routes
Route::get('/', function () {
    return redirect()->route('market.index');
});

// Marketplace
Volt::route('/marketplace', 'market.index')->name('market.index');
Volt::route('/marketplace/{product}', 'market.show')->name('market.show');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isVendor()) {
            return redirect()->route('vendor.products.index');
        }
        return redirect()->route('buyer.orders.index');
    })->name('dashboard');

    Route::middleware(['role:buyer,vendor'])->group(function () {
        Volt::route('/cart', 'cart.index')->name('cart.index');
        Volt::route('/checkout', 'checkout.index')->name('checkout.index');
        Volt::route('/orders', 'buyer.orders.index')->name('buyer.orders.index');
        Volt::route('/orders/{order}', 'buyer.orders.show')->name('buyer.orders.show');
    });

    Route::middleware(['role:vendor'])->prefix('vendor')->group(function () {
        Volt::route('/products', 'vendor.products.index')->name('vendor.products.index');
        Volt::route('/products/create', 'vendor.products.create')->name('vendor.products.create');
        Volt::route('/products/{product}/edit', 'vendor.products.edit')->name('vendor.products.edit');
        Volt::route('/orders', 'vendor.orders')->name('vendor.orders');
    });

});

require __DIR__.'/auth.php';
