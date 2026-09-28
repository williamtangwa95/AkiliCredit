@extends('layouts.app')

@section('title', 'Ripoti za PDF')
@section('header_title', 'Ripoti za Kifedha (PDF Reports & Statements)')
@section('header_subtitle', 'Pakua ripoti rasmi za madeni ya wauzaji na mikopo ya wateja')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
    <!-- Card 1: Supplier Debt Reports -->
    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
            <div class="h-12 w-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400">
                <i data-lucide="receipt" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-white">Ripoti ya Madeni ya Wauzaji</h3>
                <p class="text-xs text-slate-400">Pakua ripoti ya ankara, malipo, na madeni ya wauzaji</p>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.supplier.pdf') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-slate-300">Aina ya Kipindi <span class="text-rose-400">*</span></label>
                <select name="report_type" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    <option value="daily">Ripoti ya Siku (Daily Report)</option>
                    <option value="weekly">Ripoti ya Wiki (Weekly Report)</option>
                    <option value="monthly" selected>Ripoti ya Mwezi (Monthly Report)</option>
                    <option value="yearly">Ripoti ya Mwaka (Yearly Report)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-slate-300">Muuzaji Mahsusi</label>
                <select name="supplier_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    <option value="all">Wauzaji Wote (All Suppliers)</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->company }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Kuanzia Tarehe</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-01') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Mpaka Tarehe</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 font-semibold text-xs text-white shadow-lg shadow-cyan-500/25 flex items-center justify-center gap-2 transition-all">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Tengeneza & Pakua PDF</span>
            </button>
        </form>
    </div>

    <!-- Card 2: Custom Lending Reports -->
    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
            <div class="h-12 w-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                <i data-lucide="hand-coins" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-white">Ripoti ya Mikopo ya Wateja</h3>
                <p class="text-xs text-slate-400">Pakua taarifa kamili ya mikopo, makusanyo, na madeni ya wateja</p>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.lending.pdf') }}" class="space-y-4">
            @csrf

            <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800 text-xs text-slate-400 space-y-2">
                <div class="flex items-center gap-2 text-slate-200 font-semibold">
                    <i data-lucide="info" class="w-4 h-4 text-amber-400"></i>
                    <span>Ripoti Inayojumuisha:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-slate-400 pl-1">
                    <li>Orodha ya wakopaji na mikopo yote</li>
                    <li>Jumla iliyokopeshwa, iliyokusanywa, na salio</li>
                    <li>Uchanganuzi wa awamu na hali ya mikopo</li>
                </ul>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 font-semibold text-xs text-white shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Pakua Ripoti ya Mikopo (PDF)</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
