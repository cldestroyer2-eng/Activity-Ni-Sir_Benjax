<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans')->name('home');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

Route::get('/debtors', [DebtorController::class, 'index'])->name('debtors.index');

Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');

Route::resource('loans', LoanController::class)->only(['show']);

Route::get('/reports/overdue', [ReportController::class, 'overdue']);
