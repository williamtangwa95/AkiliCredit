@extends('layouts.app')

@section('title', __('Supplier Debts'))
@section('header_title', __('Accounts Payable'))
@section('header_subtitle', 'Usimamizi wa ankara za bidhaa, madaraja ya ukomo (Urgency), na malipo')

@section('content')
<div class="space-y-6">
    <!-- Header Stats & Action -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Invoices & Debts') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $debts->total() }} Ankara
            </span>
        </div>
        <a href="{{ route('supplier-debts.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>{{ __('Add New Invoice') }}</span>
        </a>
    </div>

    <!-- Summary Banner -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm">
            <span class="text-xs text-slate-500 font-medium block">{{ __('Total Amount') }}:</span>
            <strong class="text-xl font-black text-slate-900 mt-1 block">TZS {{ number_format($totalDebt) }}</strong>
        </div>
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm">
            <span class="text-xs text-slate-500 font-medium block">{{ __('Amount Paid') }}:</span>
            <strong class="text-xl font-black text-emerald-600 mt-1 block">TZS {{ number_format($totalPaid) }}</strong>
        </div>
        <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm">
            <span class="text-xs text-slate-500 font-medium block">{{ __('Remaining Balance') }}:</span>
            <strong class="text-xl font-black text-rose-600 mt-1 block">TZS {{ number_format($totalRemain) }}</strong>
        </div>
    </div>

    <!-- Filters -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('supplier-debts.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta ankara..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div>
                <select name="supplier_id" placeholder="{{ __('Suppliers') }}: Zote" class="searchable-select w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="">{{ __('Suppliers') }}: Zote</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="urgency" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="">Madaraja ya Ukomo (Yote)</option>
                    <option value="normal" {{ request('urgency') == 'normal' ? 'selected' : '' }}>1. Kawaida (&ge; 50%)</option>
                    <option value="coming" {{ request('urgency') == 'coming' ? 'selected' : '' }}>2. Inakaribia (25% - 50%)</option>
                    <option value="overdue" {{ request('urgency') == 'overdue' ? 'selected' : '' }}>3. Inachelewa (0% - 25%)</option>
                    <option value="critical" {{ request('urgency') == 'critical' ? 'selected' : '' }}>4. Hatari (&le; 0%)</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'supplier_id', 'urgency']))
                    <a href="{{ route('supplier-debts.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium">
                        {{ __('Cancel') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Debts Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Muuza Huduma</th>
                        <th class="px-5 py-3.5">Muda & Tarehe</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Total Amount') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Amount Paid') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Remaining Balance') }}</th>
                        <th class="px-5 py-3.5 text-center">Daraja la Uharaka</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($debts as $debt)
                        @php
                            $urgency = $debt->calculateUrgency();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('supplier-debts.show', $debt) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $debt->supplier->company }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">Ankara: {{ $debt->invoice_number }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">Mwisho: {{ $debt->due_date ? $debt->due_date->format('d/m/Y') : '-' }}</div>
                                <div class="text-[10px] text-slate-400">Ilianza: {{ $debt->received_date ? $debt->received_date->format('d/m/Y') : '-' }}</div>
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($debt->total_cost) }}
                            </td>
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($debt->paid_amount) }}
                            </td>
                            <td class="px-5 py-4 text-right font-black text-rose-600">
                                TZS {{ number_format($debt->remaining_balance) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($debt->isSettled())
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ __('Settled') }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $urgency['badge_class'] }}">
                                        {{ $urgency['label'] }} ({{ $urgency['remaining_days'] }}siku)
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right space-x-1">
                                <a href="{{ route('supplier-debts.show', $debt) }}" class="inline-flex p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 transition-colors" title="{{ __('View') }}">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                @if(!$debt->isSettled())
                                    <a href="{{ route('supplier-payments.create', ['debt_id' => $debt->id]) }}" class="inline-flex p-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors" title="{{ __('Receive Payment') }}">
                                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                                Hakuna ankara za madeni zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($debts->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $debts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
