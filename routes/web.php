<?php

use App\Http\Controllers\{
    DashboardController,
    ProductController,
    POSController,
    TransactionController,
    ReportController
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