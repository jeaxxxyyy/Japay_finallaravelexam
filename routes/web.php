<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Landing / Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Categories CRUD
Route::resource('categories', CategoryController::class);

// Expenses CRUD
Route::resource('expenses', ExpenseController::class);

// Budgets CRUD
Route::resource('budgets', BudgetController::class);
