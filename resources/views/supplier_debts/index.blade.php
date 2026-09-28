@extends('layouts.app')

@section('title', 'Madeni ya Wauzaji')
@section('header_title', 'Madeni ya Wauzaji (Accounts Payable)')
@section('header_subtitle', 'Usimamizi wa ankara za bidhaa, madaraja ya ukomo (Urgency), na malipo')

@section('content')
<div class="space-y-6">
    <!-- Header Stats & Action -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-white">Ankara & Madeni ya Wauzaji</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                {{ $debts->total() }} Ankara
            </span>
        </div>
        <a href="{{ route('supplier-debts.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Ongeza Ankara Mpya</span>
        </a>
    </div>

    <!-- Summary Banner -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
            <span class="text-xs text-slate-400 block">Jumla ya Madeni Yote:</span>
            <strong class="text-lg font-extrabold text-white mt-1 block">TZS {{ number_format($totalDebt) }}</strong>
        </div>
        <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
            <span class="text-xs text-slate-400 block">Jumla Iliyolipwa:</span>
            <strong class="text-lg font-extrabold text-emerald-400 mt-1 block">TZS {{ number_format($totalPaid) }}</strong>
        </div>
        <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
            <span class="text-xs text-slate-400 block">Salio Linalobakia (Tunayodaiwa):</span>
            <strong class="text-lg font-extrabold text-rose-400 mt-1 block">TZS {{ number_format($totalRemain) }}</strong>
        </div>
    </div>

    <!-- Filters -->
    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
        <form method="GET" action="{{ route('supplier-debts.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-500 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta ankara..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500">
            </div>

            <div>
                <select name="supplier_id" class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-cyan-500">
                    <option value="">Wauzaji Wote</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-cyan-500">
                    <option value="">Hali ya Ankara</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Inayodaiwa (Unpaid)</option>
                    <option value="settled" {{ request('status') == 'settled' ? 'selected' : '' }}>Imelipwa Yote (Settled)</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Chuja</button>
                @if(request()->hasAny(['search', 'supplier_id', 'status']))
                    <a href="{{ route('supplier-debts.index') }}" class="px-3 py-2 rounded-xl bg-slate-950 text-slate-400 hover:text-white border border-slate-800 text-xs flex items-center justify-center">Safisha</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Debts Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                    <tr>
                        <th class="px-5 py-3.5">Ankara (Invoice#)</th>
                        <th class="px-5 py-3.5">Muuzaji</th>
                        <th class="px-5 py-3.5">Tarehe & Ukomo</th>
                        <th class="px-5 py-3.5 text-right">Jumla ya Ankara</th>
                        <th class="px-5 py-3.5 text-right">Salio Lililobakia</th>
                        <th class="px-5 py-3.5 text-center">Daraja la Ukomo</th>
                        <th class="px-5 py-3.5 text-right">Kitendo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($debts as $debt)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-4 font-bold text-white">
                                <a href="{{ route('supplier-debts.show', $debt) }}" class="text-cyan-400 hover:underline">
                                    {{ $debt->invoice_number }}
                                </a>
                                <div class="text-[10px] text-slate-500 font-normal truncate max-w-[180px]">{{ $debt->description ?: 'Bila maelezo' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('suppliers.show', $debt->supplier) }}" class="font-semibold text-slate-200 hover:text-white">
                                    {{ $debt->supplier->company }}
                                </a>
                                <div class="text-[10px] text-slate-500">{{ $debt->supplier->phone }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div>Kuanzia: {{ $debt->invoice_date->format('d/m/Y') }}</div>
                                <div class="text-[11px] text-slate-400 font-semibold">Ukomo: {{ $debt->deadline_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-5 py-4 text-right font-medium text-slate-200">
                                TZS {{ number_format($debt->total_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right font-bold text-rose-400">
                                TZS {{ number_format($debt->remaining_amount) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $debt->urgency_badge_color }}">
                                    {{ $debt->urgency_status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('supplier-debts.show', $debt) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[11px]">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Tazama</span>
                                </a>
                                @if($debt->remaining_amount > 0)
                                    <a href="{{ route('supplier-payments.create', ['debt_id' => $debt->id]) }}" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[11px]">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        <span>Lipa</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                Hakuna rekodi za ankara zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($debts->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                {{ $debts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
