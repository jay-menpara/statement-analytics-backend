<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BankController;
use App\Http\Controllers\Api\StatementController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FinSight API Routes
|--------------------------------------------------------------------------
|
| All routes here are prefixed with /api automatically via the
| RouteServiceProvider / bootstrap/app.php withRouting() call.
|
*/

// ──────────────────────────────────────────────────────────────────────────
// Public Routes
// ──────────────────────────────────────────────────────────────────────────

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/login',    [AuthController::class, 'login'])->name('auth.login');
});

// ──────────────────────────────────────────────────────────────────────────
// Public: Banks (read-only, no auth required)
// ──────────────────────────────────────────────────────────────────────────

Route::prefix('banks')->group(function () {
    Route::get('/',      [BankController::class, 'index'])->name('banks.index');
    Route::get('/{bank}',[BankController::class, 'show'])->name('banks.show');
});

// ──────────────────────────────────────────────────────────────────────────
// Protected Routes (require Sanctum token)
// ──────────────────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/profile',      [AuthController::class, 'profile'])->name('auth.profile');

    // Statements — {statement} resolved via uuid (getRouteKeyName)
    Route::prefix('statements')->group(function () {
        Route::get('/',                [StatementController::class, 'index'])->name('statements.index');
        Route::post('/',               [StatementController::class, 'store'])->name('statements.store');
        Route::get('/{statement}',     [StatementController::class, 'show'])->name('statements.show');
        Route::patch('/{statement}',   [StatementController::class, 'update'])->name('statements.update');
        Route::delete('/{statement}',  [StatementController::class, 'destroy'])->name('statements.destroy');
    });

    // Transactions
    Route::prefix('transactions')->group(function () {
        Route::get('/',                [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/{transaction}',   [TransactionController::class, 'show'])->name('transactions.show');
    });
});
