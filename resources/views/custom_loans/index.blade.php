@extends('layouts.app')

@section('title', 'Orodha ya Mikopo ya Wateja')
@section('header_title', 'Madeni ya Mikopo (Custom Lending)')
@section('header_subtitle', 'Usimamizi wa mikopo, ratiba za awamu, na ukusanyaji')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-white">Orodha ya Mikopo Yote</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                {{ $loans->total() }} Jumla
            </span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('custom-loans.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Sajili Mkopo Mpya</span>
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
        <form method="GET" action="{{ route('custom-loans.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-500 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta kwa nambari ya mkopo, jina la mkopaji..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-amber-500">
                    <option value="">Hali zote (All Status)</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Imemalizika (Completed)</option>
                    <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>Imechelewa (Overdue)</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition-colors">
                    Chuja
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('custom-loans.index') }}" class="px-3 py-2 rounded-xl bg-slate-950 text-slate-400 hover:text-white border border-slate-800 text-xs flex items-center justify-center">
                        Safisha
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Loans Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                    <tr>
                        <th class="px-5 py-3.5">Namba ya Mkopo</th>
                        <th class="px-5 py-3.5">Mkopaji</th>
                        <th class="px-5 py-3.5">Muda & Awamu</th>
                        <th class="px-5 py-3.5 text-right">Kiasi cha Mkopo</th>
                        <th class="px-5 py-3.5 text-right">Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-right">Salio Linalodaiwa</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-center">Arifa</th>
                        <th class="px-5 py-3.5 text-right">Kitendo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-4 font-bold text-white">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="text-amber-400 hover:underline">
                                    {{ $loan->loan_code }}
                                </a>
                                <div class="text-[10px] text-slate-500 font-normal">Kuanzia: {{ $loan->start_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-white">{{ $loan->borrower->full_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $loan->borrower->phone_number }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div>{{ $loan->total_installments }} Awamu ({{ $loan->installment_frequency }})</div>
                                <div class="text-[11px] text-slate-400">Mwisho: {{ $loan->maturity_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-4 text-right font-medium text-slate-200">
                                TZS {{ number_format($loan->total_payable_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right text-emerald-400 font-semibold">
                                TZS {{ number_format($loan->total_paid_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right font-extrabold text-amber-300">
                                TZS {{ number_format($loan->remaining_balance) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($loan->status === 'Completed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Imemalizika</span>
                                @elseif($loan->status === 'Overdue')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/30">Imechelewa</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">Inaendelea</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ match($loan->notification_target) {
                                        'lender_only' => 'Lender Pekee',
                                        'borrower_only' => 'Mkopaji Pekee',
                                        'both' => 'Wote Wawili',
                                        default => $loan->notification_target
                                    } }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('custom-loans.show', $loan) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[11px] font-medium">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Ratiba</span>
                                </a>
                                <a href="{{ route('loan-payments.create', ['loan_id' => $loan->id]) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[11px] font-medium">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Lipa</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500">
                                Hakuna rekodi za mikopo zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($loans->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                {{ $loans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
