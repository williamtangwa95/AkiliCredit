<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\CustomLoan;
use App\Models\Debt;
use App\Models\LoanInstallment;
use App\Models\LoanPayment;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $last7Days = Carbon::today()->subDays(7)->format('Y-m-d');
        $last30Days = Carbon::today()->subDays(30)->format('Y-m-d');
        $thisYear = Carbon::now()->year;

        // 1. Supplier Debts Summary (Accounts Payable)
        $totalSupplierDebt = (float) Debt::sum('total_amount');
        $totalSupplierPaid = (float) SupplierPayment::sum('amount');
        $totalSupplierRemain = (float) Debt::sum('remaining_amount');

        // Supplier Debts Aging Classification
        $allDebts = Debt::where('remaining_amount', '>', 0)->get();
        $normalCount = 0;
        $comingCount = 0;
        $overdueCount = 0;
        $criticalCount = 0;

        foreach ($allDebts as $debt) {
            match ($debt->urgency_status) {
                'Normal' => $normalCount++,
                'Coming' => $comingCount++,
                'Overdue' => $overdueCount++,
                'Critical' => $criticalCount++,
                default => null,
            };
        }

        // Supplier Chart Data (Top 7 suppliers by debt balance)
        $topSupplierDebts = Supplier::withSum('debts as remaining_debt', 'remaining_amount')
            ->whereHas('debts', fn($q) => $q->where('remaining_amount', '>', 0))
            ->get()
            ->filter(fn($s) => (float) $s->remaining_debt > 0)
            ->sortByDesc('remaining_debt')
            ->take(7)
            ->values()
            ->map(fn($s) => [
                'name' => $s->company ?: $s->name,
                'amount' => (float) $s->remaining_debt,
            ]);

        // 2. Custom Lending Summary (Accounts Receivable)
        $totalLent = (float) CustomLoan::sum('total_payable_amount');
        $totalCollected = (float) CustomLoan::sum('total_paid_amount');
        $totalReceivableBalance = (float) CustomLoan::sum('remaining_balance');
        $activeLoansCount = CustomLoan::where('status', 'Active')->count();
        $totalBorrowers = Borrower::count();

        // Upcoming Loan Installments within next 7 days
        $upcomingInstallments = LoanInstallment::with(['loan.borrower'])
            ->where('status', '!=', 'Paid')
            ->whereBetween('due_date', [$today, Carbon::today()->addDays(7)->format('Y-m-d')])
            ->orderBy('due_date', 'asc')
            ->limit(6)
            ->get();

        // 3. Time comparison stats (Supplier debt invoices vs payments)
        $timeStats = [
            'today' => [
                'debts' => (float) Debt::where('invoice_date', $today)->sum('total_amount'),
                'payments' => (float) SupplierPayment::where('payment_date', $today)->sum('amount'),
                'loan_collections' => (float) LoanPayment::where('payment_date', $today)->sum('amount'),
            ],
            'yesterday' => [
                'debts' => (float) Debt::where('invoice_date', $yesterday)->sum('total_amount'),
                'payments' => (float) SupplierPayment::where('payment_date', $yesterday)->sum('amount'),
                'loan_collections' => (float) LoanPayment::where('payment_date', $yesterday)->sum('amount'),
            ],
            'last7days' => [
                'debts' => (float) Debt::whereBetween('invoice_date', [$last7Days, $today])->sum('total_amount'),
                'payments' => (float) SupplierPayment::whereBetween('payment_date', [$last7Days, $today])->sum('amount'),
                'loan_collections' => (float) LoanPayment::whereBetween('payment_date', [$last7Days, $today])->sum('amount'),
            ],
            'last30days' => [
                'debts' => (float) Debt::whereBetween('invoice_date', [$last30Days, $today])->sum('total_amount'),
                'payments' => (float) SupplierPayment::whereBetween('payment_date', [$last30Days, $today])->sum('amount'),
                'loan_collections' => (float) LoanPayment::whereBetween('payment_date', [$last30Days, $today])->sum('amount'),
            ],
            'year' => [
                'debts' => (float) Debt::whereYear('invoice_date', $thisYear)->sum('total_amount'),
                'payments' => (float) SupplierPayment::whereYear('payment_date', $thisYear)->sum('amount'),
                'loan_collections' => (float) LoanPayment::whereYear('payment_date', $thisYear)->sum('amount'),
            ],
        ];

        return view('dashboard', compact(
            'totalSupplierDebt',
            'totalSupplierPaid',
            'totalSupplierRemain',
            'normalCount',
            'comingCount',
            'overdueCount',
            'criticalCount',
            'topSupplierDebts',
            'totalLent',
            'totalCollected',
            'totalReceivableBalance',
            'activeLoansCount',
            'totalBorrowers',
            'upcomingInstallments',
            'timeStats'
        ));
    }
}
