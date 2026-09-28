@extends('layouts.app')

@section('title', __('Register Loan'))
@section('header_title', __('Register Loan / Installments'))
@section('header_subtitle', 'Weka taarifa za mkopaji, ratiba ya awamu, na mpangilio wa vikumbusho')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    principal: '{{ number_format((float)old('principal_amount', 1000000)) }}',
    interest: '{{ old('interest_amount') ? number_format((float)old('interest_amount')) : '0' }}',
    totalPayable: '{{ number_format((float)old('total_payable_amount', 1000000)) }}',
    installments: {{ old('total_installments', 4) }},
    frequency: '{{ old('installment_frequency', 'Weekly') }}',
    
    get numPrincipal() { return parseFloat(this.principal.toString().replace(/,/g, '')) || 0; },
    get numInterest() { return parseFloat(this.interest.toString().replace(/,/g, '')) || 0; },
    get numTotalPayable() { return parseFloat(this.totalPayable.toString().replace(/,/g, '')) || 0; },
    
    updatePrincipal(val) {
        this.principal = window.formatMoney(val);
        this.totalPayable = window.formatMoney(this.numPrincipal + this.numInterest);
    },
    updateInterest(val) {
        this.interest = window.formatMoney(val);
        this.totalPayable = window.formatMoney(this.numPrincipal + this.numInterest);
    },
    updateTotalPayable(val) {
        this.totalPayable = window.formatMoney(val);
    },
    get installmentAmount() {
        return this.installments > 0 ? Math.round(this.numTotalPayable / this.installments) : 0;
    }
}">
    <div class="flex items-center justify-between">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya mikopo</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Section 1: Borrower Selection -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>1. {{ __('Borrower') }}</span>
                    </h3>
                    <a href="{{ route('borrowers.create') }}" class="text-xs font-bold text-[rgb(0,102,254)] hover:underline flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Ongeza Mkopaji Mpya</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="borrower_id" class="block text-xs font-bold text-slate-700">Chagua Mkopaji <span class="text-rose-500">*</span></label>
                        <select name="borrower_id" id="borrower_id" required placeholder="Tafuta Mkopaji (Jina, Simu, NIDA)..."
                                class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="">-- Tafuta Mkopaji (Jina, Simu, NIDA) --</option>
                            @foreach($borrowers as $borrower)
                                <option value="{{ $borrower->id }}" {{ (old('borrower_id') == $borrower->id || ($selectedBorrower && $selectedBorrower->id == $borrower->id)) ? 'selected' : '' }}>
                                    {{ $borrower->full_name }} ({{ $borrower->phone_number }}) - NIDA: {{ $borrower->national_id_nin ?: 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Loan Financials & Installments Plan -->
            <div class="space-y-4 pt-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4 h-4"></i>
                        <span>2. Kiasi, Riba & Mpango wa Awamu (Installment Plan)</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label for="principal_amount" class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" name="principal_amount" id="principal_amount" required 
                               :value="principal" @input="updatePrincipal($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                               placeholder="1,000,000">
                    </div>

                    <div class="space-y-1.5">
                        <label for="interest_amount" class="block text-xs font-bold text-slate-700">Riba / Faida ya Ziada (TZS)</label>
                        <input type="text" inputmode="numeric" name="interest_amount" id="interest_amount" 
                               :value="interest" @input="updateInterest($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                               placeholder="0">
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_payable_amount" class="block text-xs font-bold text-slate-700">Jumla Inayotakiwa Kulipwa (TZS) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" name="total_payable_amount" id="total_payable_amount" required 
                               :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                               placeholder="1,000,000">
                    </div>

                    <div class="space-y-1.5">
                        <label for="installment_frequency" class="block text-xs font-bold text-slate-700">Mzunguko wa Kulipa Awamu <span class="text-rose-500">*</span></label>
                        <select name="installment_frequency" id="installment_frequency" required x-model="frequency"
                                class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="Daily">{{ __('Daily') }}</option>
                            <option value="Weekly">{{ __('Weekly') }}</option>
                            <option value="Bi-Weekly">{{ __('Bi-Weekly') }}</option>
                            <option value="Monthly">{{ __('Monthly') }}</option>
                            <option value="Lump Sum">{{ __('Lump Sum') }}</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_installments" class="block text-xs font-bold text-slate-700">Idadi ya Awamu za Kulipa <span class="text-rose-500">*</span></label>
                        <input type="number" min="1" max="100" name="total_installments" id="total_installments" required x-model="installments"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5">
                        <label for="start_date" class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza Mkopo <span class="text-rose-500">*</span></label>
                        <input type="date" name="start_date" id="start_date" required value="{{ old('start_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5">
                        <label for="maturity_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho (Maturity Date)</label>
                        <input type="date" name="maturity_date" id="maturity_date" value="{{ old('maturity_date') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>
                </div>

                <!-- Live Auto-Calculation Preview Pill -->
                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-[rgb(0,102,254)] flex items-center justify-center text-white shrink-0 shadow-sm">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-[rgb(0,102,254)] uppercase tracking-wide">Makadirio ya Kila Awamu</span>
                            <div class="text-xs text-slate-600">
                                <span x-text="installments"></span> Awamu za <span class="font-bold text-slate-900" x-text="frequency"></span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-black text-[rgb(0,102,254)]">
                            TZS <span x-text="Number(installmentAmount).toLocaleString()"></span>
                        </div>
                        <span class="text-[10px] text-slate-500 font-medium">kwa kila awamu</span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Notification Target -->
            <div class="space-y-4 pt-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span>3. {{ __('Notification Target') }}</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                        <input type="radio" name="notification_target" value="both" {{ old('notification_target', 'both') == 'both' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">{{ __('Both (Lender & Borrower)') }}</span>
                            <span class="block text-[11px] text-slate-500">Mkopeshaji & Mkopaji</span>
                        </div>
                    </label>

                    <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                        <input type="radio" name="notification_target" value="lender_only" {{ old('notification_target') == 'lender_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">{{ __('Lender Only') }}</span>
                            <span class="block text-[11px] text-slate-500">Kwa ofisi tu</span>
                        </div>
                    </label>

                    <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                        <input type="radio" name="notification_target" value="borrower_only" {{ old('notification_target') == 'borrower_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">{{ __('Borrower Only') }}</span>
                            <span class="block text-[11px] text-slate-500">Kwa mteja tu</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('custom-loans.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Sajili Deni & Tengeneza Ratiba</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
