<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\CustomLoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanPaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierDebtController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\UserController;
// Language Switcher Route
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'sw'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.view');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Password
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // 1. Accounts Payable (Supplier Debts & Invoices)
    Route::resource('suppliers', SupplierController::class);
    Route::resource('supplier-debts', SupplierDebtController::class);
    Route::resource('supplier-payments', SupplierPaymentController::class)->only(['index', 'create', 'store', 'destroy']);

    // 2. Accounts Receivable (Custom Loans & Lending Tracker)
    Route::resource('borrowers', BorrowerController::class);
    Route::resource('custom-loans', CustomLoanController::class);
    Route::post('custom-loans/{customLoan}/remind', [CustomLoanController::class, 'sendManualReminder'])->name('custom-loans.remind');
    Route::get('loan-payments/create', [LoanPaymentController::class, 'create'])->name('loan-payments.create');
    Route::post('loan-payments', [LoanPaymentController::class, 'store'])->name('loan-payments.store');
    Route::delete('loan-payments/{loanPayment}', [LoanPaymentController::class, 'destroy'])->name('loan-payments.destroy');
    Route::get('loan-payments/{loanPayment}/receipt', [LoanPaymentController::class, 'downloadReceipt'])->name('loan-payments.receipt');

    // 3. Reports & PDF Exports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/suppliers/pdf', [ReportController::class, 'generateSupplierReport'])->name('reports.supplier.pdf');
    Route::post('reports/lending/pdf', [ReportController::class, 'generateLendingReport'])->name('reports.lending.pdf');
    Route::post('reports/suppliers/preview', [ReportController::class, 'previewSupplierReport'])->name('reports.supplier.preview');
    Route::post('reports/lending/preview', [ReportController::class, 'previewLendingReport'])->name('reports.lending.preview');

    // 4. Company Settings & Users (Director Access)
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/test-sms', [SettingController::class, 'testSms'])->name('settings.test-sms');
});
