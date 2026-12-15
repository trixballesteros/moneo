<?php

use App\Http\Controllers\DebtController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\SettingsController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('settings', function () {
    if (! auth()->check()) {
        return Inertia::render('Settings');
    }

    return app(SettingsController::class)->index(request());
})->name('settings');
Route::get('export', ExportController::class)->middleware('auth')->name('export');

Route::middleware(['auth'])->group(function () {
    Route::post('settings/categories', [SettingsController::class, 'storeCategory'])->name('settings.categories.store');
    Route::put('settings/categories/{category}', [SettingsController::class, 'updateCategory'])->name('settings.categories.update');
    Route::delete('settings/categories/{category}', [SettingsController::class, 'archiveCategory'])->name('settings.categories.archive');
    Route::put('settings/currency', [SettingsController::class, 'updateCurrency'])->name('settings.currency.update');
    Route::post('settings/income-types', [SettingsController::class, 'storeIncomeType'])->name('settings.income-types.store');
    Route::put('settings/income-types/{incomeType}', [SettingsController::class, 'updateIncomeType'])->name('settings.income-types.update');
    Route::delete('settings/income-types/{incomeType}', [SettingsController::class, 'archiveIncomeType'])->name('settings.income-types.archive');
    Route::get('settings/savings', [SavingsController::class, 'settings'])->name('settings.savings');
    Route::get('settings/debt', [DebtController::class, 'settings'])->name('settings.debt');
    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
});

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
