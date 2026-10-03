@extends('layouts.app')

@section('title', __('PDF Reports'))
@section('header_title', __('PDF Reports'))
@section('header_subtitle', 'Pakua ripoti rasmi za madeni ya wauzaji na mikopo ya wateja')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto">

    {{-- CARDS ROW --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">

        {{-- Card 1: Supplier Debt Reports --}}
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

            <form id="supplier-form" method="POST" action="{{ route('reports.supplier.pdf') }}" class="space-y-4">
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
                    <select name="supplier_id" class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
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

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" id="supplier-preview-btn"
                        onclick="fetchPreview('supplier')"
                        class="w-full py-3 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-xs text-slate-700 border border-slate-200 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <span>Angalia Kwanza</span>
                    </button>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-xs text-white shadow-brand flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Pakua PDF</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Custom Lending Reports --}}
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

            <form id="lending-form" method="POST" action="{{ route('reports.lending.pdf') }}" class="space-y-4">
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

                <div class="grid grid-cols-2 gap-3 mt-4">
                    <button type="button" id="lending-preview-btn"
                        onclick="fetchPreview('lending')"
                        class="w-full py-3 rounded-xl bg-amber-50 hover:bg-amber-100 font-bold text-xs text-amber-700 border border-amber-200 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <span>Angalia Kwanza</span>
                    </button>
                    <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-700 font-bold text-xs text-white shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Pakua Ripoti (PDF)</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SUPPLIER PREVIEW PANEL --}}
    <div id="supplier-preview-panel" class="hidden animate-fade-in">
        <div class="rounded-3xl bg-white border border-blue-200/70 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-500 text-white">
                <div class="flex items-center gap-3">
                    <i data-lucide="table-2" class="w-5 h-5 opacity-80"></i>
                    <div>
                        <h4 class="text-sm font-extrabold" id="supplier-preview-title">Hakiki – Madeni ya Wauzaji</h4>
                        <p class="text-xs opacity-75" id="supplier-preview-meta"></p>
                    </div>
                </div>
                <button onclick="closePreview('supplier')" class="h-8 w-8 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100" id="supplier-stats"></div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">#</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Ankara #</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Muuzaji</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Tarehe</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Ukomo</th>
                            <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kiasi (TZS)</th>
                            <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Salio (TZS)</th>
                            <th class="px-4 py-3 text-center font-bold text-slate-600 whitespace-nowrap">Hali</th>
                        </tr>
                    </thead>
                    <tbody id="supplier-preview-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
            <div id="supplier-empty" class="hidden py-12 text-center text-slate-400">
                <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 opacity-40"></i>
                <p class="text-sm font-medium">Hakuna ankara zilizopatikana kwenye kipindi hiki.</p>
            </div>
        </div>
    </div>

    {{-- LENDING PREVIEW PANEL --}}
    <div id="lending-preview-panel" class="hidden animate-fade-in">
        <div class="rounded-3xl bg-white border border-amber-200/70 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-amber-600 to-amber-500 text-white">
                <div class="flex items-center gap-3">
                    <i data-lucide="table-2" class="w-5 h-5 opacity-80"></i>
                    <div>
                        <h4 class="text-sm font-extrabold">Hakiki – Mikopo & Wateja</h4>
                        <p class="text-xs opacity-75" id="lending-preview-meta"></p>
                    </div>
                </div>
                <button onclick="closePreview('lending')" class="h-8 w-8 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100" id="lending-stats"></div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">#</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Namba ya Mkopo</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Mkopaji</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Simu</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Muda wa Mkopo</th>
                            <th class="px-4 py-3 text-left font-bold text-slate-600 whitespace-nowrap">Awamu</th>
                            <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kiasi (TZS)</th>
                            <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Kilicholipwa (TZS)</th>
                            <th class="px-4 py-3 text-right font-bold text-slate-600 whitespace-nowrap">Salio (TZS)</th>
                            <th class="px-4 py-3 text-center font-bold text-slate-600 whitespace-nowrap">Hali</th>
                        </tr>
                    </thead>
                    <tbody id="lending-preview-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
            <div id="lending-empty" class="hidden py-12 text-center text-slate-400">
                <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 opacity-40"></i>
                <p class="text-sm font-medium">Hakuna mikopo iliyopatikana.</p>
            </div>
        </div>
    </div>

</div>

