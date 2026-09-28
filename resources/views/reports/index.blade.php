@extends('layouts.app')

@section('title', __('PDF Reports'))
@section('header_title', __('PDF Reports'))
@section('header_subtitle', 'Pakua ripoti rasmi za madeni ya wauzaji na mikopo ya wateja')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
    <!-- Card 1: Supplier Debt Reports -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-center text-[rgb(0,102,254)] shadow-sm">
                <i data-lucide="receipt" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Ripoti ya Madeni ya Wauzaji</h3>
                <p class="text-xs text-slate-500 font-medium">Pakua ripoti ya ankara, malipo, na madeni ya wauzaji</p>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.supplier.pdf') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Aina ya Kipindi <span class="text-rose-500">*</span></label>
                <select name="report_type" required class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="daily">Ripoti ya Siku (Daily Report)</option>
                    <option value="weekly">Ripoti ya Wiki (Weekly Report)</option>
                    <option value="monthly" selected>Ripoti ya Mwezi (Monthly Report)</option>
                    <option value="yearly">Ripoti ya Mwaka (Yearly Report)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Muuzaji Mahsusi</label>
                <select name="supplier_id" placeholder="Wauzaji Wote (All Suppliers)" class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="all">Wauzaji Wote (All Suppliers)</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->company }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Kuanzia Tarehe</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-01') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Mpaka Tarehe</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-xs text-white shadow-brand flex items-center justify-center gap-2 transition-all">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Tengeneza & Pakua PDF</span>
            </button>
        </form>
    </div>

    <!-- Card 2: Custom Lending Reports -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <div class="h-12 w-12 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 shadow-sm">
                <i data-lucide="hand-coins" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Ripoti ya Mikopo & Wateja</h3>
                <p class="text-xs text-slate-500 font-medium">Pakua orodha ya mikopo, awamu zilizolipwa, na salio</p>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.lending.pdf') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Hali ya Mikopo</label>
                <select name="status" class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="all">Mikopo Yote (All Loans)</option>
                    <option value="Active">Mikopo Hai Tu (Active Only)</option>
                    <option value="Overdue">Mikopo Iliyochelewa (Overdue)</option>
                    <option value="Completed">Mikopo Iliyomalizika (Settled)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Kuanzia Tarehe</label>
                    <input type="date" name="start_date" value="{{ date('Y-01-01') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Mpaka Tarehe</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-700 font-bold text-xs text-white shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 transition-all mt-4">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Tengeneza & Pakua Ripoti ya Mikopo (PDF)</span>
            </button>
        </form>
    </div>
</div>
@endsection
