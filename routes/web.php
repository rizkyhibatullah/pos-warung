<?php

use App\Http\Controllers\{
    DashboardController,
    ProductController,
    POSController,
    TransactionController,
    ReportController,
    DebtController
};

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('products', ProductController::class);

Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

Route::get('/transactions/{id}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt'); // HTML printable
Route::get('/transactions/{id}/receipt/pdf', [TransactionController::class, 'receiptPdf'])->name('transactions.receipt.pdf'); // PDF stream/download

Route::get('/debts', [TransactionController::class, 'debts'])->name('transactions.debts');
Route::get('/transactions/{id}/pay', [TransactionController::class, 'payForm'])->name('transactions.pay');
Route::post('/transactions/{id}/pay', [TransactionController::class, 'pay'])->name('transactions.pay.store');

Route::get('/debt', [DebtController::class, 'index'])->name('debt.index');
Route::post('/debt/{transaction}/pay', [DebtController::class, 'pay'])->name('debt.pay');