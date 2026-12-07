@extends('layouts.app')

@section('title', __('Main Dashboard'))
@section('header_title', __('Dashboard'))
@section('header_subtitle', __('Overview & Financial Metrics'))

@section('content')
<div class="space-y-6 sm:space-y-8" x-data="{
    tab: 'overview',
    showRepayModal: false,
    showCreateLoanModal: false,
    showQuickPaymentModal: false,
    repayForm: {
        loan_id: '',
        installment_id: '',
        borrower_name: '',
        loan_code: '',
        installment_number: '',
        amount: '',
        remaining_balance: 0
    },
    openRepayModal(data) {
        this.repayForm = {
            loan_id: data.loan_id,
            installment_id: data.installment_id,
            borrower_name: data.borrower_name,
            loan_code: data.loan_code,
            installment_number: data.installment_number,
            amount: Number(data.amount).toLocaleString('en-US'),
            remaining_balance: data.remaining_balance
        };
        this.showRepayModal = true;
    },

    // Quick Payment Modal State
    quickPaymentLoanId: '',
    activeLoansList: {{ Js::from($activeLoans->map(function($l) {
        $todayStr = date('Y-m-d');
        $perInst = $l->total_installments > 0 ? round((float) $l->total_payable_amount / (int) $l->total_installments) : 0;
        $scheduleSummary = match ($l->installment_frequency) {
            'Daily' => "Rejesho kwa siku {$l->total_installments}, kila siku italipwa TZS " . number_format($perInst),
            'Weekly' => "Rejesho kwa wiki {$l->total_installments}, kila wiki italipwa TZS " . number_format($perInst),
            'Bi-Weekly' => "Rejesho kwa awamu {$l->total_installments}, kila wiki 2 italipwa TZS " . number_format($perInst),
            'Monthly' => "Rejesho kwa miezi {$l->total_installments}, kila mwezi italipwa TZS " . number_format($perInst),
            default => "Rejesho kwa awamu {$l->total_installments}, kila awamu TZS " . number_format($perInst),
        };
        $unpaid = $l->installments->where('status', '!=', 'Paid');
        $overdue = $unpaid->filter(fn($inst) => $inst->due_date->format('Y-m-d') < $todayStr);
        $dueToday = $unpaid->filter(fn($inst) => $inst->due_date->format('Y-m-d') === $todayStr);
        return [
            'id' => $l->id,
            'loan_code' => $l->loan_code,
            'borrower_name' => $l->borrower?->full_name ?? '',
            'remaining_balance' => (float) $l->remaining_balance,
            'schedule_summary' => $scheduleSummary,
            'overdue_amount' => (float) $overdue->sum('remaining_amount'),
            'overdue_count' => $overdue->count(),
            'due_today_amount' => (float) $dueToday->sum('remaining_amount'),
            'due_today_count' => $dueToday->count(),
        ];
    })->values()) }},
    get selectedQuickLoan() {
        return this.activeLoansList.find(l => String(l.id) === String(this.quickPaymentLoanId)) || null;
    },
    openQuickPaymentModal() {
        this.showQuickPaymentModal = true;
        this.$nextTick(() => {
            if (window.initTomSelects) window.initTomSelects();
            if (window.lucide) lucide.createIcons();
        });
    },

    // Create Loan Modal State
    principal: '100,000',
    interestRate: '20',
    interest: '20,000',
    totalPayable: '120,000',
    applicationFee: '5,000',
    installments: 30,
    frequency: 'Daily',
    startDate: '{{ date('Y-m-d') }}',
    maturityDate: '',
    borrowerGroupMap: {{ Js::from($borrowerGroupMap) }},
    borrowerOpenDebtMap: {{ Js::from($borrowerOpenDebtMap) }},
    preventMultipleLoans: {{ $preventMultipleLoans ? 'true' : 'false' }},
    groupMembersMap: {{ Js::from($groupMembersMap) }},
    selectedBorrowerId: '',
    selectedGuarantorId: '',
    guarantorName: '',
    guarantorPhone: '',
    guarantorIdNumber: '',
    guarantorCollateral: '',

    init() {
        if (!this.maturityDate) {
            this.recalculateMaturityDate();
        }
    },
    openCreateLoanModal() {
        this.showCreateLoanModal = true;
        this.$nextTick(() => {
            if (window.initTomSelects) window.initTomSelects();
            if (window.lucide) lucide.createIcons();
        });
    },
    get selectedGroupId() {
        return this.borrowerGroupMap[this.selectedBorrowerId] || '';
    },
    get availableGuarantors() {
        const list = this.groupMembersMap[this.selectedGroupId] || [];
        return list.filter(m => String(m.id) !== String(this.selectedBorrowerId));
    },
    onBorrowerChange(val, el = null) {
        if (!window.guardBorrowerDebt(this.borrowerOpenDebtMap, this.preventMultipleLoans, val, el)) {
            this.selectedBorrowerId = '';
            this.selectedGuarantorId = '';
            return;
        }
        this.selectedBorrowerId = val;
        this.selectedGuarantorId = '';
    },
    onGuarantorSelect() {
        const found = this.availableGuarantors.find(m => String(m.id) === String(this.selectedGuarantorId));
        if (found) {
            this.guarantorName = found.full_name || '';
            this.guarantorPhone = found.phone_number || '';
            this.guarantorIdNumber = found.national_id_nin || '';
        }
    },
    get numPrincipal() { return parseFloat(this.principal.toString().replace(/,/g, '')) || 0; },
    get numInterestRate() { return parseFloat(this.interestRate) || 0; },
    get numInterest() { return parseFloat(this.interest.toString().replace(/,/g, '')) || 0; },
    get numTotalPayable() { return parseFloat(this.totalPayable.toString().replace(/,/g, '')) || 0; },
    updatePrincipal(val) {
        this.principal = window.formatMoney(val);
        const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
        this.interest = window.formatMoney(calcInterest);
        this.totalPayable = window.formatMoney(this.numPrincipal + calcInterest);
        this.applicationFee = window.formatMoney(Math.round(this.numPrincipal * 0.05));
    },
    updateInterestRate(val) {
        this.interestRate = val;
        const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
        this.interest = window.formatMoney(calcInterest);
        this.totalPayable = window.formatMoney(this.numPrincipal + calcInterest);
    },
    updateInterest(val) {
        this.interest = window.formatMoney(val);
        if (this.numPrincipal > 0) {
            this.interestRate = ((this.numInterest / this.numPrincipal) * 100).toFixed(1).replace(/\.0$/, '');
        }
        this.totalPayable = window.formatMoney(this.numPrincipal + this.numInterest);
    },
    updateTotalPayable(val) {
        this.totalPayable = window.formatMoney(val);
    },
    recalculateMaturityDate() {
        if (!this.startDate) return;
        const parts = this.startDate.split('-').map(Number);
        if (parts.length !== 3) return;
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        const n = Math.max(1, parseInt(this.installments) || 1);
        if (this.frequency === 'Daily') d.setDate(d.getDate() + n);
        else if (this.frequency === 'Weekly') d.setDate(d.getDate() + n * 7);
        else if (this.frequency === 'Bi-Weekly') d.setDate(d.getDate() + n * 14);
        else d.setMonth(d.getMonth() + n);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        this.maturityDate = `${yyyy}-${mm}-${dd}`;
    },
    get installmentAmount() {
        return this.installments > 0 ? Math.round(this.numTotalPayable / this.installments) : 0;
    }
}">

    <!-- Quick Access Bar -->
    <div class="rounded-2xl bg-white border border-slate-200/80 px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <div class="h-8 w-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shrink-0">
                <i data-lucide="zap" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">Njia ya Haraka (Quick Access)</h3>
                <p class="text-[11px] text-slate-500 font-medium">Fanya miamala muhimu kwa kubofya mara moja</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="openCreateLoanModal()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-sm hover:shadow transition-all cursor-pointer">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Sajili Mkopo</span>
            </button>
            <button type="button" @click="openQuickPaymentModal()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm hover:shadow transition-all cursor-pointer">
                <i data-lucide="wallet" class="w-4 h-4"></i>
                <span>Pokea Malipo ya Awamu</span>
            </button>
        </div>
    </div>

    <!-- 1. Top 5 Financial Metrics Grid -->
    @php
        $supplierPaidPct = $totalSupplierDebt > 0 ? min(100, round(($totalSupplierPaid / $totalSupplierDebt) * 100)) : 0;
        $loanCollectedPct = $totalLent > 0 ? min(100, round(($totalCollected / $totalLent) * 100)) : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">

        <!-- Card 1: Madeni ya Wadai (Bado) -->
        <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200/75 p-3.5 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-rose-200/90 transition-all duration-300 ease-out flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight">Madeni ya Wadai (Bado)</span>
                    <div class="h-8 w-8 rounded-xl bg-rose-50/90 border border-rose-100 flex items-center justify-center text-rose-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-[10px] font-bold tracking-wide text-slate-400">TZS</span>
                    <span class="text-lg sm:text-[20px] font-extrabold text-rose-600 tracking-tight tabular-nums leading-none">{{ number_format($totalSupplierRemain) }}</span>
                </div>
                <div class="mt-2 h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: {{ $supplierPaidPct }}%"></div>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 space-y-1 text-[11px]">
                <div class="flex items-center justify-between text-slate-500 font-medium">
                    <span>Kilicholipwa ({{ $supplierPaidPct }}%)</span>
                    <span class="font-bold text-emerald-600 tabular-nums">TZS {{ number_format($totalSupplierPaid) }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400 font-medium">
                    <span>Jumla ya Madeni</span>
                    <span class="font-bold text-slate-700 tabular-nums">TZS {{ number_format($totalSupplierDebt) }}</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Pesa Iliyokopeshwa Yote -->
        <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200/75 p-3.5 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-blue-200/90 transition-all duration-300 ease-out flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight">Pesa Iliyokopeshwa</span>
                    <div class="h-8 w-8 rounded-xl bg-blue-50/90 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i data-lucide="hand-coins" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-[10px] font-bold tracking-wide text-slate-400">TZS</span>
                    <span class="text-lg sm:text-[20px] font-extrabold text-slate-900 tracking-tight tabular-nums leading-none">{{ number_format($totalLent) }}</span>
                </div>
                <div class="mt-2 h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-[rgb(0,102,254)] transition-all duration-500" style="width: {{ $loanCollectedPct }}%"></div>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 space-y-1 text-[11px]">
                <div class="flex items-center justify-between text-slate-500 font-medium">
                    <span>Kilichorejeshwa ({{ $loanCollectedPct }}%)</span>
                    <span class="font-bold text-emerald-600 tabular-nums">TZS {{ number_format($totalCollected) }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400 font-medium">
                    <span>Baki Inayodaiwa</span>
                    <span class="font-bold text-amber-600 tabular-nums">TZS {{ number_format($totalReceivableBalance) }}</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Malipo / Marejesho Leo -->
        <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200/75 p-3.5 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-emerald-200/90 transition-all duration-300 ease-out flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight">Malipo / Marejesho Leo</span>
                    <div class="h-8 w-8 rounded-xl bg-emerald-50/90 border border-emerald-100 flex items-center justify-center text-emerald-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i data-lucide="badge-check" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-[10px] font-bold tracking-wide text-slate-400">TZS</span>
                    <span class="text-lg sm:text-[20px] font-extrabold text-emerald-600 tracking-tight tabular-nums leading-none">{{ number_format($todayTotalReceivedFromBorrowers) }}</span>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 space-y-1 text-[11px]">
                <div class="flex items-center justify-between text-slate-500 font-medium">
                    <span>Marejesho ({{ $todayLoanRepaymentsCount }})</span>
                    <span class="font-bold text-emerald-700 tabular-nums">TZS {{ number_format($todayLoanRepayments) }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400 font-medium">
                    <span>Ada za Fomu Leo</span>
                    <span class="font-bold text-[rgb(0,102,254)] tabular-nums">TZS {{ number_format($todayApplicationFees) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-3.5">

        <!-- Card 4: Kinachotakiwa Kulipwa Leo -->
        <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200/75 p-3.5 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-amber-200/90 transition-all duration-300 ease-out flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight">Kinachotakiwa Leo</span>
                    <div class="h-8 w-8 rounded-xl bg-amber-50/90 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-[10px] font-bold tracking-wide text-slate-400">TZS</span>
                    <span class="text-lg sm:text-[20px] font-extrabold text-amber-600 tracking-tight tabular-nums leading-none">{{ number_format($dueTodayRemainingAmount) }}</span>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 space-y-1 text-[11px]">
                <div class="flex items-center justify-between text-slate-500 font-medium">
                    <span>Iliyopangwa Leo</span>
                    <span class="font-bold text-slate-700 tabular-nums">TZS {{ number_format($dueTodayExpectedAmount) }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400 font-medium">
                    <span>Awamu za Leo</span>
                    <span class="font-bold text-rose-600">{{ $dueTodayUnpaidCount }} / {{ $dueTodayTotalCount }} Bado</span>
                </div>
            </div>
        </div>

        <!-- Card 5: Zilizopita Muda Wake (Imepita Muda) -->
        <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200/75 p-3.5 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-rose-200/90 transition-all duration-300 ease-out flex flex-col justify-between sm:col-span-2 lg:col-span-1">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight">Zilizopita Muda</span>
                    <div class="h-8 w-8 rounded-xl bg-rose-50/90 border border-rose-100 flex items-center justify-center text-rose-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-[10px] font-bold tracking-wide text-slate-400">TZS</span>
                    <span class="text-lg sm:text-[20px] font-extrabold text-rose-600 tracking-tight tabular-nums leading-none">{{ number_format($overdueInstallmentsAmount) }}</span>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 space-y-1 text-[11px]">
                <div class="flex items-center justify-between text-slate-500 font-medium">
                    <span>Wakopaji</span>
                    <span class="font-bold text-rose-700">{{ $overdueBorrowersCount }} Wakopaji</span>
                </div>
                <div class="flex items-center justify-between text-slate-400 font-medium">
                    <span>Awamu Zilizopita</span>
                    <a href="{{ route('custom-loans.index', ['status' => 'Overdue']) }}" class="text-rose-600 font-bold hover:underline inline-flex items-center gap-0.5">
                        {{ $overdueInstallmentsCount }} Awamu &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Groups, Borrowers & Creditors Count Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <!-- Card 6: Idadi ya Vikundi -->
        <div class="group rounded-2xl bg-white border border-slate-200/75 p-4 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-blue-200/90 transition-all duration-300 ease-out flex items-center justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-blue-50/90 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400 block">Idadi ya Vikundi</span>
                    <div class="mt-0.5 flex items-baseline gap-1.5">
                        <span class="text-xl font-black text-slate-900 tabular-nums">{{ number_format($groupsCount) }}</span>
                        <span class="text-xs font-semibold text-slate-400">Vikundi</span>
                    </div>
                </div>
            </div>
            <div class="text-right space-y-1.5">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    {{ $activeGroupsCount }} Active
                </span>
                <div>
                    <a href="{{ route('groups.index') }}" class="text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">Orodha &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Card 7: Idadi ya Wakopaji -->
        <div class="group rounded-2xl bg-white border border-slate-200/75 p-4 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-indigo-200/90 transition-all duration-300 ease-out flex items-center justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-indigo-50/90 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i data-lucide="users-round" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400 block">Idadi ya Wakopaji</span>
                    <div class="mt-0.5 flex items-baseline gap-1.5">
                        <span class="text-xl font-black text-slate-900 tabular-nums">{{ number_format($totalBorrowers) }}</span>
                        <span class="text-xs font-semibold text-slate-400">Wakopaji</span>
                    </div>
                </div>
            </div>
            <div class="text-right space-y-1.5">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-100">
                    {{ $activeLoansCount }} Mikopo Hai
                </span>
                <div>
                    <a href="{{ route('borrowers.index') }}" class="text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">Orodha &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Card 8: Idadi ya Wadai (Creditors) -->
        <div class="group rounded-2xl bg-white border border-slate-200/75 p-4 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] hover:shadow-[0_14px_28px_-6px_rgba(15,23,42,0.13)] hover:-translate-y-1.5 hover:border-rose-200/90 transition-all duration-300 ease-out flex items-center justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-rose-50/90 border border-rose-100 flex items-center justify-center text-rose-600 shrink-0 shadow-2xs group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400 block">Idadi ya Wadai (Creditors)</span>
                    <div class="mt-0.5 flex items-baseline gap-1.5">
                        <span class="text-xl font-black text-slate-900 tabular-nums">{{ number_format($creditorsCount) }}</span>
                        <span class="text-xs font-semibold text-slate-400">Wadai</span>
                    </div>
                </div>
            </div>
            <div class="text-right space-y-1.5">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    {{ $activeCreditorsCount }} Active &bull; {{ $creditorInvoicesCount }} Ankara
                </span>
                <div>
                    <a href="{{ route('suppliers.index') }}" class="text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">Orodha &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Wakopaji Wanaotakiwa Kulipa Marejesho Leo -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="calendar-check-2" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                    <span>Wakopaji Wanaotakiwa Kulipa Marejesho Leo ({{ now()->format('d M Y') }})</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Orodha ya wakopaji wenye awamu za kulipa leo na kiasi wanachotakiwa kurejesha</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 w-fit">
                {{ $dueTodayUnpaidInstallments->count() }} Wanaodaiwa Leo
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mkopaji</th>
                        <th class="px-5 py-3.5">Namba ya Mkopo</th>
                        <th class="px-5 py-3.5 text-center">Awamu #</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kinachotakiwa</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">Hatua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dueTodayUnpaidInstallments as $inst)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('borrowers.show', $inst->loan->borrower) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)] block">
                                    {{ $inst->loan->borrower?->full_name ?: '-' }}
                                </a>
                                <div class="text-[11px] text-slate-400">
                                    {{ $inst->loan->borrower?->phone_number }}
                                    @if($inst->loan->borrower?->group)
                                        &bull; <span class="text-[rgb(0,102,254)] font-semibold">{{ $inst->loan->borrower->group->name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-bold">
                                <a href="{{ route('custom-loans.show', $inst->loan) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $inst->loan->loan_code }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-center font-bold text-slate-700">Awamu #{{ $inst->installment_number }}</td>
                            <td class="px-5 py-3.5 text-right font-black text-amber-700">TZS {{ number_format($inst->remaining_amount) }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $inst->status === 'Partial' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $inst->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <button type="button"
                                        @click="openRepayModal({{ Js::from([
                                            'loan_id' => $inst->loan->id,
                                            'installment_id' => $inst->id,
                                            'borrower_name' => $inst->loan->borrower?->full_name ?? '',
                                            'loan_code' => $inst->loan->loan_code,
                                            'installment_number' => $inst->installment_number,
                                            'amount' => (float) $inst->remaining_amount,
                                            'remaining_balance' => (float) $inst->loan->remaining_balance,
                                        ]) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-all cursor-pointer">
                                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                    <span>Lipa Rejesho</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400 font-medium">
                                Hakuna mkopaji mwenye rejesho linalosubiriwa leo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- REPAYMENT POPUP MODAL -->
    <div x-show="showRepayModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        <div @click="showRepayModal = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Pokea Malipo ya Rejesho</h3>
                    <p class="text-[11px] text-slate-500 font-medium" x-text="repayForm.borrower_name + ' â€¢ ' + repayForm.loan_code + ' (Awamu #' + repayForm.installment_number + ')'"></p>
                </div>
                <button type="button" @click="showRepayModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('loan-payments.store') }}" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="custom_loan_id" :value="repayForm.loan_id">
                <input type="hidden" name="loan_installment_id" :value="repayForm.installment_id">

                <div class="p-3 rounded-2xl bg-blue-50/70 border border-blue-100 flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-600">Salio Lote la Mkopo:</span>
                    <strong class="text-[rgb(0,102,254)] font-black" x-text="'TZS ' + Number(repayForm.remaining_balance).toLocaleString('en-US')"></strong>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) *</label>
                    <input type="text" inputmode="numeric" name="amount" x-model="repayForm.amount" required
                           class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-black text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Tarehe ya Malipo *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Njia ya Malipo *</label>
                        <select name="payment_method" required class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                            <option value="Cash">Cash (Taslimu)</option>
                            <option value="M-Pesa">M-Pesa</option>
                            <option value="Tigo Pesa">Tigo Pesa</option>
                            <option value="Airtel Money">Airtel Money</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Namba ya Kumbukumbu / Muamala (Hiari)</label>
                    <input type="text" name="reference_number" placeholder="Mfano: MPESA-XYZ123"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Maelezo (Hiari)</label>
                    <input type="text" name="notes" placeholder="Malipo ya rejesho la leo"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showRepayModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Ghairi
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Thibitisha Malipo</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- QUICK CREATE LOAN POPUP MODAL -->
    <div x-show="showCreateLoanModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        <div @click="showCreateLoanModal = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-4xl max-h-[90vh] flex flex-col rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Sajili Mkopo Mpya</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Weka taarifa za mkopaji, ratiba ya awamu, dhamana na mdhamini</p>
                    </div>
                </div>
                <button type="button" @click="showCreateLoanModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="p-6 space-y-5 overflow-y-auto">
                @csrf

                <!-- 1. Mkopaji -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">1. Chagua Mkopaji</h4>
                        <a href="{{ route('borrowers.create') }}" class="text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">+ Ongeza Mkopaji Mpya</a>
                    </div>
                    <div>
                        <select name="borrower_id" required @change="onBorrowerChange($event.target.value, $event.target)"
                                placeholder="Tafuta Mkopaji (Jina, Simu, NIDA)..."
                                class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 font-medium">
                            <option value="">-- Tafuta Mkopaji (Jina, Simu, NIDA) --</option>
                            @foreach($borrowers as $borrower)
                                <option value="{{ $borrower->id }}">
                                    {{ $borrower->full_name }} ({{ $borrower->phone_number }}) - NIDA: {{ $borrower->national_id_nin ?: 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 2. Kiasi, Riba & Awamu -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">2. Kiasi, Riba & Mpango wa Awamu</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) *</label>
                            <input type="text" inputmode="numeric" name="principal_amount" required :value="principal" @input="updatePrincipal($event.target.value)"
                                   class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                            <p class="text-[10px] text-slate-400">Chini: TZS 50,000/=</p>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Asilimia ya Riba (%) *</label>
                            <input type="number" step="0.1" min="0" max="500" name="interest_rate" required x-model="interestRate" @input="updateInterestRate($event.target.value)"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Riba (TZS)</label>
                            <input type="text" inputmode="numeric" name="interest_amount" :value="interest" @input="updateInterest($event.target.value)"
                                   class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-900">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Jumla ya Kulipwa (TZS) *</label>
                            <input type="text" inputmode="numeric" name="total_payable_amount" required :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                                   class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Mzunguko *</label>
                            <select name="installment_frequency" required x-model="frequency" @change="recalculateMaturityDate()"
                                    class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                                <option value="Daily">Daily (Kila Siku)</option>
                                <option value="Weekly">Weekly (Kila Wiki)</option>
                                <option value="Bi-Weekly">Bi-Weekly</option>
                                <option value="Monthly">Monthly (Kila Mwezi)</option>
                                <option value="Lump Sum">Lump Sum</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Idadi ya Awamu *</label>
                            <input type="number" min="1" max="120" name="total_installments" required x-model="installments" @input="recalculateMaturityDate()"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza *</label>
                            <input type="date" name="start_date" required x-model="startDate" @change="recalculateMaturityDate()"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho</label>
                            <input type="date" name="maturity_date" x-model="maturityDate"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                        </div>
                    </div>

                    <div class="p-3 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-between text-xs">
                        <span class="font-bold text-[rgb(0,102,254)]">Makadirio ya Kila Awamu (<span x-text="installments"></span> &times; <span x-text="frequency"></span>):</span>
                        <strong class="text-sm font-black text-[rgb(0,102,254)]">TZS <span x-text="Number(installmentAmount).toLocaleString()"></span></strong>
                    </div>
                </div>

                <!-- 3. Ada ya Fomu, Dhamana & PDF -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">3. Dhamana, Fomu ya Mkopo & Ada ya Fomu</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700">Ada ya Fomu (TZS)</label>
                            <input type="text" inputmode="numeric" name="application_fee" x-model="applicationFee"
                                   class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] font-bold text-emerald-800 cursor-pointer">
                                    <input type="checkbox" name="application_fee_paid" value="1" checked class="rounded text-emerald-600">
                                    <span>Ada Imelipwa</span>
                                </label>
                                <select name="application_fee_payment_method" class="no-search w-full px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-[11px] font-semibold text-slate-900">
                                    <option value="Cash">Cash</option>
                                    <option value="M-Pesa">M-Pesa</option>
                                    <option value="Tigo Pesa">Tigo Pesa</option>
                                    <option value="Airtel Money">Airtel Money</option>
                                    <option value="Bank">Bank</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Dhamana ya Mkopo Huu *</label>
                            <textarea name="collateral_description" rows="3" required placeholder="Mfano: TV Samsung 43', Friji, Pikipiki..."
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-pdf-dropzone name="loan_application_form_pdf" label="Fomu ya Kuombea Mkopo yenye Passport (PDF)" hint="PDF pekee â€¢ Ukubwa usiozidi 5MB" :required="true" />
                        </div>
                    </div>
                </div>

                <!-- 4. Mdhamini -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">4. Taarifa za Mdhamini (Kikundi Kimoja)</h4>
                    <div>
                        <select name="guarantor_borrower_id" x-model="selectedGuarantorId" @change="onGuarantorSelect()"
                                class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900 font-semibold">
                            <option value="">-- Chagua mwanachama wa kikundi kimoja (hiari) au jaza chini --</option>
                            <template x-for="member in availableGuarantors" :key="member.id">
                                <option :value="member.id" x-text="member.full_name + ' (' + member.phone_number + ')'"></option>
                            </template>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input type="text" name="guarantor_name" x-model="guarantorName" required placeholder="Majina ya Mdhamini *"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                        <input type="text" name="guarantor_phone" x-model="guarantorPhone" required placeholder="Simu ya Mdhamini *"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                        <input type="text" name="guarantor_id_number" x-model="guarantorIdNumber" required placeholder="Namba ya Kitambulisho *"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                        <textarea name="guarantor_collateral" x-model="guarantorCollateral" rows="2" required placeholder="Dhamana za Mdhamini *"
                                  class="sm:col-span-3 w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900"></textarea>
                        <div class="sm:col-span-3">
                            <x-pdf-dropzone name="guarantor_attachment_pdf" label="Kiambatanisho cha Mdhamini (PDF)" :required="true" />
                        </div>
                    </div>
                </div>

                <input type="hidden" name="notification_target" value="both">

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showCreateLoanModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Ghairi
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Sajili Mkopo & Tengeneza Ratiba</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- QUICK RECEIVE INSTALLMENT PAYMENT POPUP MODAL -->
    <div x-show="showQuickPaymentModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        <div @click="showQuickPaymentModal = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="h-9 w-9 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Pokea Malipo ya Awamu</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Chagua mkopo wa mteja, weka kiasi na toa risiti</p>
                    </div>
                </div>
                <button type="button" @click="showQuickPaymentModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('loan-payments.store') }}" class="p-6 space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Chagua Mkopo wa Mteja *</label>
                    <select name="custom_loan_id" x-model="quickPaymentLoanId" required placeholder="Tafuta Mkopo (Namba, Mkopaji, Salio)..."
                            class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-medium text-slate-900">
                        <option value="">-- Tafuta Mkopo (Namba, Mkopaji, Salio) --</option>
                        @foreach($activeLoans as $loan)
                            <option value="{{ $loan->id }}">
                                {{ $loan->loan_code }} - {{ $loan->borrower?->full_name }} (Salio: TZS {{ number_format($loan->remaining_balance) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div x-show="selectedQuickLoan" x-cloak class="p-3.5 rounded-2xl bg-blue-50/80 border border-blue-200 text-xs space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600 font-medium">Mkopaji:</span>
                        <strong class="text-slate-900 font-bold" x-text="selectedQuickLoan?.borrower_name"></strong>
                    </div>
                    <div class="px-2.5 py-1.5 rounded-xl bg-white/80 border border-blue-100 text-[11px] font-bold text-[rgb(0,102,254)]"
                         x-text="selectedQuickLoan?.schedule_summary"></div>
                    <div class="pt-1 border-t border-blue-100 space-y-1.5">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Salio Linalobakia:</span>
                            <strong class="text-[rgb(0,102,254)] font-black" x-text="'TZS ' + Number(selectedQuickLoan?.remaining_balance || 0).toLocaleString('en-US')"></strong>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">
                                Deni la rejesho lililopita muda
                                <span class="text-[10px] text-rose-600 font-bold" x-text="'(' + (selectedQuickLoan?.overdue_count || 0) + ' awamu)'"></span>:
                            </span>
                            <strong class="text-rose-600 font-black" x-text="'TZS ' + Number(selectedQuickLoan?.overdue_amount || 0).toLocaleString('en-US')"></strong>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">
                                Deni la kurejesha leo
                                <span class="text-[10px] text-amber-700 font-bold" x-text="'(' + (selectedQuickLoan?.due_today_count || 0) + ' awamu)'"></span>:
                            </span>
                            <strong class="text-amber-700 font-black" x-text="'TZS ' + Number(selectedQuickLoan?.due_today_amount || 0).toLocaleString('en-US')"></strong>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) *</label>
                        <input type="text" inputmode="numeric" name="amount" required placeholder="Mfano: 20,000"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-black text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Tarehe ya Malipo *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Njia ya Malipo *</label>
                        <select name="payment_method" required class="no-search w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                            <option value="Cash">Pesa Taslimu (Cash)</option>
                            <option value="Mobile Money">Mtandao wa Simu (M-Pesa / Tigo / Airtel)</option>
                            <option value="Bank Transfer">Benki (Bank Transfer)</option>
                            <option value="Cheque">Hundi (Cheque)</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Namba ya Muamala (Hiari)</label>
                        <input type="text" name="reference_number" placeholder="Mfano: MPESA-1234"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Maelezo ya Ziada (Hiari)</label>
                    <input type="text" name="notes" placeholder="Maelezo kuhusu malipo haya..."
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showQuickPaymentModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Ghairi
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Hifadhi Malipo & Toa Risiti</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
