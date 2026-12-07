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
        $user = auth()->user();
        if ($user && $user->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $last7Days = Carbon::today()->subDays(7)->format('Y-m-d');
        $last30Days = Carbon::today()->subDays(30)->format('Y-m-d');
        $thisYear = Carbon::now()->year;

        // 1. Supplier Debts Summary (Accounts Payable)
        $totalSupplierDebt = (float) Debt::sum('total_amount');
        $totalSupplierPaid = (float) SupplierPayment::sum('amount');
        $totalSupplierRemain = (float) Debt::sum('remaining_amount');
        $creditorsCount = Supplier::count();
        $activeCreditorsCount = Supplier::where('status', 'Active')->count();
        $creditorInvoicesCount = Debt::count();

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
        $borrowersQuery = Borrower::query();
        $groupsQuery = \App\Models\Group::query();
        if ($user && $user->business_id) {
            $borrowersQuery->where('business_id', $user->business_id);
            $groupsQuery->where('business_id', $user->business_id);
        }
        $groupsCount = $groupsQuery->count();
        $activeGroupsCount = (clone $groupsQuery)->where('status', 'active')->count();

        $totalLent = (float) CustomLoan::sum('total_payable_amount');
        $totalCollected = (float) CustomLoan::sum('total_paid_amount');
        $totalReceivableBalance = (float) CustomLoan::sum('remaining_balance');
        $activeLoansCount = CustomLoan::where('status', 'Active')->count();
        $totalBorrowers = $borrowersQuery->count();

        // Today & Overdue Lending KPIs
        $loanPaymentsTodayQuery = LoanPayment::whereDate('payment_date', $today);
        $loansDisbursedTodayQuery = CustomLoan::whereDate('start_date', $today);
        $applicationFeesTodayQuery = CustomLoan::where('application_fee_paid', true)
            ->whereDate('application_fee_paid_at', $today);
        $overdueInstallmentsQuery = LoanInstallment::where('loan_installments.status', '!=', 'Paid')
            ->whereDate('loan_installments.due_date', '<', $today);

        if ($user && $user->business_id) {
            $loanPaymentsTodayQuery->whereHas('loan.borrower', fn ($q) => $q->where('business_id', $user->business_id));
            $loansDisbursedTodayQuery->whereHas('borrower', fn ($q) => $q->where('business_id', $user->business_id));
            $applicationFeesTodayQuery->whereHas('borrower', fn ($q) => $q->where('business_id', $user->business_id));
            $overdueInstallmentsQuery->whereHas('loan.borrower', fn ($q) => $q->where('business_id', $user->business_id));
        }

        $todayLoanRepayments = (float) $loanPaymentsTodayQuery->sum('amount');
        $todayLoanRepaymentsCount = (clone $loanPaymentsTodayQuery)->count();
        $todayApplicationFees = (float) $applicationFeesTodayQuery->sum('application_fee');
        $todayTotalReceivedFromBorrowers = $todayLoanRepayments + $todayApplicationFees;

        $todayLoansDisbursed = (float) $loansDisbursedTodayQuery->sum('principal_amount');
        $todayLoansCount = (clone $loansDisbursedTodayQuery)->count();

        $overdueInstallmentsAmount = (float) $overdueInstallmentsQuery->sum('remaining_amount');
        $overdueInstallmentsCount = (clone $overdueInstallmentsQuery)->count();
        $overdueBorrowersCount = (clone $overdueInstallmentsQuery)
            ->join('custom_loans', 'loan_installments.custom_loan_id', '=', 'custom_loans.id')
            ->distinct('custom_loans.borrower_id')
            ->count('custom_loans.borrower_id');

        // Due Today Installments (Kiasi kinachotakiwa kulipwa leo)
        $dueTodayAllQuery = LoanInstallment::whereDate('due_date', $today);
        if ($user && $user->business_id) {
            $dueTodayAllQuery->whereHas('loan.borrower', fn ($q) => $q->where('business_id', $user->business_id));
        }
        $dueTodayExpectedAmount = (float) $dueTodayAllQuery->sum('amount_due');
        $dueTodayRemainingAmount = (float) (clone $dueTodayAllQuery)->where('status', '!=', 'Paid')->sum('remaining_amount');
        $dueTodayTotalCount = (clone $dueTodayAllQuery)->count();
        $dueTodayUnpaidCount = (clone $dueTodayAllQuery)->where('status', '!=', 'Paid')->count();

        // Today Received Payments List (Historia ya Malipo Yaliyopokelewa Leo)
        $todayReceivedPaymentsQuery = LoanPayment::with(['loan.borrower.group', 'user'])
            ->whereDate('payment_date', $today)
            ->latest('id');

        // Due Today & Unpaid Installments (Madeni Yaliyotakiwa Kulipwa Leo Lakini Bado Hayajalipwa)
        $dueTodayUnpaidQuery = LoanInstallment::with(['loan.borrower.group'])
            ->where('status', '!=', 'Paid')
            ->where('remaining_amount', '>', 0)
            ->whereDate('due_date', $today)
            ->orderBy('installment_number', 'asc');

        if ($user && $user->business_id) {
            $todayReceivedPaymentsQuery->whereHas('loan.borrower', fn ($q) => $q->where('business_id', $user->business_id));
            $dueTodayUnpaidQuery->whereHas('loan.borrower', fn ($q) => $q->where('business_id', $user->business_id));
        }

        $todayReceivedPayments = $todayReceivedPaymentsQuery->get();
        $dueTodayUnpaidInstallments = $dueTodayUnpaidQuery->get();

        // Data for Quick Access Modals (Sajili Mkopo & Pokea Malipo ya Awamu)
        $borrowers = Borrower::forUser($user)
            ->where('status', 'Active')
            ->with('group')
            ->withSum(['loans as open_debt' => fn ($q) => $q->where('status', '!=', 'Completed')->where('remaining_balance', '>', 0)], 'remaining_balance')
            ->orderBy('full_name')
            ->get();
        $borrowerGroupMap = $borrowers->mapWithKeys(fn ($b) => [$b->id => $b->group_id]);
        $borrowerOpenDebtMap = $borrowers
            ->filter(fn ($b) => (float) ($b->open_debt ?? 0) > 0)
            ->mapWithKeys(fn ($b) => [$b->id => ['name' => $b->full_name, 'debt' => (float) $b->open_debt]]);
        $preventMultipleLoans = (bool) \App\Models\CompanySetting::current()->prevent_multiple_active_loans;
        $groupMembersMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->orderBy('full_name')
            ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin'])
            ->groupBy('group_id');
        $activeLoans = CustomLoan::with(['borrower', 'installments'])
            ->where('status', 'Active')
            ->when($user && $user->business_id, fn ($q) => $q->whereHas('borrower', fn ($bq) => $bq->where('business_id', $user->business_id)))
            ->orderByDesc('id')
            ->get();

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
            'creditorsCount',
            'activeCreditorsCount',
            'creditorInvoicesCount',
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
            'groupsCount',
            'activeGroupsCount',
            'todayLoanRepayments',
            'todayLoanRepaymentsCount',
            'todayApplicationFees',
            'todayTotalReceivedFromBorrowers',
            'todayLoansDisbursed',
            'todayLoansCount',
            'dueTodayExpectedAmount',
            'dueTodayRemainingAmount',
            'dueTodayTotalCount',
            'dueTodayUnpaidCount',
            'overdueBorrowersCount',
            'overdueInstallmentsAmount',
            'overdueInstallmentsCount',
            'todayReceivedPayments',
            'dueTodayUnpaidInstallments',
            'upcomingInstallments',
            'timeStats',
            'borrowers',
            'borrowerGroupMap',
            'borrowerOpenDebtMap',
            'preventMultipleLoans',
            'groupMembersMap',
            'activeLoans'
        ));
    }
}
