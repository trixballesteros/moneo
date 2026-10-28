<?php

use App\Http\Controllers\AddController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('add', AddController::class)->name('add');
    Route::get('add/expense', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('today', TodayController::class)->name('today');
    Route::inertia('reports', 'Reports')->name('reports');
    Route::inertia('goals', 'Goals')->name('goals');
});

require __DIR__.'/settings.php';
