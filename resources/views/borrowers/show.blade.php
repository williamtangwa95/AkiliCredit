@extends('layouts.app')

@section('title', "Mkopaji: {$borrower->full_name}")
@section('header_title', "Wasifu wa Mkopaji: {$borrower->full_name}")
@section('header_subtitle', "Historia ya mikopo, ulipaji, na mawasiliano")

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('borrowers.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wakopaji</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('borrowers.edit', $borrower) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">
                Hariri Taarifa
            </a>
            <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-semibold shadow-lg shadow-amber-500/20">
                Toa Mkopo Mpya
            </a>
        </div>
    </div>

    <!-- Borrower Overview Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Mawasiliano & Makazi</span>
            <div class="space-y-2 text-xs">
                <div><span class="text-slate-500">Simu:</span> <span class="font-semibold text-white">{{ $borrower->phone_number }}</span></div>
                <div><span class="text-slate-500">Email:</span> <span class="text-slate-200">{{ $borrower->email ?: '-' }}</span></div>
                <div><span class="text-slate-500">NIDA:</span> <span class="text-slate-200">{{ $borrower->national_id_nin ?: '-' }}</span></div>
                <div><span class="text-slate-500">Anwani:</span> <span class="text-slate-200">{{ $borrower->physical_address ?: '-' }}</span></div>
            </div>
        </div>

        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Mdhamini & Vidokezo</span>
            <div class="space-y-2 text-xs">
                <div><span class="text-slate-500">Jina la Mdhamini:</span> <span class="font-semibold text-white">{{ $borrower->guarantor_name ?: '-' }}</span></div>
                <div><span class="text-slate-500">Simu ya Mdhamini:</span> <span class="text-slate-200">{{ $borrower->guarantor_phone ?: '-' }}</span></div>
                <div><span class="text-slate-500">Hali:</span> <span class="text-emerald-400 font-bold">{{ $borrower->status }}</span></div>
                <div><span class="text-slate-500">Maelezo:</span> <span class="text-slate-300">{{ $borrower->notes ?: '-' }}</span></div>
            </div>
        </div>

        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Jumla ya Fedha</span>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-slate-400">Jumla ya Mikopo:</span> <span class="text-white font-bold">TZS {{ number_format($borrower->total_borrowed) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Zilizolipwa:</span> <span class="text-emerald-400 font-bold">TZS {{ number_format($borrower->total_paid) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Salio Linalodaiwa:</span> <span class="text-xl font-black text-amber-300">TZS {{ number_format($borrower->remaining_balance) }}</span></div>
            </div>
        </div>
    </div>

    <!-- Borrower's Loans Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i data-lucide="hand-coins" class="w-5 h-5 text-amber-400"></i>
            <span>Mikopo ya Mkopaji Huyu (Loan History)</span>
        </h3>

        @if($borrower->loans->isEmpty())
            <div class="py-8 text-center text-slate-500 text-xs">
                Mkopaji huyu hana mkopo wowote kwa sasa.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Nambari</th>
                            <th class="px-5 py-3">Muda</th>
                            <th class="px-5 py-3 text-right">Kiasi cha Mkopo</th>
                            <th class="px-5 py-3 text-right">Kilicholipwa</th>
                            <th class="px-5 py-3 text-right">Salio</th>
                            <th class="px-5 py-3 text-center">Hali</th>
                            <th class="px-5 py-3 text-right">Kitendo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($borrower->loans as $loan)
                            <tr class="hover:bg-slate-800/30">
                                <td class="px-5 py-3.5 font-bold text-white">{{ $loan->loan_code }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $loan->start_date->format('d/m/Y') }} - {{ $loan->maturity_date->format('d/m/Y') }} ({{ $loan->total_installments }} Awamu)</td>
                                <td class="px-5 py-3.5 text-right font-medium text-slate-200">TZS {{ number_format($loan->total_payable_amount) }}</td>
                                <td class="px-5 py-3.5 text-right text-emerald-400 font-semibold">TZS {{ number_format($loan->total_paid_amount) }}</td>
                                <td class="px-5 py-3.5 text-right font-bold text-amber-300">TZS {{ number_format($loan->remaining_balance) }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30' }}">
                                        {{ $loan->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('custom-loans.show', $loan) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs">
                                        Ratiba & Malipo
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
