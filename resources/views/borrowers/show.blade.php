@extends('layouts.app')

@section('title', "Mkopaji: {$borrower->full_name}")
@section('header_title', "Wasifu wa Mkopaji: {$borrower->full_name}")
@section('header_subtitle', "Historia ya mikopo, takwimu za malipo, na anwani")

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('borrowers.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wakopaji</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('borrowers.edit', $borrower) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Hariri Wasifu
            </a>
            <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Sajili Mkopo Mpya</span>
            </a>
        </div>
    </div>

    <!-- Profile Overview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 shadow-sm font-medium text-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-center font-black text-[rgb(0,102,254)] text-base uppercase shadow-sm">
                        {{ substr($borrower->full_name, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $borrower->full_name }}</h3>
                        <span class="text-slate-500">{{ $borrower->phone_number }}</span>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $borrower->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    {{ $borrower->status }}
                </span>
            </div>

            <div class="space-y-2.5">
                <div><span class="text-slate-400 block text-[11px]">NIDA / Kitambulisho:</span> <span class="text-slate-800 font-bold">{{ $borrower->national_id_nin ?: 'Hakuna' }}</span></div>
                <div><span class="text-slate-400 block text-[11px]">Barua Pepe:</span> <span class="text-slate-700">{{ $borrower->email ?: 'Hakuna' }}</span></div>
                <div><span class="text-slate-400 block text-[11px]">Anwani:</span> <span class="text-slate-700">{{ $borrower->physical_address ?: 'Hakuna' }}</span></div>
                <div><span class="text-slate-400 block text-[11px]">Mdhamini:</span> <span class="text-slate-800 font-bold">{{ $borrower->guarantor_name ?: '-' }} ({{ $borrower->guarantor_phone ?: '-' }})</span></div>
            </div>
        </div>

        <!-- Financial Stats -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-3 shadow-sm font-medium text-xs">
            <div class="border-b border-slate-100 pb-3">
                <span class="font-bold uppercase tracking-wider text-slate-400">Takwimu za Mikopo</span>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Jumla ya Mikopo:</span> <strong class="text-slate-900 text-sm font-bold">{{ $borrower->loans->count() }} Mikopo</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Jumla ya Fedha Alizokopa:</span> <strong class="text-slate-900 font-bold">TZS {{ number_format($borrower->loans->sum('total_payable_amount')) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Kiasi Kilicholipwa:</span> <strong class="text-emerald-600 font-bold">TZS {{ number_format($borrower->loans->sum('total_paid_amount')) }}</strong></div>
            <div class="flex justify-between p-3 rounded-2xl bg-amber-50 border border-amber-200"><span class="text-amber-800 font-bold">Salio Linalodaiwa:</span> <strong class="text-amber-700 text-base font-black">TZS {{ number_format($borrower->loans->sum('remaining_balance')) }}</strong></div>
        </div>

        <!-- Notes -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-3 shadow-sm font-medium text-xs flex flex-col justify-between">
            <div class="space-y-2">
                <div class="border-b border-slate-100 pb-3">
                    <span class="font-bold uppercase tracking-wider text-slate-400">Maelezo ya Ziada</span>
                </div>
                <p class="text-slate-700 leading-relaxed">{{ $borrower->notes ?: 'Hakuna maelezo yoyote yaliyowekwa kwa mkopaji huyu.' }}</p>
            </div>
            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                Alisajiliwa: {{ $borrower->created_at->format('d M Y') }}
            </div>
        </div>
    </div>

    <!-- Loans History Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm space-y-4 p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="hand-coins" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                <span>Historia ya Mikopo ya Mteja Huyu</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Namba ya Mkopo</th>
                        <th class="px-5 py-3.5">Muda & Awamu</th>
                        <th class="px-5 py-3.5 text-right">Kiasi</th>
                        <th class="px-5 py-3.5 text-right">Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-right">Salio</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrower->loans as $loan)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $loan->loan_code }}
                                </a>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $loan->total_installments }} Awamu ({{ $loan->installment_frequency }})</td>
                            <td class="px-5 py-4 text-right font-bold text-slate-900">TZS {{ number_format($loan->total_payable_amount) }}</td>
                            <td class="px-5 py-4 text-right font-bold text-emerald-600">TZS {{ number_format($loan->total_paid_amount) }}</td>
                            <td class="px-5 py-4 text-right font-black text-amber-700">TZS {{ number_format($loan->remaining_balance) }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                                    {{ $loan->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="inline-flex p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold text-xs transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                Bado hakuna mikopo iliyorekodiwa kwa mteja huyu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
