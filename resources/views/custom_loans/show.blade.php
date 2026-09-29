@extends('layouts.app')

@section('title', "Mkopo #{$loan->loan_code}")
@section('header_title', "Taarifa za Mkopo: {$loan->loan_code}")
@section('header_subtitle', "Ratiba ya awamu, malipo, na vikumbusho kwa ajili ya {$loan->borrower->full_name}")

@section('content')
<div class="space-y-6">
    <!-- Back & Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha</span>
        </a>
        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('custom-loans.remind', $loan) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition-all shadow-sm">
                    <i data-lucide="send" class="w-4 h-4 text-amber-600"></i>
                    <span>Tuma SMS ya Ukumbusho</span>
                </button>
            </form>
            @if($loan->remaining_balance > 0)
                <a href="{{ route('loan-payments.create', ['loan_id' => $loan->id]) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Pokea Malipo ya Awamu</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Loan Overview Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Card 1: Borrower Profile -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Taarifa za Mkopaji</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">KYC</span>
            </div>
            <div class="space-y-3 text-xs font-medium">
                <div>
                    <span class="text-slate-400 block text-[11px]">Jina Kamili:</span>
                    <a href="{{ route('borrowers.show', $loan->borrower) }}" class="text-sm font-bold text-slate-900 hover:text-[rgb(0,102,254)]">
                        {{ $loan->borrower->full_name }}
                    </a>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Nambari ya Simu:</span>
                    <span class="text-slate-800 font-bold">{{ $loan->borrower->phone_number }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">NIDA / Kitambulisho:</span>
                    <span class="text-slate-700">{{ $loan->borrower->national_id_nin ?: 'Hakuna' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Anwani ya Makazi:</span>
                    <span class="text-slate-700">{{ $loan->borrower->physical_address ?: 'Hakuna' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Mlaji wa Arifa (Target):</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                        {{ $loan->notification_target }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 2: Financial Breakdown -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Muhtasari wa Fedha</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                    {{ $loan->status }}
                </span>
            </div>
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between">
                    <span class="text-slate-500">Mkopo Halisi (Principal):</span>
                    <span class="font-bold text-slate-900">TZS {{ number_format($loan->principal_amount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Riba (Interest):</span>
                    <span class="font-bold text-slate-900">TZS {{ number_format($loan->interest_amount) }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-slate-100">
                    <span class="text-slate-700 font-bold">Jumla Inayotakiwa:</span>
                    <span class="font-black text-slate-900 text-sm">TZS {{ number_format($loan->total_payable_amount) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-emerald-700 font-bold">Zilizolipwa:</span>
                    <span class="font-black text-emerald-600 text-sm">TZS {{ number_format($loan->total_paid_amount) }}</span>
                </div>
                <div class="flex justify-between p-3 rounded-2xl bg-amber-50 border border-amber-200">
                    <span class="text-amber-800 font-bold">Baki Inayodaiwa:</span>
                    <span class="font-black text-amber-700 text-base">TZS {{ number_format($loan->remaining_balance) }}</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Installments & Duration -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Muda na Mzunguko</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    {{ $loan->installment_frequency }}
                </span>
            </div>
            <div class="space-y-3 text-xs font-medium">
                <div class="flex justify-between">
                    <span class="text-slate-500">Idadi ya Awamu:</span>
                    <span class="font-bold text-slate-900">{{ $loan->total_installments }} Awamu</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tarehe ya Kuanza:</span>
                    <span class="font-bold text-slate-900">{{ $loan->start_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tarehe ya Mwisho (Maturity):</span>
                    <span class="font-bold text-rose-600">{{ $loan->maturity_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kiasi cha Kila Awamu:</span>
                    <span class="font-bold text-slate-900">TZS {{ number_format(round($loan->total_payable_amount / max(1, $loan->total_installments))) }}</span>
                </div>
                @if($loan->notes)
                    <div class="pt-2 border-t border-slate-100 text-slate-500">
                        <span class="block text-[11px] font-bold text-slate-400">Maelezo:</span>
                        {{ $loan->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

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
                                <span class="{{ $inst->due_date->isPast() && $inst->remaining_amount > 0 ? 'text-rose-600 font-bold' : 'text-slate-800' }}">
                                    {{ $inst->due_date->format('d M Y') }}
                                </span>
                                @if($inst->due_date->isPast() && $inst->remaining_amount > 0)
                                    <span class="block text-[10px] text-rose-500 font-bold">Imepita muda</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($inst->amount) }}
                            </td>
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($inst->paid_amount) }}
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
</div>
@endsection
