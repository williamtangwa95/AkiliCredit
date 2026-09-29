@extends('layouts.app')

@section('title', __('Supplier Debts'))
@section('header_title', __('Accounts Payable'))
@section('header_subtitle', 'Usimamizi wa ankara za bidhaa, madaraja ya ukomo (Urgency), na malipo')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: {{ ($errors->any() || request('open_modal')) ? 'true' : 'false' }} }">

    <!-- Header Stats & Action -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Invoices & Debts') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $debts->total() }} Ankara
            </span>
        </div>
        <button @click="modalOpen = true; $nextTick(() => window.initTomSelects && window.initTomSelects())"
           id="btn-open-add-invoice"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>{{ __('Add New Invoice') }}</span>
        </button>
    </div>

    <!-- Summary Cards (Filtered & Actual Amount) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Total Debt Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Amount') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">TZS {{ number_format($totalDebt) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-[rgb(0,102,254)]">
                        <i data-lucide="filter" class="w-3 h-3"></i> Kiasi cha Chujio
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallTotalDebt) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Jumla Kuu ya Ankara</span>
                    <span class="font-bold text-slate-700">{{ $debts->total() }} Ankara</span>
                @endif
            </div>
        </div>

        <!-- 2. Paid Amount Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Amount Paid') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-600 tracking-tight">TZS {{ number_format($totalPaid) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <i data-lucide="filter" class="w-3 h-3"></i> Imelipwa (Chujio)
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallTotalPaid) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Kiasi Kilicholipwa</span>
                    @php
                        $paidPct = $totalDebt > 0 ? round(($totalPaid / $totalDebt) * 100, 1) : 0;
                    @endphp
                    <span class="font-bold text-emerald-600">{{ $paidPct }}% Imelipwa</span>
                @endif
            </div>
        </div>

        <!-- 3. Remaining Balance Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Remaining Balance') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-xs">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-rose-600 tracking-tight">TZS {{ number_format($totalRemain) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-rose-700">
                        <i data-lucide="filter" class="w-3 h-3"></i> Salio (Chujio)
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallTotalRemain) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Salio Linalodaiwa</span>
                    @php
                        $remainPct = $totalDebt > 0 ? round(($totalRemain / $totalDebt) * 100, 1) : 0;
                    @endphp
                    <span class="font-bold text-rose-600">{{ $remainPct }}% Inadaiwa</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('supplier-debts.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
            <div class="relative flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta ankara..."
                       class="w-full h-10 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="flex items-center">
                <select name="supplier_id" placeholder="{{ __('Suppliers') }}: Zote" class="searchable-select w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="">{{ __('Suppliers') }}: Zote</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center">
                <select name="urgency" class="no-search w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="">Madaraja ya Ukomo (Yote)</option>
                    <option value="normal" {{ request('urgency') == 'normal' ? 'selected' : '' }}>1. Kawaida (&ge; 50%)</option>
                    <option value="coming" {{ request('urgency') == 'coming' ? 'selected' : '' }}>2. Inakaribia (25% - 50%)</option>
                    <option value="overdue" {{ request('urgency') == 'overdue' ? 'selected' : '' }}>3. Inachelewa (0% - 25%)</option>
                    <option value="critical" {{ request('urgency') == 'critical' ? 'selected' : '' }}>4. Hatari (&le; 0%)</option>
                </select>
            </div>

            <div class="flex items-center">
                <select name="per_page" class="no-search w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>Onyesha 10 kwa ukurasa</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Onyesha 25 kwa ukurasa</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Onyesha 50 kwa ukurasa</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Onyesha 100 kwa ukurasa</option>
                </select>
            </div>

            <div class="flex gap-2 h-10 items-center">
                <button type="submit" class="flex-1 h-10 px-4 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm flex items-center justify-center">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'supplier_id', 'urgency', 'per_page']))
                    <a href="{{ route('supplier-debts.index') }}" class="h-10 px-3 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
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

        <!-- Table Pagination Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($debts->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $debts->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $debts->lastItem() }}</span> kati ya ankara <span class="font-bold text-slate-800">{{ $debts->total() }}</span>
                @else
                    Hakuna ankara za madeni zilizopatikana
                @endif
            </div>
            <div>
                {{ $debts->links() }}
            </div>
        </div>
    </div>

    <!-- ====================================================== -->
    <!-- ADD NEW INVOICE MODAL                                   -->
    <!-- ====================================================== -->
    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        @keydown.escape.window="modalOpen = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title"
    >
        <!-- Backdrop -->
        <div
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="modalOpen = false"
        ></div>

        <!-- Modal Panel -->
        <div
            class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-3xl bg-white shadow-2xl border border-slate-200/80 z-10"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        >
            <!-- Modal Header -->
            <div class="sticky top-0 z-10 flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white rounded-t-3xl">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                        <i data-lucide="file-plus" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 id="modal-title" class="text-base font-black text-slate-900">Ongeza Ankara Mpya</h2>
                        <p class="text-xs text-slate-500 font-medium">Sajili ankara ya mzigo, kiasi, na tarehe ya mwisho</p>
                    </div>
                </div>
                <button
                    @click="modalOpen = false"
                    type="button"
                    class="h-8 w-8 flex items-center justify-center rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                    title="Funga"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Body: Form -->
            <div class="p-6">
                <form
                    id="add-invoice-form"
                    method="POST"
                    action="{{ route('supplier-debts.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-5"
                >
                    @csrf

                    <!-- Supplier -->
                    <div class="space-y-1.5">
                        <label for="modal_supplier_id" class="block text-xs font-bold text-slate-700">
                            Muuza Huduma / Bidhaa (Supplier) <span class="text-rose-500">*</span>
                        </label>
                        <select name="supplier_id" id="modal_supplier_id" required
                                placeholder="Tafuta Muuzaji (Kampuni, Jina, Simu)..."
                                class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('supplier_id') ? 'border-rose-400' : '' }}">
                            <option value="">-- Tafuta Muuzaji (Kampuni, Jina, Simu) --</option>
                            @foreach($activeSuppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ (old('supplier_id', request('supplier_id')) == $supplier->id) ? 'selected' : '' }}>
                                    {{ $supplier->company }} ({{ $supplier->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Invoice Number -->
                        <div class="space-y-1.5">
                            <label for="modal_invoice_number" class="block text-xs font-bold text-slate-700">
                                Nambari ya Ankara / Risiti <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="invoice_number" id="modal_invoice_number"
                                   value="{{ old('invoice_number') }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('invoice_number') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: INV-2026-089">
                            @error('invoice_number') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Total Amount -->
                        <div class="space-y-1.5">
                            <label for="modal_total_amount" class="block text-xs font-bold text-slate-700">
                                Jumla ya Gharama (TZS) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="total_amount" id="modal_total_amount"
                                   value="{{ old('total_amount') }}" required
                                   class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold {{ $errors->has('total_amount') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: 1,500,000">
                            @error('total_amount') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Invoice Date -->
                        <div class="space-y-1.5">
                            <label for="modal_invoice_date" class="block text-xs font-bold text-slate-700">
                                Tarehe ya Ankara (Invoice Date) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="invoice_date" id="modal_invoice_date"
                                   value="{{ old('invoice_date', date('Y-m-d')) }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('invoice_date') ? 'border-rose-400' : '' }}">
                            @error('invoice_date') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Deadline Date -->
                        <div class="space-y-1.5">
                            <label for="modal_deadline_date" class="block text-xs font-bold text-slate-700">
                                Tarehe ya Mwisho wa Kulipa (Deadline) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="deadline_date" id="modal_deadline_date"
                                   value="{{ old('deadline_date', date('Y-m-d', strtotime('+30 days'))) }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('deadline_date') ? 'border-rose-400' : '' }}">
                            @error('deadline_date') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Cargo Transporter -->
                        <div class="space-y-1.5">
                            <label for="modal_cargo_transporter" class="block text-xs font-bold text-slate-700">
                                Msafirishaji wa Mzigo (Transporter)
                            </label>
                            <input type="text" name="cargo_transporter" id="modal_cargo_transporter"
                                   value="{{ old('cargo_transporter') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: Simba Logistics">
                        </div>

                        <!-- Cargo Receiver -->
                        <div class="space-y-1.5">
                            <label for="modal_cargo_receiver" class="block text-xs font-bold text-slate-700">
                                Mpokeaji wa Mzigo (Receiver)
                            </label>
                            <input type="text" name="cargo_receiver" id="modal_cargo_receiver"
                                   value="{{ old('cargo_receiver') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: William Tangwa">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label for="modal_description" class="block text-xs font-bold text-slate-700">
                            Maelezo ya Ankara / Bidhaa Zilizopokelewa
                        </label>
                        <textarea name="description" id="modal_description" rows="3"
                                  class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                  placeholder="Weka orodha ya vitu vilivyoagizwa au maelezo...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Attachment File -->
                    <div class="space-y-1.5">
                        <label for="modal_attachment" class="block text-xs font-bold text-slate-700">
                            Kiambatisho cha Ankara (PDF, Picha, Scan)
                        </label>
                        <input type="file" name="attachment" id="modal_attachment" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[rgb(0,102,254)] hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400 font-medium">Inaruhusu PDF, PNG au JPG hadi 10MB</p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="modalOpen = false"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors"
                        >
                            Ghairi
                        </button>
                        <button
                            type="submit"
                            id="btn-submit-invoice"
                            class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2"
                        >
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Hifadhi Ankara Mpya</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END MODAL -->

</div>
@endsection
