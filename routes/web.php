<?php

use App\Http\Controllers\AddController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

Route::get('/', AddController::class)->name('home');
Route::get('add', AddController::class)->name('add');
Route::get('add/expense', [ExpenseController::class, 'create'])->name('expenses.create');
Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::get('reports', ReportController::class)->name('reports');
Route::get('goals', [GoalController::class, 'index'])->name('goals');
Route::middleware('auth')->group(function (): void {
    Route::get('calendar', CalendarController::class)->name('calendar');
    Route::get('expenses/{transaction}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('expenses/{transaction}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('expenses/{transaction}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('add/income', [IncomeController::class, 'create'])->name('income.create');
    Route::post('income', [IncomeController::class, 'store'])->name('income.store');
    Route::get('income/{transaction}/edit', [IncomeController::class, 'edit'])->name('income.edit');
    Route::put('income/{transaction}', [IncomeController::class, 'update'])->name('income.update');
    Route::delete('income/{transaction}', [IncomeController::class, 'destroy'])->name('income.destroy');
    Route::get('savings', [SavingsController::class, 'index'])->name('savings.index');
    Route::post('savings/accounts', [SavingsController::class, 'storeAccount'])->name('savings.accounts.store');
    Route::put('savings/accounts/{account}', [SavingsController::class, 'updateAccount'])->name('savings.accounts.update');
    Route::delete('savings/accounts/{account}', [SavingsController::class, 'archiveAccount'])->name('savings.accounts.archive');
    Route::post('savings/entries', [SavingsController::class, 'storeEntry'])->name('savings.entries.store');
    Route::get('savings/entries/{entry}/edit', [SavingsController::class, 'editEntry'])->name('savings.entries.edit');
    Route::put('savings/entries/{entry}', [SavingsController::class, 'updateEntry'])->name('savings.entries.update');
    Route::delete('savings/entries/{entry}', [SavingsController::class, 'destroyEntry'])->name('savings.entries.destroy');
    Route::get('debt', [DebtController::class, 'index'])->name('debt.index');
    Route::post('debt/accounts', [DebtController::class, 'storeAccount'])->name('debt.accounts.store');
    Route::put('debt/accounts/{account}', [DebtController::class, 'updateAccount'])->name('debt.accounts.update');
    Route::delete('debt/accounts/{account}', [DebtController::class, 'archiveAccount'])->name('debt.accounts.archive');
    Route::post('debt/payments', [DebtController::class, 'storePayment'])->name('debt.payments.store');
    Route::get('debt/payments/{payment}/edit', [DebtController::class, 'editPayment'])->name('debt.payments.edit');
    Route::put('debt/payments/{payment}', [DebtController::class, 'updatePayment'])->name('debt.payments.update');
    Route::delete('debt/payments/{payment}', [DebtController::class, 'destroyPayment'])->name('debt.payments.destroy');
    Route::post('goals', [GoalController::class, 'store'])->name('goals.store');
    Route::put('goals/{goal}', [GoalController::class, 'update'])->name('goals.update');
    Route::delete('goals/{goal}', [GoalController::class, 'archive'])->name('goals.archive');
    Route::post('goals/{goal}/restore', [GoalController::class, 'restore'])->name('goals.restore');
    Route::post('goals/contributions', [GoalController::class, 'storeContribution'])->name('goals.contributions.store');
    Route::put('goals/contributions/{contribution}', [GoalController::class, 'updateContribution'])->name('goals.contributions.update');
    Route::delete('goals/contributions/{contribution}', [GoalController::class, 'destroyContribution'])->name('goals.contributions.destroy');
    Route::post('goals/{goal}/complete', [GoalController::class, 'complete'])->name('goals.complete');
    Route::get('goals/{goal}/image', [GoalController::class, 'image'])->name('goals.image');
});
Route::get('today', TodayController::class)->name('today');

require __DIR__.'/settings.php';
