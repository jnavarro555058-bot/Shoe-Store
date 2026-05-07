<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoeProductController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ShoeProduct;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'shoeProductsCount' => ShoeProduct::count(),
        'ordersCount' => Order::count(),
        'paymentsCount' => Payment::count(),
        'recentProducts' => ShoeProduct::latest()->take(5)->get(),
        'recentOrders' => Order::with('shoeProduct')->latest()->take(5)->get(),
        'recentPayments' => Payment::with('order.shoeProduct')->latest()->take(5)->get(),
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('shoe-products', ShoeProductController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store']);
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
