<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// 1. Route for the main page and DataTables AJAX
Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');

// 2. Route for saving a new category
Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');

// 3. THIS WAS MISSING: Route for updating the drag-and-drop order
Route::post('categories/update-order', [CategoryController::class, 'updateOrder'])->name('categories.updateOrder');