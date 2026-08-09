<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Protected Routes (Hanya Pengguna Terautentikasi)[cite: 2]
Route::middleware(['auth'])->group(function () {
    // Redirect /dashboard ke daftar pengeluaran
    Route::get('/dashboard', fn() => redirect()->route('expenses.index'))->name('dashboard');

    // CRUD Expense[cite: 2]
    Route::resource('expenses', ExpenseController::class);

    // CRUD Category (Khusus Admin)[cite: 2]
    Route::resource('categories', CategoryController::class)->except(['create', 'show']);

    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
