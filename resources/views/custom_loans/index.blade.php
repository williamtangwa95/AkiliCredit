@extends('layouts.app')

@section('title', __('Loan Debts'))
@section('header_title', __('Custom Lending'))
@section('header_subtitle', __('Usimamizi wa mikopo, ratiba za awamu, na ukusanyaji'))

@section('content')
<div class="space-y-6" x-data="{ showRegisterModal: {{ $errors->any() ? 'true' : 'false' }}, showPaymentModal: false }">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Loan Debts') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $loans->total() }} {{ __('Loans') }}
            </span>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" @click="showPaymentModal = true"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>
                <span>{{ __('Receive Installment Payment') }}</span>
            </button>
            <button type="button" @click="showRegisterModal = true"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>{{ __('Register Loan') }}</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards (Filtered & Actual Amount) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Total Amount Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Amount') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">TZS {{ number_format($totalAmount) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-[rgb(0,102,254)]">
                        <i data-lucide="filter" class="w-3 h-3"></i> Kiasi cha Chujio
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallTotalAmount) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Jumla Kuu ya Mikopo</span>
                    <span class="font-bold text-slate-700">{{ $loans->total() }} Mikopo</span>
                @endif
            </div>
        </div>

        <!-- 2. Amount Paid Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Amount Paid') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-600 tracking-tight">TZS {{ number_format($paidAmount) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <i data-lucide="filter" class="w-3 h-3"></i> Imelipwa (Chujio)
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallPaidAmount) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Kiasi Kilichokusanywa</span>
                    @php $paidPct = $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 1) : 0; @endphp
                    <span class="font-bold text-emerald-600">{{ $paidPct }}% Imelipwa</span>
                @endif
            </div>
        </div>

        <!-- 3. Remaining Balance Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Remaining Balance') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-xs">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-amber-700 tracking-tight">TZS {{ number_format($remainingBalance) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-amber-700">
                        <i data-lucide="filter" class="w-3 h-3"></i> Salio (Chujio)
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallRemainingBalance) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Baki Inayosubiriwa</span>
                    @php $remainPct = $totalAmount > 0 ? round(($remainingBalance / $totalAmount) * 100, 1) : 0; @endphp
                    <span class="font-bold text-amber-700">{{ $remainPct }}% Inadaiwa</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('custom-loans.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta namba ya mkopo, mkopaji..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div>
                <select name="status" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="">{{ __('Status') }}: {{ __('All') ?? 'Zote' }}</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>{{ __('Settled') }}</option>
                    <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>{{ __('Overdue') }}</option>
                </select>
            </div>

            <div>
                <select name="per_page" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>Onyesha 10 kwa ukurasa</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Onyesha 25 kwa ukurasa</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Onyesha 50 kwa ukurasa</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Onyesha 100 kwa ukurasa</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'status', 'per_page']))
                    <a href="{{ route('custom-loans.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Loans Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Namba ya Mkopo</th>
                        <th class="px-5 py-3.5">{{ __('Borrower') }}</th>
                        <th class="px-5 py-3.5">{{ __('Installments Count') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Total Amount') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Amount Paid') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Remaining Balance') }}</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-center">Arifa</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $loan->loan_code }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">{{ $loan->start_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $loan->borrower->full_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $loan->borrower->phone_number }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold">{{ $loan->total_installments }} Awamu ({{ $loan->installment_frequency }})</div>
                                <div class="text-[11px] text-slate-400">{{ $loan->maturity_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($loan->total_payable_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($loan->total_paid_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right font-black text-amber-700">
                                TZS {{ number_format($loan->remaining_balance) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($loan->status === 'Completed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ __('Settled') }}
                                    </span>
                                @elseif($loan->status === 'Overdue')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        {{ __('Overdue') }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                                        {{ __('Active') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                    {{ $loan->notification_target }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-1">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="inline-flex p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 transition-colors" title="{{ __('View') }}">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('loan-payments.create', ['loan_id' => $loan->id]) }}" class="inline-flex p-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors" title="{{ __('Receive Payment') }}">
                                    <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>
                                </a>
                                <form method="POST" action="{{ route('custom-loans.destroy', $loan) }}" class="inline" onsubmit="return confirm('Je, una uhakika unataka kufuta mkopo huu? Taarifa zote na malipo ya mkopo huu zitaondolewa.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors" title="Futa Mkopo">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400 text-xs">
                                Hakuna mikopo iliyopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Pagination Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($loans->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $loans->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $loans->lastItem() }}</span> kati ya mikopo <span class="font-bold text-slate-800">{{ $loans->total() }}</span>
                @else
                    Hakuna mikopo iliyopatikana
                @endif
            </div>
            <div>
                {{ $loans->links() }}
            </div>
        </div>
    </div>

    <!-- ===================== REGISTER LOAN MODAL ===================== -->
    <div
        x-show="showRegisterModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto pt-6 pb-10 px-4"
        @keydown.escape.window="showRegisterModal = false"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
            @click="showRegisterModal = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        ></div>

        <!-- Modal Panel -->
        <div
            class="relative w-full max-w-3xl bg-white rounded-3xl shadow-2xl border border-slate-200/80"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            x-data="{
                principal: '{{ number_format((float)old('principal_amount', 1000000)) }}',
                interest: '{{ old('interest_amount') ? number_format((float)old('interest_amount')) : '0' }}',
                totalPayable: '{{ number_format((float)old('total_payable_amount', 1000000)) }}',
                installments: {{ old('total_installments', 4) }},
                frequency: '{{ old('installment_frequency', 'Weekly') }}',
                get numPrincipal() { return parseFloat(this.principal.toString().replace(/,/g, '')) || 0; },
                get numInterest() { return parseFloat(this.interest.toString().replace(/,/g, '')) || 0; },
                get numTotalPayable() { return parseFloat(this.totalPayable.toString().replace(/,/g, '')) || 0; },
                updatePrincipal(val) {
                    this.principal = window.formatMoney ? window.formatMoney(val) : val;
                    this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + this.numInterest) : (this.numPrincipal + this.numInterest);
                },
                updateInterest(val) {
                    this.interest = window.formatMoney ? window.formatMoney(val) : val;
                    this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + this.numInterest) : (this.numPrincipal + this.numInterest);
                },
                updateTotalPayable(val) {
                    this.totalPayable = window.formatMoney ? window.formatMoney(val) : val;
                },
                get installmentAmount() {
                    return this.installments > 0 ? Math.round(this.numTotalPayable / this.installments) : 0;
                }
            }"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-[rgb(0,102,254)]">
                        <i data-lucide="hand-coins" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">{{ __('Register Loan / Installments') }}</h3>
                        <p class="text-[11px] text-slate-500">Weka taarifa za mkopaji, ratiba ya awamu, na mpangilio wa vikumbusho</p>
                    </div>
                </div>
                <button type="button" @click="showRegisterModal = false" class="h-8 w-8 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Body (scrollable) -->
            <div class="px-6 py-5 overflow-y-auto max-h-[75vh]">

                @if ($errors->any())
                    <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                        <p class="font-bold">Kuna hitilafu:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="register-loan-form" method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Section 1: Borrower Selection -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                <span>1. {{ __('Borrower') }}</span>
                            </h4>
                            <a href="{{ route('borrowers.create') }}" class="text-xs font-bold text-[rgb(0,102,254)] hover:underline flex items-center gap-1" target="_blank">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                <span>Ongeza Mkopaji Mpya</span>
                            </a>
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_borrower_id" class="block text-xs font-bold text-slate-700">Chagua Mkopaji <span class="text-rose-500">*</span></label>
                            <select name="borrower_id" id="modal_borrower_id" required placeholder="Tafuta Mkopaji (Jina, Simu, NIDA)..."
                                    class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="">-- Tafuta Mkopaji (Jina, Simu, NIDA) --</option>
                                @foreach($borrowers as $borrower)
                                    <option value="{{ $borrower->id }}" {{ old('borrower_id') == $borrower->id ? 'selected' : '' }}>
                                        {{ $borrower->full_name }} ({{ $borrower->phone_number }}) - NIDA: {{ $borrower->national_id_nin ?: 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Section 2: Loan Financials & Installments Plan -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="calculator" class="w-4 h-4"></i>
                                <span>2. Kiasi, Riba & Mpango wa Awamu</span>
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label for="modal_principal_amount" class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) <span class="text-rose-500">*</span></label>
                                <input type="text" inputmode="numeric" name="principal_amount" id="modal_principal_amount" required
                                       :value="principal" @input="updatePrincipal($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                       placeholder="1,000,000">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_interest_amount" class="block text-xs font-bold text-slate-700">Riba / Faida ya Ziada (TZS)</label>
                                <input type="text" inputmode="numeric" name="interest_amount" id="modal_interest_amount"
                                       :value="interest" @input="updateInterest($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                       placeholder="0">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_total_payable_amount" class="block text-xs font-bold text-slate-700">Jumla Inayotakiwa Kulipwa (TZS) <span class="text-rose-500">*</span></label>
                                <input type="text" inputmode="numeric" name="total_payable_amount" id="modal_total_payable_amount" required
                                       :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                                       placeholder="1,000,000">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_installment_frequency" class="block text-xs font-bold text-slate-700">Mzunguko wa Kulipa Awamu <span class="text-rose-500">*</span></label>
                                <select name="installment_frequency" id="modal_installment_frequency" required x-model="frequency"
                                        class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                    <option value="Daily">{{ __('Daily') }}</option>
                                    <option value="Weekly">{{ __('Weekly') }}</option>
                                    <option value="Bi-Weekly">{{ __('Bi-Weekly') }}</option>
                                    <option value="Monthly">{{ __('Monthly') }}</option>
                                    <option value="Lump Sum">{{ __('Lump Sum') }}</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_total_installments" class="block text-xs font-bold text-slate-700">Idadi ya Awamu za Kulipa <span class="text-rose-500">*</span></label>
                                <input type="number" min="1" max="100" name="total_installments" id="modal_total_installments" required x-model="installments"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_start_date" class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza Mkopo <span class="text-rose-500">*</span></label>
                                <input type="date" name="start_date" id="modal_start_date" required value="{{ old('start_date', date('Y-m-d')) }}"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_maturity_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho (Maturity Date)</label>
                                <input type="date" name="maturity_date" id="modal_maturity_date" value="{{ old('maturity_date') }}"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>
                        </div>

                        <!-- Live Installment Preview -->
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-[rgb(0,102,254)] flex items-center justify-center text-white shrink-0 shadow-sm">
                                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-[rgb(0,102,254)] uppercase tracking-wide">Makadirio ya Kila Awamu</span>
                                    <div class="text-xs text-slate-600">
                                        <span x-text="installments"></span> Awamu za <span class="font-bold text-slate-900" x-text="frequency"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-black text-[rgb(0,102,254)]">
                                    TZS <span x-text="Number(installmentAmount).toLocaleString()"></span>
                                </div>
                                <span class="text-[10px] text-slate-500 font-medium">kwa kila awamu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Notification Target -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                                <span>3. {{ __('Notification Target') }}</span>
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="both" {{ old('notification_target', 'both') == 'both' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Both (Lender & Borrower)') }}</span>
                                    <span class="block text-[11px] text-slate-500">Mkopeshaji & Mkopaji</span>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="lender_only" {{ old('notification_target') == 'lender_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Lender Only') }}</span>
                                    <span class="block text-[11px] text-slate-500">Kwa ofisi tu</span>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="borrower_only" {{ old('notification_target') == 'borrower_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Borrower Only') }}</span>
                                    <span class="block text-[11px] text-slate-500">Kwa mteja tu</span>
                                </div>
                            </label>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-3xl flex items-center justify-end gap-3">
                <button type="button" @click="showRegisterModal = false"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" form="register-loan-form"
                        class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Sajili Deni & Tengeneza Ratiba</span>
                </button>
            </div>
        </div>
    </div>
    <!-- =================== RECEIVE PAYMENT MODAL =================== -->
    <div
        x-show="showPaymentModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto pt-6 pb-10 px-4"
        @keydown.escape.window="showPaymentModal = false"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
            @click="showPaymentModal = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        ></div>

        <!-- Modal Panel -->
        <div
            class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200/80"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            x-data="loanPaymentModalForm()"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600">
                        <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">{{ __('Receive Installment Payment') }}</h3>
                        <p class="text-[11px] text-slate-500">Rekodi malipo ya awamu na toa risiti ya malipo kiotomatiki</p>
                    </div>
                </div>
                <button type="button" @click="showPaymentModal = false" class="h-8 w-8 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="px-6 py-5 overflow-y-auto max-h-[75vh]">
                <form id="receive-payment-form" method="POST" action="{{ route('loan-payments.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <!-- Select Loan -->
                    <div class="space-y-1.5">
                        <label for="modal_payment_loan_id" class="block text-xs font-bold text-slate-700">Chagua Mkopo wa Mteja <span class="text-rose-500">*</span></label>
                        <select name="custom_loan_id" id="modal_payment_loan_id" x-model="selectedLoanId" required placeholder="Tafuta Mkopo (Namba ya Mkopo, Mkopaji, Salio)..."
                                class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="">-- Tafuta Mkopo (Namba, Mkopaji, Salio) --</option>
                            @foreach($activeLoans as $loan)
                                <option value="{{ $loan->id }}">
                                    {{ $loan->loan_code }} - {{ $loan->borrower->full_name }} (Salio: TZS {{ number_format($loan->remaining_balance) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Loan Balance Banner -->
                    <div x-show="currentLoan" x-cloak class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Mkopaji:</span>
                            <strong class="text-slate-900 font-bold" x-text="currentLoan?.borrower?.full_name"></strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Jumla ya Mkopo:</span>
                            <strong class="text-slate-700 font-bold">TZS <span x-text="Number(currentLoan?.total_payable_amount || 0).toLocaleString()"></span></strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Salio Linalobakia:</span>
                            <strong class="text-emerald-700 text-sm font-black">TZS <span x-text="Number(currentLoan?.remaining_balance || 0).toLocaleString()"></span></strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Payment Amount -->
                        <div class="space-y-1.5">
                            <label for="modal_payment_amount" class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" name="amount" id="modal_payment_amount" required
                                   class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                                   placeholder="Mfano: 300,000">
                        </div>

                        <!-- Payment Date -->
                        <div class="space-y-1.5">
                            <label for="modal_payment_date" class="block text-xs font-bold text-slate-700">Tarehe ya Malipo <span class="text-rose-500">*</span></label>
                            <input type="date" name="payment_date" id="modal_payment_date" value="{{ date('Y-m-d') }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <!-- Payment Method -->
                        <div class="space-y-1.5">
                            <label for="modal_payment_method" class="block text-xs font-bold text-slate-700">Njia ya Malipo <span class="text-rose-500">*</span></label>
                            <select name="payment_method" id="modal_payment_method" required
                                    class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="Cash">Pesa Taslimu (Cash)</option>
                                <option value="Bank Transfer">Benki (Bank Transfer)</option>
                                <option value="Mobile Money">Mtandao wa Simu (M-Pesa, Tigopesa, AirtelMoney)</option>
                                <option value="Cheque">Hundi (Cheque)</option>
                            </select>
                        </div>

                        <!-- Reference Number -->
                        <div class="space-y-1.5">
                            <label for="modal_reference_number" class="block text-xs font-bold text-slate-700">Namba ya Muamala / Kumbukumbu</label>
                            <input type="text" name="reference_number" id="modal_reference_number"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: MP240928.1234">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="space-y-1.5">
                        <label for="modal_notes" class="block text-xs font-bold text-slate-700">Maelezo ya Ziada</label>
                        <textarea name="notes" id="modal_notes" rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                  placeholder="Maelezo kuhusu malipo haya..."></textarea>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-3xl flex items-center justify-end gap-3">
                <button type="button" @click="showPaymentModal = false"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" form="receive-payment-form"
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Malipo &amp; Toa Risiti</span>
                </button>
            </div>
        </div>
    </div>
    <!-- ============================================================= -->

</div>
@endsection

@push('scripts')
<script>
function loanPaymentModalForm() {
    return {
        selectedLoanId: '',
        loans: @json($activeLoans),
        get currentLoan() {
            return this.loans.find(l => l.id == this.selectedLoanId);
        }
    };
}
</script>
@endpush
