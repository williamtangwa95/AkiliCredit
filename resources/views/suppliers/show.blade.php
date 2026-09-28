@extends('layouts.app')

@section('title', "Muuzaji: {$supplier->company}")
@section('header_title', "Wasifu wa Muuzaji: {$supplier->company}")
@section('header_subtitle', "Historia ya ankara, madeni, na malipo ya muuzaji")

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wauzaji</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">
                Hariri Taarifa
            </a>
            <a href="{{ route('supplier-debts.create', ['supplier_id' => $supplier->id]) }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20">
                Ongeza Ankara Mpya
            </a>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3 text-xs">
            <span class="font-bold uppercase tracking-wider text-slate-400">Mawasiliano & Makazi</span>
            <div class="space-y-2">
                <div><span class="text-slate-500">Mwakilishi:</span> <span class="font-semibold text-white">{{ $supplier->name }}</span></div>
                <div><span class="text-slate-500">Simu:</span> <span class="text-slate-200">{{ $supplier->phone }}</span></div>
                <div><span class="text-slate-500">Email:</span> <span class="text-slate-200">{{ $supplier->email ?: '-' }}</span></div>
                <div><span class="text-slate-500">Anwani:</span> <span class="text-slate-200">{{ $supplier->address ?: '-' }}</span></div>
            </div>
        </div>

        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3 text-xs">
            <span class="font-bold uppercase tracking-wider text-slate-400">Fedha & Kodi</span>
            <div class="space-y-2">
                <div><span class="text-slate-500">Akaunti ya Benki:</span> <span class="font-semibold text-white">{{ $supplier->account_number ?: '-' }}</span></div>
                <div><span class="text-slate-500">Namba ya TIN:</span> <span class="text-slate-200">{{ $supplier->tin_number ?: '-' }}</span></div>
                <div><span class="text-slate-500">Hali:</span> <span class="text-emerald-400 font-bold">{{ $supplier->status }}</span></div>
            </div>
        </div>

        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3 text-xs">
            <span class="font-bold uppercase tracking-wider text-cyan-400">Jumla ya Ankara</span>
            <div class="space-y-2">
                <div class="flex justify-between"><span class="text-slate-400">Jumla ya Ankara:</span> <span class="text-white font-bold">TZS {{ number_format($supplier->total_debt) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Kiasi Kilicholipwa:</span> <span class="text-emerald-400 font-bold">TZS {{ number_format($supplier->total_paid) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Salio Linalobakia:</span> <span class="text-xl font-black text-rose-400">TZS {{ number_format($supplier->remaining_debt) }}</span></div>
            </div>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i data-lucide="receipt" class="w-5 h-5 text-cyan-400"></i>
            <span>Ankara za Muuzaji Huyu (Supplier Invoices)</span>
        </h3>

        @if($supplier->debts->isEmpty())
            <div class="py-8 text-center text-slate-500 text-xs">
                Muuzaji huyu hana ankara iliyosajiliwa.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Ankara #</th>
                            <th class="px-5 py-3">Tarehe ya Ankara</th>
                            <th class="px-5 py-3">Ukomo (Deadline)</th>
                            <th class="px-5 py-3 text-right">Kiasi cha Ankara</th>
                            <th class="px-5 py-3 text-right">Salio Lililobaki</th>
                            <th class="px-5 py-3 text-center">Hali</th>
                            <th class="px-5 py-3 text-right">Kitendo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($supplier->debts as $debt)
                            <tr class="hover:bg-slate-800/30">
                                <td class="px-5 py-3.5 font-bold text-white">{{ $debt->invoice_number }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $debt->invoice_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $debt->deadline_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 text-right font-medium text-slate-200">TZS {{ number_format($debt->total_amount) }}</td>
                                <td class="px-5 py-3.5 text-right font-bold text-rose-400">TZS {{ number_format($debt->remaining_amount) }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $debt->urgency_badge_color }}">
                                        {{ $debt->urgency_status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('supplier-debts.show', $debt) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs">
                                        Fungua Ankara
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
