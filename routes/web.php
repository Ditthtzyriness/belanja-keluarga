<?php

use App\Http\Controllers\GroceryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GroceryController::class, 'index'])->name('groceries.index');
Route::post('/categories', [GroceryController::class, 'storeCategory'])->name('categories.store');
Route::post('/items', [GroceryController::class, 'storeItem'])->name('items.store');
Route::patch('/items/{item}/toggle', [GroceryController::class, 'togglePurchased'])->name('items.toggle');
Route::delete('/items/{item}', [GroceryController::class, 'destroyItem'])->name('items.destroy');