<script>
    const fmt = n => Number(n).toLocaleString('en-US');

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
        return `<div class="px-6 py-4 text-center">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">${label}</p>
        <p class="text-base font-extrabold ${color}">TZS ${fmt(value)}</p>
    </div>`;
    }

    async function fetchPreview(type) {
        const btn = document.getElementById(`${type}-preview-btn`);
        const panel = document.getElementById(`${type}-preview-panel`);
        const form = document.getElementById(`${type}-form`);
        const url = type === 'supplier' ?
            '{{ route("reports.supplier.preview") }}' :
            '{{ route("reports.lending.preview") }}';

        btn.disabled = true;
        btn.innerHTML = `<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
    </svg><span>Inapakia...</span>`;

        try {
            const res = await fetch(url, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const json = await res.json();

            if (type === 'supplier') renderSupplierPreview(json);
            else renderLendingPreview(json);

            panel.classList.remove('hidden');
            setTimeout(() => panel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            }), 50);
            if (window.lucide) lucide.createIcons();
        } catch (e) {
            alert('Imeshindwa kupata data. Jaribu tena.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = `<i data-lucide="eye" class="w-4 h-4"></i><span>Angalia Kwanza</span>`;
            if (window.lucide) lucide.createIcons();
        }
    }

    function renderSupplierPreview(d) {
        document.getElementById('supplier-preview-title').textContent = `Hakiki – ${d.supplier} (${(d.type||'').toUpperCase()})`;
        document.getElementById('supplier-preview-meta').textContent = `Kipindi: ${d.start_date} – ${d.end_date}`;

        document.getElementById('supplier-stats').innerHTML =
            statBlock('Jumla ya Ankara', d.total_debt, 'text-slate-800') +
            statBlock('Jumla Iliyolipwa', d.total_paid, 'text-emerald-600') +
            statBlock('Salio Linalodaiwa', d.total_remain, 'text-rose-600');

        const empty = document.getElementById('supplier-empty');
        const tbody = document.getElementById('supplier-preview-body');

        if (!d.debts || d.debts.length === 0) {
            tbody.innerHTML = '';
            empty.classList.remove('hidden');
            return;
        }
        empty.classList.add('hidden');

        tbody.innerHTML = d.debts.map((r, i) => `
        <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3 text-slate-400 font-medium">${i + 1}</td>
            <td class="px-4 py-3 font-bold text-slate-800">${r.invoice_number}</td>
            <td class="px-4 py-3 text-slate-700">${r.supplier}</td>
            <td class="px-4 py-3 text-slate-500">${r.invoice_date}</td>
            <td class="px-4 py-3 text-slate-500">${r.deadline_date}</td>
            <td class="px-4 py-3 text-right font-medium text-slate-800">${fmt(r.total_amount)}</td>
            <td class="px-4 py-3 text-right font-bold text-rose-600">${fmt(r.remaining_amount)}</td>
            <td class="px-4 py-3 text-center">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold ${badgeCls(URGENCY_BADGE, r.urgency_status)}">
                    ${r.urgency_status}
                </span>
            </td>
        </tr>
    `).join('');
    }

    function renderLendingPreview(d) {
        document.getElementById('lending-preview-meta').textContent = `Mikopo ${(d.loans||[]).length} imepatikana`;

        document.getElementById('lending-stats').innerHTML =
            statBlock('Jumla Iliyokopeshwa', d.total_disbursed, 'text-slate-800') +
            statBlock('Jumla Iliyokusanywa', d.total_collected, 'text-emerald-600') +
            statBlock('Salio Linalodaiwa', d.total_outstanding, 'text-amber-600');

        const empty = document.getElementById('lending-empty');
        const tbody = document.getElementById('lending-preview-body');

        if (!d.loans || d.loans.length === 0) {
            tbody.innerHTML = '';
            empty.classList.remove('hidden');
            return;
        }
        empty.classList.add('hidden');

        tbody.innerHTML = d.loans.map((r, i) => `
        <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3 text-slate-400 font-medium">${i + 1}</td>
            <td class="px-4 py-3 font-bold text-slate-800">${r.loan_code}</td>
            <td class="px-4 py-3 text-slate-700">${r.borrower}</td>
            <td class="px-4 py-3 text-slate-500">${r.phone}</td>
            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">${r.period}</td>
            <td class="px-4 py-3 text-slate-600">${r.installments}</td>
            <td class="px-4 py-3 text-right font-medium text-slate-800">${fmt(r.total_payable_amount)}</td>
            <td class="px-4 py-3 text-right font-bold text-emerald-600">${fmt(r.total_paid_amount)}</td>
            <td class="px-4 py-3 text-right font-bold text-amber-600">${fmt(r.remaining_balance)}</td>
            <td class="px-4 py-3 text-center">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold ${badgeCls(STATUS_BADGE, r.status)}">
                    ${r.status}
                </span>
            </td>
        </tr>
    `).join('');
    }

    function closePreview(type) {
        document.getElementById(`${type}-preview-panel`).classList.add('hidden');
    }
</script>
@endsection