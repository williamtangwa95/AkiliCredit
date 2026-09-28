@extends('layouts.app')

@section('title', __('Loan Debts'))
@section('header_title', __('Custom Lending'))
@section('header_subtitle', __('Usimamizi wa mikopo, ratiba za awamu, na ukusanyaji'))

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Loan Debts') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $loans->total() }} {{ __('Loans') }}
            </span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('custom-loans.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>{{ __('Register Loan') }}</span>
            </a>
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
                    @php
                        $paidPct = $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 1) : 0;
                    @endphp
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
                    @php
                        $remainPct = $totalAmount > 0 ? round(($remainingBalance / $totalAmount) * 100, 1) : 0;
                    @endphp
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
</div>
@endsection
