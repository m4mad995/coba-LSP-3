<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ShoppingCartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('items', ItemController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/master-transaction', [TransactionController::class, 'index'])->name('master.transaction');

    Route::get('/shoping-cart', [ShoppingCartController::class, 'index'])->name('shopping.cart');

    Route::post('/checkout', [TransactionController::class, 'store'])->name('checkout');

    Route::get('/Struk/{transaction}', [TransactionController::class, 'show'])->name('StrukPage');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
