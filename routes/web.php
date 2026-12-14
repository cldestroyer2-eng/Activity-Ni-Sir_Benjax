<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans')->name('home');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

Route::get('/debtors', [DebtorController::class, 'index'])->name('debtors.index');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);

Route::get('/loans/{loan}', [LoanController::class, 'show']);

Route::get('/reports/overdue', [ReportController::class, 'overdue']);

Route::get('/reports/daily-collection', [ReportController::class, 'dailyCollection'])
    ->name('reports.daily-collection');

// Route::resource('loans', LoanController::class)->only(['index', 'show']);
