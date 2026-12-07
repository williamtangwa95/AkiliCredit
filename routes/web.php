<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\CustomLoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\LoanPaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SuperAdmin\BusinessController as SuperAdminBusinessController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierDebtController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\UserController;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.view');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Super Admin Routes
    Route::prefix('super-admin')->name('super-admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('businesses', SuperAdminBusinessController::class)->except(['destroy']);
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Password
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // 1. Accounts Payable (Creditors Debts & Invoices)
    Route::resource('creditors', SupplierController::class)
        ->names('suppliers')
        ->parameters(['creditors' => 'supplier']);
    Route::resource('creditors-debts', SupplierDebtController::class)
        ->names('supplier-debts')
        ->parameters(['creditors-debts' => 'supplier_debt']);
    Route::resource('creditors-payments', SupplierPaymentController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->names('supplier-payments')
        ->parameters(['creditors-payments' => 'supplier_payment']);

    // 2. Lending Groups & Accounts Receivable (Groups, Borrowers, Custom Loans)
    Route::resource('groups', GroupController::class);
    Route::resource('borrowers', BorrowerController::class);
    Route::get('borrowers/{borrower}/attachments/{type}', [BorrowerController::class, 'downloadAttachment'])->name('borrowers.attachment');
    Route::resource('custom-loans', CustomLoanController::class);
    Route::get('custom-loans/{customLoan}/application-form', [CustomLoanController::class, 'downloadApplicationForm'])->name('custom-loans.application-form');
    Route::get('custom-loans/{customLoan}/guarantor-attachment', [CustomLoanController::class, 'downloadGuarantorAttachment'])->name('custom-loans.guarantor-attachment');
    Route::post('custom-loans/{customLoan}/remind', [CustomLoanController::class, 'sendManualReminder'])->name('custom-loans.remind');
    Route::get('custom-loans/{customLoan}/summary/pdf', [CustomLoanController::class, 'downloadSummaryPdf'])->name('custom-loans.summary.pdf');
    Route::get('custom-loans/{customLoan}/summary/word', [CustomLoanController::class, 'downloadSummaryWord'])->name('custom-loans.summary.word');
    Route::get('loan-payments/create', [LoanPaymentController::class, 'create'])->name('loan-payments.create');
    Route::post('loan-payments', [LoanPaymentController::class, 'store'])->name('loan-payments.store');
    Route::delete('loan-payments/{loanPayment}', [LoanPaymentController::class, 'destroy'])->name('loan-payments.destroy');
    Route::get('loan-payments/{loanPayment}/receipt', [LoanPaymentController::class, 'downloadReceipt'])->name('loan-payments.receipt');

    // 3. Reports & PDF Exports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/suppliers/pdf', [ReportController::class, 'generateSupplierReport'])->name('reports.supplier.pdf');
    Route::post('reports/suppliers/excel', [ReportController::class, 'generateSupplierExcel'])->name('reports.supplier.excel');
    Route::post('reports/lending/pdf', [ReportController::class, 'generateLendingReport'])->name('reports.lending.pdf');
    Route::post('reports/lending/excel', [ReportController::class, 'generateLendingExcel'])->name('reports.lending.excel');
    Route::post('reports/suppliers/preview', [ReportController::class, 'previewSupplierReport'])->name('reports.supplier.preview');
    Route::post('reports/lending/preview', [ReportController::class, 'previewLendingReport'])->name('reports.lending.preview');
    Route::post('reports/payments/pdf', [ReportController::class, 'generatePaymentHistoryReport'])->name('reports.payments.pdf');
    Route::post('reports/payments/excel', [ReportController::class, 'generatePaymentHistoryExcel'])->name('reports.payments.excel');
    Route::post('reports/payments/preview', [ReportController::class, 'previewPaymentHistoryReport'])->name('reports.payments.preview');

    // 4. Company Settings & Users (Director Access)
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/toggle-group-min-members', [SettingController::class, 'toggleGroupMinMembers'])->name('settings.toggle-group-min-members');
    Route::post('settings/toggle-prevent-multiple-loans', [SettingController::class, 'togglePreventMultipleLoans'])->name('settings.toggle-prevent-multiple-loans');
    Route::post('settings/test-sms', [SettingController::class, 'testSms'])->name('settings.test-sms');
});
