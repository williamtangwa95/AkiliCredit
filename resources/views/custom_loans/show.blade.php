@extends('layouts.app')

@section('title', "Mkopo #{$loan->loan_code}")
@section('header_title', "Taarifa za Mkopo: {$loan->loan_code}")
@section('header_subtitle', "Ratiba ya awamu, malipo, na vikumbusho kwa ajili ya {$loan->borrower->full_name}")

@section('content')
<div class="space-y-6" x-data="{ showPaymentModal: {{ $errors->any() ? 'true' : 'false' }} }">
    <!-- Back & Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha</span>
        </a>
        <div class="flex flex-wrap items-center gap-3">
            <!-- Download Summary Dropdown (PDF / Word) -->
            <div class="relative" x-data="{ openSummaryMenu: false }" @click.outside="openSummaryMenu = false">
                <button type="button" @click="openSummaryMenu = !openSummaryMenu"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-sm cursor-pointer">
                    <i data-lucide="download" class="w-4 h-4 text-[rgb(0,102,254)]"></i>
                    <span>Pakua Muhtasari</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                </button>
                <div x-show="openSummaryMenu" x-cloak
                     class="absolute right-0 mt-2 w-48 rounded-2xl bg-white border border-slate-200 shadow-xl py-1.5 z-30">
                    <a href="{{ route('custom-loans.summary.pdf', $loan) }}" @click="openSummaryMenu = false"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-rose-600 transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4 text-rose-500"></i>
                        <span>Pakua PDF (.pdf)</span>
                    </a>
                    <a href="{{ route('custom-loans.summary.word', $loan) }}" @click="openSummaryMenu = false"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-[rgb(0,102,254)] transition-colors">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-[rgb(0,102,254)]"></i>
                        <span>Pakua Word (.doc)</span>
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('custom-loans.remind', $loan) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition-all shadow-sm">
                    <i data-lucide="send" class="w-4 h-4 text-amber-600"></i>
                    <span>Tuma SMS ya Ukumbusho</span>
                </button>
            </form>
            @if($loan->remaining_balance > 0)
                <button type="button" @click="showPaymentModal = true; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                    <span>Pokea Malipo ya Awamu</span>
                </button>
            @endif
        </div>
    </div>

    @php
        $computedInterest = max(0, (float) $loan->total_payable_amount - (float) $loan->principal_amount);
        $nextInstallment = $loan->next_pending_installment;
        $progressPct = min(100, max(0, (float) $loan->progress_percentage));
    @endphp

    <!-- Loan Overview Cards (Balanced 3-Column Responsive Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
        <!-- Card 1: Borrower Profile & Collateral -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Taarifa za Mkopaji</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">KYC</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-[rgb(0,102,254)] text-white flex items-center justify-center font-black text-sm uppercase shrink-0 shadow-xs">
                        {{ substr($loan->borrower->full_name, 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <a href="{{ route('borrowers.show', $loan->borrower) }}" class="text-sm font-extrabold text-slate-900 hover:text-[rgb(0,102,254)] block truncate">
                            {{ $loan->borrower->full_name }}
                        </a>
                        @if($loan->borrower->group)
                            <a href="{{ route('groups.show', $loan->borrower->group) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">
                                <i data-lucide="users" class="w-3 h-3"></i>
                                <span>{{ $loan->borrower->group->name }}</span>
                            </a>
                        @else
                            <span class="text-[11px] text-slate-400">{{ $loan->borrower->phone_number }}</span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Simu</span>
                        <span class="font-bold text-slate-800">{{ $loan->borrower->phone_number }}</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Arifa (Target)</span>
                        <span class="font-bold text-slate-800 capitalize">{{ str_replace('_', ' ', $loan->notification_target) }}</span>
                    </div>
                    <div class="col-span-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">NIDA / Kitambulisho</span>
                        <span class="font-mono font-bold text-slate-800 break-all">{{ $loan->borrower->national_id_nin ?: 'Hakuna' }}</span>
                    </div>
                    <div class="col-span-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Anwani ya Makazi</span>
                        <span class="font-semibold text-slate-700">{{ $loan->borrower->physical_address ?: 'Hakuna' }}</span>
                    </div>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-blue-50/60 border border-blue-100 text-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[rgb(0,102,254)] block mb-0.5">Dhamana ya Mkopo</span>
                <span class="font-bold text-slate-800">{{ $loan->collateral_description ?: ($loan->borrower->collateral_description ?: 'Haijawekwa') }}</span>
            </div>
        </div>

        <!-- Card 2: Financial Breakdown & Progress -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Muhtasari wa Fedha</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                        {{ $loan->status }}
                    </span>
                </div>

                <div class="space-y-2.5 text-xs font-medium">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Mkopo Halisi (Principal):</span>
                        <span class="font-bold text-slate-900">TZS {{ number_format($loan->principal_amount) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Riba (Interest - {{ number_format($loan->interest_rate ?? 20, 0) }}%):</span>
                        <span class="font-bold text-slate-900">TZS {{ number_format($computedInterest) }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-slate-500">Ada ya Fomu:</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-slate-900">TZS {{ number_format($loan->application_fee ?? 5000) }}</span>
                            @if($loan->application_fee_paid)
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $loan->application_fee_payment_method ?: 'Cash' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-2.5 border-t border-slate-100">
                        <span class="text-slate-700 font-bold">Jumla Inayotakiwa:</span>
                        <span class="font-black text-slate-900 text-sm">TZS {{ number_format($loan->total_payable_amount) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-700 font-bold">Zilizolipwa:</span>
                        <span class="font-black text-emerald-600 text-sm">TZS {{ number_format($loan->total_paid_amount) }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold mb-1.5">
                        <span class="text-slate-500">Maendeleo ya Malipo</span>
                        <span class="text-[rgb(0,102,254)]">{{ number_format($progressPct, 1) }}%</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[rgb(0,102,254)] to-emerald-500 transition-all" style="width: {{ $progressPct }}%"></div>
                    </div>
                </div>

                <div class="flex justify-between items-center p-3.5 rounded-2xl bg-amber-50 border border-amber-200">
                    <span class="text-amber-800 font-bold text-xs">Baki Inayodaiwa:</span>
                    <span class="font-black text-amber-700 text-base">TZS {{ number_format($loan->remaining_balance) }}</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Installments & Duration -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4 md:col-span-2 xl:col-span-1">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Muda na Mzunguko</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        {{ $loan->installment_frequency }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Idadi ya Awamu</span>
                        <span class="font-extrabold text-slate-900 text-sm">{{ $loan->total_installments }} Awamu</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Kiasi kwa Awamu</span>
                        <span class="font-extrabold text-[rgb(0,102,254)] text-sm">TZS {{ number_format(round($loan->total_payable_amount / max(1, $loan->total_installments))) }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Tarehe ya Kuanza</span>
                        <span class="font-bold text-slate-900">{{ $loan->start_date->format('d M Y') }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-rose-50/60 border border-rose-100">
                        <span class="text-[10px] font-bold text-rose-400 uppercase block">Tarehe ya Mwisho</span>
                        <span class="font-bold text-rose-600">{{ $loan->maturity_date->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            @if($nextInstallment)
                <div class="p-3.5 rounded-2xl bg-slate-900 text-white flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Awamu Inayofuata (#{{ $nextInstallment->installment_number }})</span>
                        <span class="text-xs font-bold">{{ \Carbon\Carbon::parse($nextInstallment->due_date)->format('d M Y') }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-black text-amber-400">TZS {{ number_format($nextInstallment->remaining_amount) }}</span>
                    </div>
                </div>
            @else
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-center gap-2 text-xs font-bold">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                    <span>Awamu Zote Zimekamilika</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Row 2: Guarantor & PDF Documents (Clean 2-Column Strip) -->
    @if($loan->guarantor_name || $loan->loan_application_form_pdf || $loan->guarantor_attachment_pdf)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if($loan->guarantor_name)
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Taarifa za Mdhamini</span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Kikundi Kimoja</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Majina ya Mdhamini</span>
                    <span class="font-bold text-slate-900">{{ $loan->guarantor_name }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Simu</span>
                    <span class="font-bold text-slate-800">{{ $loan->guarantor_phone ?: '-' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Kitambulisho</span>
                    <span class="font-mono font-bold text-slate-800 break-all">{{ $loan->guarantor_id_number ?: '-' }}</span>
                </div>
                @if($loan->guarantor_collateral)
                <div class="sm:col-span-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Dhamana ya Mdhamini</span>
                    <span class="font-semibold text-slate-700">{{ $loan->guarantor_collateral }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($loan->loan_application_form_pdf || $loan->guarantor_attachment_pdf)
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4 {{ !$loan->guarantor_name ? 'lg:col-span-2' : '' }}">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                        <i data-lucide="folder-open" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Nyaraka & Viambatanisho (PDF)</span>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if($loan->loan_application_form_pdf)
                <a href="{{ route('custom-loans.application-form', $loan) }}" target="_blank"
                   class="group flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-blue-50/60 hover:bg-blue-50 border border-blue-200/80 transition-all">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-white border border-blue-200 flex items-center justify-center text-rose-600 font-black text-[10px] shrink-0">PDF</div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">Fomu ya Mkopo</div>
                            <div class="text-[11px] text-slate-500">Yenye passport ya mkopaji</div>
                        </div>
                    </div>
                    <i data-lucide="external-link" class="w-4 h-4 text-[rgb(0,102,254)] shrink-0 group-hover:translate-x-0.5 transition-transform"></i>
                </a>
                @endif
                @if($loan->guarantor_attachment_pdf)
                <a href="{{ route('custom-loans.guarantor-attachment', $loan) }}" target="_blank"
                   class="group flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-amber-50/60 hover:bg-amber-50 border border-amber-200/80 transition-all">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-white border border-amber-200 flex items-center justify-center text-rose-600 font-black text-[10px] shrink-0">PDF</div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">Kiambatanisho cha Mdhamini</div>
                            <div class="text-[11px] text-slate-500">Nyaraka ya mdhamini</div>
                        </div>
                    </div>
                    <i data-lucide="external-link" class="w-4 h-4 text-amber-700 shrink-0 group-hover:translate-x-0.5 transition-transform"></i>
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Section: Installment Schedule Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm space-y-4 p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="calendar" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                <span>Ratiba Kamili ya Awamu (Installment Schedule)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Awamu #</th>
                        <th class="px-5 py-3.5">Tarehe ya Kulipa (Due Date)</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kinachotakiwa</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-right">Baki ya Awamu</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-center">Vikumbusho Vilivyotumwa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($loan->installments as $inst)
                        <tr class="hover:bg-slate-50/70 transition-colors {{ $inst->status === 'Paid' ? 'bg-emerald-50/20' : '' }}">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                Awamu #{{ $inst->installment_number }}
                            </td>
                            <td class="px-5 py-4 font-medium">
                                <span class="{{ $inst->is_overdue && $inst->remaining_amount > 0 ? 'text-rose-600 font-bold' : 'text-slate-800' }}">
                                    {{ $inst->due_date->format('d M Y') }}
                                </span>
                                @if($inst->is_overdue && $inst->remaining_amount > 0)
                                    <span class="block text-[10px] text-rose-500 font-bold">Imepita muda</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($inst->amount_due) }}
                            </td>
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($inst->amount_paid) }}
                            </td>
                            <td class="px-5 py-4 text-right font-black {{ $inst->remaining_amount > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                                TZS {{ number_format($inst->remaining_amount) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($inst->status === 'Paid')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ __('Settled') }}
                                    </span>
                                @elseif($inst->status === 'Overdue')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        {{ __('Overdue') }}
                                    </span>
                                @elseif($inst->status === 'Partially Paid')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ __('Partially Paid') }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        {{ __('Pending') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center text-slate-500">
                                @if($inst->reminder_sent_count > 0)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)]">
                                        {{ $inst->reminder_sent_count }}x Mara
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section: Payments History -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm space-y-4 p-6">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="receipt" class="w-5 h-5 text-emerald-600"></i>
            <span>Historia ya Malipo Yaliyopokelewa</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Namba ya Risiti</th>
                        <th class="px-5 py-3.5">Tarehe ya Malipo</th>
                        <th class="px-5 py-3.5">Njia ya Malipo</th>
                        <th class="px-5 py-3.5">Namba ya Muamala</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-right">Kitendo (Action)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($loan->payments as $payment)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                {{ $payment->receipt_number }}
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $payment->payment_date->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-mono text-slate-600">
                                {{ $payment->reference_number ?: '-' }}
                            </td>
                            <td class="px-5 py-4 text-right font-black text-emerald-600 text-sm">
                                TZS {{ number_format($payment->amount) }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('loan-payments.receipt', $payment) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold transition-colors" title="Pakua Risiti">
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                        <span>Risiti</span>
                                    </a>
                                    <form method="POST" action="{{ route('loan-payments.destroy', $payment) }}" class="inline" onsubmit="return confirm('Je, una uhakika unataka kufuta malipo haya ya TZS {{ number_format($payment->amount) }}? Kiasi hiki kitarejeshwa kwenye deni la mkopo.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors" title="Futa Malipo (Rejesha Deni)">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                Bado hakuna malipo yaliyorekodiwa kwa mkopo huu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($loan->remaining_balance > 0)
        @php
            $todayStr = date('Y-m-d');
            $perInstModal = $loan->total_installments > 0 ? round((float) $loan->total_payable_amount / (int) $loan->total_installments) : 0;
            $scheduleSummaryModal = match ($loan->installment_frequency) {
                'Daily' => "Rejesho kwa siku {$loan->total_installments}, kila siku italipwa TZS " . number_format($perInstModal),
                'Weekly' => "Rejesho kwa wiki {$loan->total_installments}, kila wiki italipwa TZS " . number_format($perInstModal),
                'Bi-Weekly' => "Rejesho kwa awamu {$loan->total_installments}, kila wiki 2 italipwa TZS " . number_format($perInstModal),
                'Monthly' => "Rejesho kwa miezi {$loan->total_installments}, kila mwezi italipwa TZS " . number_format($perInstModal),
                default => "Rejesho kwa awamu {$loan->total_installments}, kila awamu TZS " . number_format($perInstModal),
            };
            $unpaidModal = $loan->installments->where('status', '!=', 'Paid');
            $overdueModal = $unpaidModal->filter(fn($inst) => $inst->due_date->format('Y-m-d') < $todayStr);
            $dueTodayModal = $unpaidModal->filter(fn($inst) => $inst->due_date->format('Y-m-d') === $todayStr);
        @endphp

        <!-- RECEIVE INSTALLMENT PAYMENT POPUP MODAL -->
        <div x-show="showPaymentModal" x-cloak @keydown.escape.window="showPaymentModal = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div @click="showPaymentModal = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

            <div class="relative w-full max-w-lg max-h-[90vh] flex flex-col rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2.5">
                        <div class="h-9 w-9 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Pokea Malipo ya Awamu</h3>
                            <p class="text-[11px] text-slate-500 font-medium">{{ $loan->loan_code }} &bull; {{ $loan->borrower->full_name }}</p>
                        </div>
                    </div>
                    <button type="button" @click="showPaymentModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('loan-payments.store') }}" class="p-6 space-y-4 overflow-y-auto">
                    @csrf
                    <input type="hidden" name="custom_loan_id" value="{{ $loan->id }}">

                    <div class="p-3.5 rounded-2xl bg-blue-50/80 border border-blue-200 text-xs space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Mkopaji:</span>
                            <strong class="text-slate-900 font-bold">{{ $loan->borrower->full_name }}</strong>
                        </div>
                        <div class="px-2.5 py-1.5 rounded-xl bg-white/80 border border-blue-100 text-[11px] font-bold text-[rgb(0,102,254)]">
                            {{ $scheduleSummaryModal }}
                        </div>
                        <div class="pt-1 border-t border-blue-100 space-y-1.5">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 font-medium">Salio Linalobakia:</span>
                                <strong class="text-[rgb(0,102,254)] font-black">TZS {{ number_format($loan->remaining_balance) }}</strong>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 font-medium">
                                    Deni la rejesho lililopita muda
                                    <span class="text-[10px] text-rose-600 font-bold">({{ $overdueModal->count() }} awamu)</span>:
                                </span>
                                <strong class="text-rose-600 font-black">TZS {{ number_format($overdueModal->sum('remaining_amount')) }}</strong>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 font-medium">
                                    Deni la kurejesha leo
                                    <span class="text-[10px] text-amber-700 font-bold">({{ $dueTodayModal->count() }} awamu)</span>:
                                </span>
                                <strong class="text-amber-700 font-black">TZS {{ number_format($dueTodayModal->sum('remaining_amount')) }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) *</label>
                            <input type="text" inputmode="numeric" name="amount" value="{{ old('amount') }}" required placeholder="Mfano: 20,000"
                                   class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-black text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700">Tarehe ya Malipo *</label>
                            <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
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
                            <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Mfano: MPESA-1234"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Maelezo ya Ziada (Hiari)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Maelezo kuhusu malipo haya..."
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="showPaymentModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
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
    @endif
</div>
@endsection
