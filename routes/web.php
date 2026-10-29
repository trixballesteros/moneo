<?php

use App\Http\Controllers\AddController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

Route::get('/', AddController::class)->name('home');
Route::get('add', AddController::class)->name('add');
Route::get('add/expense', [ExpenseController::class, 'create'])->name('expenses.create');
Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::middleware('auth')->group(function (): void {
    Route::get('add/income', [IncomeController::class, 'create'])->name('income.create');
    Route::post('income', [IncomeController::class, 'store'])->name('income.store');
    Route::get('savings', [SavingsController::class, 'index'])->name('savings.index');
    Route::post('savings/accounts', [SavingsController::class, 'storeAccount'])->name('savings.accounts.store');
    Route::post('savings/entries', [SavingsController::class, 'storeEntry'])->name('savings.entries.store');
    Route::get('debt', [DebtController::class, 'index'])->name('debt.index');
    Route::post('debt/accounts', [DebtController::class, 'storeAccount'])->name('debt.accounts.store');
    Route::post('debt/payments', [DebtController::class, 'storePayment'])->name('debt.payments.store');
});
Route::get('today', TodayController::class)->name('today');
Route::inertia('reports', 'Reports')->name('reports');
Route::inertia('goals', 'Goals')->name('goals');

require __DIR__.'/settings.php';
