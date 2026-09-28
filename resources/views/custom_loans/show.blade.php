@extends('layouts.app')

@section('title', "Mkopo #{$loan->loan_code}")
@section('header_title', "Taarifa za Mkopo: {$loan->loan_code}")
@section('header_subtitle', "Ratiba ya awamu, malipo, na vikumbusho kwa ajili ya {$loan->borrower->full_name}")

@section('content')
<div class="space-y-6">
    <!-- Back & Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha</span>
        </a>
        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('custom-loans.remind', $loan) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs font-semibold transition-all">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Tuma SMS ya Ukumbusho Sasa</span>
                </button>
            </form>
            @if($loan->remaining_balance > 0)
                <a href="{{ route('loan-payments.create', ['loan_id' => $loan->id]) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Pokea Malipo ya Awamu</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Loan Overview Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Card 1: Borrower Profile -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Taarifa za Mkopaji</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">KYC</span>
            </div>
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-500 block">Jina Kamili:</span>
                    <a href="{{ route('borrowers.show', $loan->borrower) }}" class="text-sm font-bold text-white hover:text-cyan-400">
                        {{ $loan->borrower->full_name }}
                    </a>
                </div>
                <div>
                    <span class="text-slate-500 block">Nambari ya Simu:</span>
                    <span class="text-slate-200 font-semibold">{{ $loan->borrower->phone_number }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">NIDA / Kitambulisho:</span>
                    <span class="text-slate-200">{{ $loan->borrower->national_id_nin ?: 'Hakuna' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Anwani ya Makazi:</span>
                    <span class="text-slate-200">{{ $loan->borrower->physical_address ?: 'Hakuna' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Mdhamini (Guarantor):</span>
                    <span class="text-slate-200">{{ $loan->borrower->guarantor_name ?: '-' }} ({{ $loan->borrower->guarantor_phone ?: '-' }})</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Loan Terms -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Vipimo vya Mkopo</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30' }}">
                    {{ $loan->status }}
                </span>
            </div>
            <div class="space-y-3 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Kiasi Kilichokopeshwa:</span>
                    <span class="text-slate-200 font-semibold">TZS {{ number_format($loan->principal_amount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Jumla ya Kulipa:</span>
                    <span class="text-white font-bold">TZS {{ number_format($loan->total_payable_amount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Tarehe ya Kuanza:</span>
                    <span class="text-slate-200">{{ $loan->start_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Mwisho wa Deni:</span>
                    <span class="text-amber-300 font-bold">{{ $loan->maturity_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Mpangilio:</span>
                    <span class="text-slate-200">{{ $loan->total_installments }} Awamu ({{ $loan->installment_frequency }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Walengwa wa Arifa:</span>
                    <span class="text-cyan-400 font-semibold">
                        {{ match($loan->notification_target) {
                            'lender_only' => 'Lender Pekee',
                            'borrower_only' => 'Mkopaji Pekee',
                            'both' => 'Wote Wawili (Both)',
                            default => $loan->notification_target
                        } }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 3: Financial Progress Bar -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Maendeleo ya Ulipaji</span>
                    <span class="text-xs font-extrabold text-cyan-400">{{ $loan->progress_percentage }}%</span>
                </div>
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-400">Kiasi Kilicholipwa:</span>
                        <span class="text-emerald-400 font-bold">TZS {{ number_format($loan->total_paid_amount) }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-400">Salio Linalobakia:</span>
                        <span class="text-2xl font-black text-amber-300">TZS {{ number_format($loan->remaining_balance) }}</span>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="space-y-2">
                <div class="w-full h-3 bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-500 to-emerald-500 rounded-full transition-all duration-500"
                         style="width: {{ $loan->progress_percentage }}%"></div>
                </div>
                <div class="text-[11px] text-slate-500 text-center">
                    {{ $loan->status === 'Completed' ? 'Deni hili limelipwa kikamilifu.' : 'Malipo yanaendelea kulingana na ratiba.' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Installment Schedule Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="calendar-range" class="w-5 h-5 text-amber-400"></i>
                    <span>Ratiba ya Awamu za Malipo (Installment Schedule)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Uchanganuzi wa kila awamu, tarehe ya mwisho, na hali ya ulipaji</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                    <tr>
                        <th class="px-5 py-3">Awamu</th>
                        <th class="px-5 py-3">Tarehe ya Malipo (Due Date)</th>
                        <th class="px-5 py-3 text-right">Kiasi Kinachotakiwa</th>
                        <th class="px-5 py-3 text-right">Kiasi Kilicholipwa</th>
                        <th class="px-5 py-3 text-right">Salio la Awamu</th>
                        <th class="px-5 py-3 text-center">Hali</th>
                        <th class="px-5 py-3 text-center">Ukumbusho wa SMS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($loan->installments as $installment)
                        <tr class="hover:bg-slate-800/30 transition-colors {{ $installment->status === 'Paid' ? 'bg-emerald-500/5' : '' }}">
                            <td class="px-5 py-3.5 font-bold text-white">
                                Awamu #{{ $installment->installment_number }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-200">{{ $installment->due_date->format('d M Y') }}</div>
                                <div class="text-[10px] {{ $installment->is_overdue ? 'text-rose-400 font-bold' : 'text-slate-500' }}">
                                    @if($installment->status === 'Paid')
                                        Imekamilika
                                    @elseif($installment->days_until_due < 0)
                                        Imechelewa siku {{ abs($installment->days_until_due) }}
                                    @elseif($installment->days_until_due == 0)
                                        Inatakiwa kulipwa leo!
                                    @else
                                        Zimebaki siku {{ $installment->days_until_due }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right font-medium text-slate-200">
                                TZS {{ number_format($installment->amount_due) }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-emerald-400 font-semibold">
                                TZS {{ number_format($installment->amount_paid) }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-amber-300">
                                TZS {{ number_format($installment->remaining_amount) }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if($installment->status === 'Paid')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Imelipwa</span>
                                @elseif($installment->status === 'Partial')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/10 text-blue-400 border border-blue-500/30">Kiasi</span>
                                @elseif($installment->is_overdue)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/30">Imechelewa</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-300 border border-slate-700">Inasubiri</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center text-[11px] text-slate-400">
                                @if($installment->last_reminder_sent_at)
                                    <span class="text-cyan-400">Ilitumwa {{ $installment->last_reminder_sent_at->format('d/m H:i') }}</span>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment History Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="receipt-text" class="w-5 h-5 text-emerald-400"></i>
                <span>Historia ya Malipo Yaliyofanyika (Payment Receipts Log)</span>
            </h3>
        </div>

        @if($loan->payments->isEmpty())
            <div class="py-8 text-center text-slate-500 text-xs">
                Bado hakuna malipo yaliyorekodiwa kwa mkopo huu.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Namba ya Risiti</th>
                            <th class="px-5 py-3">Tarehe</th>
                            <th class="px-5 py-3">Njia ya Malipo</th>
                            <th class="px-5 py-3 text-right">Kiasi Kilicholipwa</th>
                            <th class="px-5 py-3">Maelezo</th>
                            <th class="px-5 py-3 text-right">Risiti ya PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($loan->payments as $payment)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-white">{{ $payment->receipt_number }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $payment->payment_method }} {{ $payment->reference_number ? "({$payment->reference_number})" : '' }}</td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-emerald-400">TZS {{ number_format($payment->amount) }}</td>
                                <td class="px-5 py-3.5 text-slate-400">{{ $payment->notes ?: '-' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('loan-payments.receipt', $payment) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-cyan-400 text-xs font-medium">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                        <span>Pakua PDF</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
