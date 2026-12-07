@extends('layouts.app')

@section('title', __('PDF Reports'))
@section('header_title', __('PDF Reports'))
@section('header_subtitle', 'Chagua vigezo vya ripoti kuona jedwali kamili chini na kupakua PDF rasmi')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- TOP REPORT FILTER CARDS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Card 1: Creditors / Supplier Debt Reports --}}
        <div id="supplier-card"
            onclick="if (activeReportType !== 'supplier') fetchPreview('supplier', false)"
            class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-5 transition-all duration-200 cursor-pointer">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-center text-[rgb(0,102,254)] shadow-sm shrink-0">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Ripoti ya Madeni ya Wadai (Creditors)</h3>
                        <p class="text-xs text-slate-500 font-medium">Ankara, malipo yaliyofanyika, na salio la wadai</p>
                    </div>
                </div>
                <span id="supplier-active-badge" class="hidden shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-[rgb(0,102,254)]"></span>
                    Inaonyeshwa
                </span>
            </div>

            <form id="supplier-form" method="POST" action="{{ route('reports.supplier.pdf') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Aina ya Kipindi <span class="text-rose-500">*</span></label>
                        <select name="report_type" id="supplier_report_type" required class="no-search w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="daily">Ripoti ya Siku (Daily)</option>
                            <option value="weekly">Ripoti ya Wiki (Weekly)</option>
                            <option value="monthly" selected>Ripoti ya Mwezi (Monthly)</option>
                            <option value="yearly">Ripoti ya Mwaka (Yearly)</option>
                            <option value="custom">Muda Maalum (Custom)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Mdai Mahsusi (Creditor)</label>
                        <select name="supplier_id" class="searchable-select w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="all">Wadai Wote (All Creditors)</option>
                            @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->company }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kuanzia Tarehe</label>
                        <input type="date" name="start_date" id="supplier_start_date" value="{{ date('Y-m-01') }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Mpaka Tarehe</label>
                        <input type="date" name="end_date" id="supplier_end_date" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" id="supplier-preview-btn"
                        onclick="event.stopPropagation(); fetchPreview('supplier', true)"
                        class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-xs text-slate-700 border border-slate-200 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="table-2" class="w-4 h-4"></i>
                        <span>Onyesha Jedwali</span>
                    </button>
                    <button type="submit" onclick="event.stopPropagation()"
                        class="w-full py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-xs text-white shadow-brand flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Pakua PDF</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Lending, Groups & Borrowers Reports --}}
        <div id="lending-card"
            onclick="if (activeReportType !== 'lending') fetchPreview('lending', false)"
            class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-5 transition-all duration-200 cursor-pointer">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 shadow-sm shrink-0">
                        <i data-lucide="hand-coins" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Ripoti ya Mikopo, Vikundi & Wateja</h3>
                        <p class="text-xs text-slate-500 font-medium">Orodha ya mikopo kwa kikundi, ada za fomu, awamu na salio</p>
                    </div>
                </div>
                <span id="lending-active-badge" class="hidden shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span>
                    Inaonyeshwa
                </span>
            </div>

            <form id="lending-form" method="POST" action="{{ route('reports.lending.pdf') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kikundi (Group)</label>
                        <select name="group_id" class="searchable-select w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="all">Vikundi Vyote (All Groups)</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->location }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Hali ya Mikopo</label>
                        <select name="status" class="no-search w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="all">Mikopo Yote (All Loans)</option>
                            <option value="Active">Mikopo Hai Tu (Active Only)</option>
                            <option value="Overdue">Mikopo Iliyochelewa (Overdue)</option>
                            <option value="Completed">Mikopo Iliyomalizika (Settled)</option>
                        </select>
                    </div>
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

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" id="lending-preview-btn"
                        onclick="event.stopPropagation(); fetchPreview('lending', true)"
                        class="w-full py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 font-bold text-xs text-amber-700 border border-amber-200 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="table-2" class="w-4 h-4"></i>
                        <span>Onyesha Jedwali</span>
                    </button>
                    <button type="submit" onclick="event.stopPropagation()"
                        class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 font-bold text-xs text-white shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Pakua Ripoti (PDF)</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 3: Payment History Report --}}
        <div id="payments-card"
            onclick="if (activeReportType !== 'payments') fetchPreview('payments', false)"
            class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-5 transition-all duration-200 cursor-pointer">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shadow-sm shrink-0">
                        <i data-lucide="receipt-text" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Historia ya Malipo Yaliyopokelewa</h3>
                        <p class="text-xs text-slate-500 font-medium">Risiti, njia za malipo, tarehe, na kiasi kilicholipwa</p>
                    </div>
                </div>
                <span id="payments-active-badge" class="hidden shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                    Inaonyeshwa
                </span>
            </div>

            <form id="payments-form" method="POST" action="{{ route('reports.payments.pdf') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kikundi (Group)</label>
                        <select name="group_id" class="searchable-select w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 font-medium">
                            <option value="all">Vikundi Vyote (All Groups)</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->location }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Njia ya Malipo</label>
                        <select name="payment_method" class="no-search w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 font-medium">
                            <option value="all">Njia Zote</option>
                            <option value="Cash">Cash (Taslimu)</option>
                            <option value="Mobile Money">Mobile Money</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Kuanzia Tarehe</label>
                        <input type="date" name="start_date" value="{{ date('Y-m-01') }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 font-medium">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Mpaka Tarehe</label>
                        <input type="date" name="end_date" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" id="payments-preview-btn"
                        onclick="event.stopPropagation(); fetchPreview('payments', true)"
                        class="w-full py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 font-bold text-xs text-emerald-700 border border-emerald-200 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="table-2" class="w-4 h-4"></i>
                        <span>Onyesha Jedwali</span>
                    </button>
                    <button type="submit" onclick="event.stopPropagation()"
                        class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 font-bold text-xs text-white shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Pakua PDF</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- UNIFIED BOTTOM REPORT TABLE SECTION --}}
    <div id="report-preview-section" class="rounded-3xl bg-white border border-slate-200/90 shadow-sm overflow-hidden">

        {{-- Dynamic Header --}}
        <div id="preview-header" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 bg-gradient-to-r from-amber-600 to-amber-500 text-white">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                    <i data-lucide="table-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="text-sm sm:text-base font-extrabold" id="preview-title">Muhtasari wa Ripoti</h4>
                        <span id="preview-count-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white">0</span>
                    </div>
                    <p class="text-xs text-white/85 mt-0.5" id="preview-meta">Inapakia taarifa...</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="downloadActiveExcel()"
                    class="px-4 py-2 rounded-xl bg-emerald-950/25 hover:bg-emerald-950/35 text-white border border-white/30 font-bold text-xs shadow-sm flex items-center gap-1.5 transition-all cursor-pointer">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                    <span>Pakua Excel</span>
                </button>
                <button type="button" onclick="downloadActivePdf()"
                    class="px-4 py-2 rounded-xl bg-white text-slate-900 hover:bg-slate-100 font-bold text-xs shadow-sm flex items-center gap-1.5 transition-all cursor-pointer">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Pakua PDF</span>
                </button>
            </div>
        </div>

        {{-- KPI Summary Strip --}}
        <div id="preview-stats" class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 border-b border-slate-100 bg-slate-50/40"></div>

        {{-- Search & Per-Page Toolbar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-3.5 border-b border-slate-100 bg-white">
            <div class="flex items-center gap-2 text-xs text-slate-600 font-medium">
                <span>Onyesha</span>
                <select id="preview-per-page" onchange="reportTableState.page = 1; renderActiveTableRows()"
                    class="no-search rounded-xl bg-slate-50 border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-[rgb(0,102,254)]" style="width:auto;min-width:70px;">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="all">Wote</option>
                </select>
                <span>safu</span>
            </div>

            <div class="relative w-full sm:w-72">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="preview-search" oninput="reportTableState.search = this.value; reportTableState.page = 1; renderActiveTableRows()"
                    placeholder="Tafuta kwenye jedwali..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
            </div>
        </div>

        {{-- Loading State --}}
        <div id="preview-loading" class="hidden py-14 text-center text-slate-500">
            <svg class="animate-spin w-7 h-7 mx-auto mb-2.5 text-[rgb(0,102,254)]" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <p class="text-xs font-semibold">Inapakia data za ripoti...</p>
        </div>

        {{-- Table Container --}}
        <div id="preview-table-wrap" class="overflow-x-auto">
            <table class="w-full text-xs" data-no-datatable>
                <thead id="preview-thead"></thead>
                <tbody id="preview-tbody" class="divide-y divide-slate-100"></tbody>
                <tfoot id="preview-tfoot" class="bg-slate-50 border-t-2 border-slate-200 font-extrabold text-slate-900"></tfoot>
            </table>
        </div>

        {{-- Empty State --}}
        <div id="preview-empty" class="hidden py-14 text-center text-slate-400">
            <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 opacity-40"></i>
            <p class="text-sm font-semibold text-slate-500" id="preview-empty-text">Hakuna taarifa zilizopatikana kwa vigezo ulivyochagua.</p>
        </div>

        {{-- Pagination Footer --}}
        <div id="preview-pagination-bar" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 text-xs text-slate-500">
            <span id="preview-info">Inaonyesha 0 hadi 0 kati ya 0</span>
            <div id="preview-pagination" class="flex items-center gap-1"></div>
        </div>
    </div>

</div>

<script>
    const fmt = n => Number(n || 0).toLocaleString('en-US');

    let activeReportType = 'lending';
    let reportTableState = {
        type: 'lending',
        rows: [],
        meta: {},
        search: '',
        page: 1,
    };

    const URGENCY_BADGE = {
        normal: 'bg-emerald-100 text-emerald-700',
        coming: 'bg-blue-100 text-blue-700',
        overdue: 'bg-amber-100 text-amber-700',
        critical: 'bg-rose-100 text-rose-700',
    };

    const STATUS_BADGE = {
        active: 'bg-amber-100 text-amber-700',
        completed: 'bg-emerald-100 text-emerald-700',
        overdue: 'bg-rose-100 text-rose-700',
    };

    function badgeCls(map, key) {
        return map[(key || '').toLowerCase()] || 'bg-slate-100 text-slate-600';
    }

    function statBlock(label, value, color) {
        return `<div class="px-5 py-4 text-center">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">${label}</p>
            <p class="text-sm sm:text-base font-extrabold ${color}">TZS ${fmt(value)}</p>
        </div>`;
    }

    function setActiveCardUI(type) {
        const supplierCard = document.getElementById('supplier-card');
        const lendingCard = document.getElementById('lending-card');
        const paymentsCard = document.getElementById('payments-card');
        const supplierBadge = document.getElementById('supplier-active-badge');
        const lendingBadge = document.getElementById('lending-active-badge');
        const paymentsBadge = document.getElementById('payments-active-badge');
        const header = document.getElementById('preview-header');

        supplierCard.classList.remove('ring-2', 'ring-[rgb(0,102,254)]/30', 'border-[rgb(0,102,254)]');
        lendingCard.classList.remove('ring-2', 'ring-amber-500/30', 'border-amber-500');
        paymentsCard.classList.remove('ring-2', 'ring-emerald-500/30', 'border-emerald-500');
        supplierBadge.classList.add('hidden');
        lendingBadge.classList.add('hidden');
        paymentsBadge.classList.add('hidden');

        if (type === 'supplier') {
            supplierCard.classList.add('ring-2', 'ring-[rgb(0,102,254)]/30', 'border-[rgb(0,102,254)]');
            supplierBadge.classList.remove('hidden');
            header.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-500 text-white';
        } else if (type === 'payments') {
            paymentsCard.classList.add('ring-2', 'ring-emerald-500/30', 'border-emerald-500');
            paymentsBadge.classList.remove('hidden');
            header.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 bg-gradient-to-r from-emerald-600 to-emerald-500 text-white';
        } else {
            lendingCard.classList.add('ring-2', 'ring-amber-500/30', 'border-amber-500');
            lendingBadge.classList.remove('hidden');
            header.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 bg-gradient-to-r from-amber-600 to-amber-500 text-white';
        }
    }

    function downloadActivePdf() {
        const form = document.getElementById(`${activeReportType}-form`);
        if (form) form.submit();
    }

    function downloadActiveExcel() {
        const form = document.getElementById(`${activeReportType}-form`);
        if (!form) return;

        const excelUrls = {
            supplier: '{{ route("reports.supplier.excel") }}',
            lending: '{{ route("reports.lending.excel") }}',
            payments: '{{ route("reports.payments.excel") }}',
        };

        const originalAction = form.getAttribute('action');
        form.setAttribute('action', excelUrls[activeReportType]);
        form.submit();
        form.setAttribute('action', originalAction);
    }

    async function fetchPreview(type, scrollToPanel = false) {
        activeReportType = type;
        setActiveCardUI(type);

        const form = document.getElementById(`${type}-form`);
        const url = type === 'supplier'
            ? '{{ route("reports.supplier.preview") }}'
            : (type === 'payments'
                ? '{{ route("reports.payments.preview") }}'
                : '{{ route("reports.lending.preview") }}');

        const loadingEl = document.getElementById('preview-loading');
        const tableWrap = document.getElementById('preview-table-wrap');
        const emptyEl = document.getElementById('preview-empty');

        loadingEl.classList.remove('hidden');
        tableWrap.classList.add('hidden');
        emptyEl.classList.add('hidden');

        try {
            const res = await fetch(url, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();

            reportTableState.type = type;
            reportTableState.meta = json;
            reportTableState.page = 1;
            reportTableState.rows = type === 'supplier'
                ? (json.debts || [])
                : (type === 'payments' ? (json.payments || []) : (json.loans || []));

            renderActivePreviewHeaderAndStats();
            renderActiveTableRows();

            if (scrollToPanel) {
                document.getElementById('report-preview-section').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
            if (window.lucide) lucide.createIcons();
        } catch (e) {
            loadingEl.classList.add('hidden');
            emptyEl.classList.remove('hidden');
            document.getElementById('preview-empty-text').textContent = 'Imeshindwa kupata data. Tafadhali jaribu tena.';
        }
    }

    function renderActivePreviewHeaderAndStats() {
        const d = reportTableState.meta;
        const statsEl = document.getElementById('preview-stats');

        if (reportTableState.type === 'supplier') {
            document.getElementById('preview-title').textContent = `Ripoti ya Wadai – ${d.supplier || 'Wadai Wote'}`;
            document.getElementById('preview-meta').textContent = `Kipindi: ${d.start_date} – ${d.end_date} (${(d.type || '').toUpperCase()})`;
            document.getElementById('preview-count-badge').textContent = `${(d.debts || []).length} Ankara`;

            statsEl.className = 'grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 border-b border-slate-100 bg-slate-50/40';
            statsEl.innerHTML =
                statBlock('Jumla ya Ankara', d.total_debt, 'text-slate-800') +
                statBlock('Jumla Iliyolipwa', d.total_paid, 'text-emerald-600') +
                statBlock('Salio Linalodaiwa', d.total_remain, 'text-rose-600');
        } else if (reportTableState.type === 'payments') {
            document.getElementById('preview-title').textContent = 'Historia ya Malipo Yaliyopokelewa';
            const startInput = document.querySelector('#payments-form input[name="start_date"]').value;
            const endInput = document.querySelector('#payments-form input[name="end_date"]').value;
            document.getElementById('preview-meta').textContent = `Kipindi cha Malipo: ${startInput || '-'} hadi ${endInput || '-'}`;
            document.getElementById('preview-count-badge').textContent = `${(d.payments || []).length} Malipo`;

            statsEl.className = 'grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 border-b border-slate-100 bg-slate-50/40';
            statsEl.innerHTML =
                statBlock('Jumla Iliyopokelewa', d.total_amount, 'text-emerald-600') +
                statBlock('Malipo ya Taslimu (Cash)', d.cash_amount, 'text-slate-800') +
                statBlock('Benki & Simu', d.digital_amount, 'text-[rgb(0,102,254)]');
        } else {
            document.getElementById('preview-title').textContent = 'Ripoti ya Mikopo, Vikundi & Wateja';
            const startInput = document.querySelector('#lending-form input[name="start_date"]').value;
            const endInput = document.querySelector('#lending-form input[name="end_date"]').value;
            document.getElementById('preview-meta').textContent = `Kipindi cha Mikopo: ${startInput || '-'} hadi ${endInput || '-'}`;
            document.getElementById('preview-count-badge').textContent = `${(d.loans || []).length} Mikopo`;

            statsEl.className = 'grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 border-b border-slate-100 bg-slate-50/40';
            statsEl.innerHTML =
                statBlock('Jumla Iliyokopeshwa', d.total_disbursed, 'text-slate-800') +
                statBlock('Jumla Iliyokusanywa', d.total_collected, 'text-emerald-600') +
                statBlock('Salio Linalodaiwa', d.total_outstanding, 'text-amber-600') +
                statBlock('Ada za Fomu', d.total_application_fees || 0, 'text-[rgb(0,102,254)]');
        }
    }

    function renderActiveTableRows() {
        const loadingEl = document.getElementById('preview-loading');
        const tableWrap = document.getElementById('preview-table-wrap');
        const emptyEl = document.getElementById('preview-empty');
        const thead = document.getElementById('preview-thead');
        const tbody = document.getElementById('preview-tbody');
        const tfoot = document.getElementById('preview-tfoot');

        loadingEl.classList.add('hidden');

        const query = (reportTableState.search || '').trim().toLowerCase();
        const filtered = reportTableState.rows.filter(r => {
            if (!query) return true;
            return Object.values(r).some(v => String(v ?? '').toLowerCase().includes(query));
        });

        const total = filtered.length;
        const perPageVal = document.getElementById('preview-per-page').value;
        const perPage = perPageVal === 'all' ? Math.max(1, total) : parseInt(perPageVal, 10);
        const totalPages = Math.max(1, Math.ceil(total / perPage));
        if (reportTableState.page > totalPages) reportTableState.page = totalPages;

        const startIdx = (reportTableState.page - 1) * perPage;
        const pageRows = filtered.slice(startIdx, startIdx + perPage);

        if (total === 0) {
            tableWrap.classList.add('hidden');
            emptyEl.classList.remove('hidden');
            document.getElementById('preview-empty-text').textContent =
                reportTableState.type === 'supplier'
                    ? 'Hakuna ankara zilizopatikana kwenye kipindi hiki.'
                    : (reportTableState.type === 'payments'
                        ? 'Hakuna malipo yaliyopokelewa kwa vigezo ulivyochagua.'
                        : 'Hakuna mikopo iliyopatikana kwa vigezo ulivyochagua.');
            updatePaginationUI(0, 0, 0, 1);
            return;
        }

        emptyEl.classList.add('hidden');
        tableWrap.classList.remove('hidden');

        if (reportTableState.type === 'supplier') {
            thead.innerHTML = `<tr class="bg-slate-50 border-b border-slate-200">
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">SN</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Ankara #</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mdai (Creditor)</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Tarehe</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Ukomo</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Jumla (TZS)</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kilicholipwa (TZS)</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Salio (TZS)</th>
                <th class="px-4 py-3 text-center font-bold text-slate-600 whitespace-nowrap">Hali</th>
            </tr>`;

            tbody.innerHTML = pageRows.map((r, i) => `
                <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-4 py-3 text-slate-400 font-semibold">${startIdx + i + 1}</td>
                    <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">${r.invoice_number}</td>
                    <td class="px-4 py-3 text-slate-700 font-medium">${r.supplier}</td>
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${r.invoice_date}</td>
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${r.deadline_date}</td>
                    <td class="px-4 py-3 text-right font-semibold text-slate-800 whitespace-nowrap">${fmt(r.total_amount)}</td>
                    <td class="px-4 py-3 text-right font-semibold text-emerald-600 whitespace-nowrap">${fmt(r.paid_amount)}</td>
                    <td class="px-4 py-3 text-right font-bold text-rose-600 whitespace-nowrap">${fmt(r.remaining_amount)}</td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold ${badgeCls(URGENCY_BADGE, r.urgency_status)}">
                            ${r.urgency_status}
                        </span>
                    </td>
                </tr>
            `).join('');

            const sumTotal = filtered.reduce((acc, r) => acc + Number(r.total_amount || 0), 0);
            const sumPaid = filtered.reduce((acc, r) => acc + Number(r.paid_amount || 0), 0);
            const sumRemain = filtered.reduce((acc, r) => acc + Number(r.remaining_amount || 0), 0);

            tfoot.innerHTML = `<tr>
                <td colspan="5" class="px-4 py-3 text-right uppercase tracking-wide text-[11px] text-slate-600">JUMLA (${total} Ankara)</td>
                <td class="px-4 py-3 text-right text-slate-900 whitespace-nowrap">TZS ${fmt(sumTotal)}</td>
                <td class="px-4 py-3 text-right text-emerald-700 whitespace-nowrap">TZS ${fmt(sumPaid)}</td>
                <td class="px-4 py-3 text-right text-rose-700 whitespace-nowrap">TZS ${fmt(sumRemain)}</td>
                <td></td>
            </tr>`;
        } else if (reportTableState.type === 'payments') {
            thead.innerHTML = `<tr class="bg-slate-50 border-b border-slate-200">
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">SN</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Namba ya Risiti</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mkopo #</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mkopaji &amp; Kikundi</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Tarehe ya Malipo</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Njia ya Malipo</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Namba ya Muamala</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kiasi Kilicholipwa</th>
                <th class="px-4 py-3 text-center font-bold text-slate-600 whitespace-nowrap">Risiti</th>
            </tr>`;

            tbody.innerHTML = pageRows.map((r, i) => `
                <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-4 py-3 text-slate-400 font-semibold">${startIdx + i + 1}</td>
                    <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">${r.receipt_number}</td>
                    <td class="px-4 py-3 font-bold whitespace-nowrap">
                        <a href="{{ url('/custom-loans') }}/${r.loan_id}" class="text-[rgb(0,102,254)] hover:underline">${r.loan_code}</a>
                    </td>
                    <td class="px-4 py-3 text-slate-800 font-semibold">${r.borrower}<div class="text-[10px] font-normal text-slate-400">${r.group}</div></td>
                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${r.payment_date}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">${r.payment_method}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${r.reference_number}</td>
                    <td class="px-4 py-3 text-right font-black text-emerald-600 whitespace-nowrap">TZS ${fmt(r.amount)}</td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <a href="${r.receipt_url}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 text-[11px] font-bold transition-colors">
                            <i data-lucide="printer" class="w-3 h-3"></i>
                            <span>Risiti</span>
                        </a>
                    </td>
                </tr>
            `).join('');

            const sumAmount = filtered.reduce((acc, r) => acc + Number(r.amount || 0), 0);
            tfoot.innerHTML = `<tr>
                <td colspan="7" class="px-4 py-3 text-right uppercase tracking-wide text-[11px] text-slate-600">JUMLA (${total} Malipo)</td>
                <td class="px-4 py-3 text-right text-emerald-700 whitespace-nowrap">TZS ${fmt(sumAmount)}</td>
                <td></td>
            </tr>`;
        } else {
            thead.innerHTML = `<tr class="bg-slate-50 border-b border-slate-200">
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">SN</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Namba ya Mkopo</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Kikundi</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mkopaji</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mdhamini</th>
                <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Awamu</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Ada (TZS)</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kiasi (TZS)</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kilicholipwa (TZS)</th>
                <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Salio (TZS)</th>
                <th class="px-4 py-3 text-center font-bold text-slate-600 whitespace-nowrap">Hali</th>
            </tr>`;

            tbody.innerHTML = pageRows.map((r, i) => `
                <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-4 py-3 text-slate-400 font-semibold">${startIdx + i + 1}</td>
                    <td class="px-4 py-3 font-bold whitespace-nowrap">
                        <a href="{{ url('/custom-loans') }}/${r.id}" class="text-[rgb(0,102,254)] hover:underline">${r.loan_code}</a>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-700">${r.group}</td>
                    <td class="px-4 py-3 text-slate-800 font-semibold">${r.borrower}<div class="text-[10px] font-normal text-slate-400">${r.phone}</div></td>
                    <td class="px-4 py-3 text-slate-600">${r.guarantor}</td>
                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${r.installments}<div class="text-[10px] text-slate-400">${r.period}</div></td>
                    <td class="px-4 py-3 text-right font-medium text-slate-700 whitespace-nowrap">${fmt(r.application_fee)}</td>
                    <td class="px-4 py-3 text-right font-semibold text-slate-800 whitespace-nowrap">${fmt(r.total_payable_amount)}</td>
                    <td class="px-4 py-3 text-right font-bold text-emerald-600 whitespace-nowrap">${fmt(r.total_paid_amount)}</td>
                    <td class="px-4 py-3 text-right font-bold text-amber-600 whitespace-nowrap">${fmt(r.remaining_balance)}</td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold ${badgeCls(STATUS_BADGE, r.status)}">
                            ${r.status}
                        </span>
                    </td>
                </tr>
            `).join('');

            const sumFee = filtered.reduce((acc, r) => acc + Number(r.application_fee || 0), 0);
            const sumPayable = filtered.reduce((acc, r) => acc + Number(r.total_payable_amount || 0), 0);
            const sumPaid = filtered.reduce((acc, r) => acc + Number(r.total_paid_amount || 0), 0);
            const sumRemain = filtered.reduce((acc, r) => acc + Number(r.remaining_balance || 0), 0);

            tfoot.innerHTML = `<tr>
                <td colspan="6" class="px-4 py-3 text-right uppercase tracking-wide text-[11px] text-slate-600">JUMLA (${total} Mikopo)</td>
                <td class="px-4 py-3 text-right text-[rgb(0,102,254)] whitespace-nowrap">${fmt(sumFee)}</td>
                <td class="px-4 py-3 text-right text-slate-900 whitespace-nowrap">${fmt(sumPayable)}</td>
                <td class="px-4 py-3 text-right text-emerald-700 whitespace-nowrap">${fmt(sumPaid)}</td>
                <td class="px-4 py-3 text-right text-amber-700 whitespace-nowrap">${fmt(sumRemain)}</td>
                <td></td>
            </tr>`;
        }

        updatePaginationUI(total, startIdx + 1, Math.min(startIdx + perPage, total), totalPages);
    }

    function updatePaginationUI(total, from, to, totalPages) {
        document.getElementById('preview-info').textContent =
            total === 0
                ? 'Hakuna taarifa za kuonyesha'
                : `Inaonyesha ${from} hadi ${to} kati ya ${total}`;

        const pagEl = document.getElementById('preview-pagination');
        if (totalPages <= 1) {
            pagEl.innerHTML = '';
            return;
        }

        let html = '';
        html += `<button type="button" ${reportTableState.page === 1 ? 'disabled' : ''} onclick="goToReportPage(${reportTableState.page - 1})"
            class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-slate-700 font-bold disabled:opacity-40 hover:bg-slate-100">&laquo;</button>`;

        for (let p = 1; p <= totalPages; p++) {
            const active = p === reportTableState.page;
            html += `<button type="button" onclick="goToReportPage(${p})"
                class="px-2.5 py-1 rounded-lg border font-bold ${active ? 'bg-[rgb(0,102,254)] text-white border-[rgb(0,102,254)]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'}">${p}</button>`;
        }

        html += `<button type="button" ${reportTableState.page === totalPages ? 'disabled' : ''} onclick="goToReportPage(${reportTableState.page + 1})"
            class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-slate-700 font-bold disabled:opacity-40 hover:bg-slate-100">&raquo;</button>`;

        pagEl.innerHTML = html;
    }

    function goToReportPage(p) {
        reportTableState.page = p;
        renderActiveTableRows();
    }

    function syncSupplierDatesForType(type) {
        const startEl = document.getElementById('supplier_start_date');
        const endEl = document.getElementById('supplier_end_date');
        const today = new Date();
        const iso = d => {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        };

        if (type === 'daily') {
            startEl.value = iso(today);
            endEl.value = iso(today);
        } else if (type === 'weekly') {
            const day = today.getDay();
            const diff = today.getDate() - day + (day === 0 ? -6 : 1);
            const monday = new Date(today.getFullYear(), today.getMonth(), diff);
            startEl.value = iso(monday);
            endEl.value = iso(today);
        } else if (type === 'monthly') {
            const first = new Date(today.getFullYear(), today.getMonth(), 1);
            startEl.value = iso(first);
            endEl.value = iso(today);
        } else if (type === 'yearly') {
            const jan1 = new Date(today.getFullYear(), 0, 1);
            startEl.value = iso(jan1);
            endEl.value = iso(today);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const supplierForm = document.getElementById('supplier-form');
        const lendingForm = document.getElementById('lending-form');
        const paymentsForm = document.getElementById('payments-form');
        const supplierTypeSelect = document.getElementById('supplier_report_type');

        supplierForm.addEventListener('change', (e) => {
            if (e.target === supplierTypeSelect) {
                syncSupplierDatesForType(e.target.value);
            } else if (e.target.name === 'start_date' || e.target.name === 'end_date') {
                supplierTypeSelect.value = 'custom';
            }
            fetchPreview('supplier', false);
        });

        lendingForm.addEventListener('change', () => {
            fetchPreview('lending', false);
        });

        paymentsForm.addEventListener('change', () => {
            fetchPreview('payments', false);
        });

        // Auto-load Lending report table on initial page visit
        fetchPreview('lending', false);
    });
</script>
@endsection
