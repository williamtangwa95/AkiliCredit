@extends('layouts.app')

@section('title', 'Sajili Deni / Mkopo Mpya')
@section('header_title', 'Sajili Deni / Mkopo Mpya (Custom Loan)')
@section('header_subtitle', 'Weka taarifa za mkopaji, ratiba ya awamu, na mpangilio wa vikumbusho')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    principal: {{ old('principal_amount', 1000000) }},
    totalPayable: {{ old('total_payable_amount', 1000000) }},
    installments: {{ old('total_installments', 4) }},
    frequency: '{{ old('installment_frequency', 'Weekly') }}',
    get installmentAmount() {
        return this.installments > 0 ? Math.round(this.totalPayable / this.installments) : 0;
    }
}">
    <div class="flex items-center justify-between">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya mikopo</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Section 1: Borrower Selection -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 flex items-center gap-2">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>1. Mkopaji / Mkopeshwaji</span>
                    </h3>
                    <a href="{{ route('borrowers.create') }}" class="text-xs text-cyan-400 hover:underline flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Ongeza Mkopaji Mpya</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="borrower_id" class="block text-xs font-semibold text-slate-300">Chagua Mkopaji <span class="text-rose-400">*</span></label>
                        <select name="borrower_id" id="borrower_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                            <option value="">-- Chagua mkopaji kutoka kwenye orodha --</option>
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
                <div class="border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4 h-4"></i>
                        <span>2. Kiasi cha Deni & Mpangilio wa Awamu za Malipo</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="principal_amount" class="block text-xs font-semibold text-slate-300">Kiasi Kilichokopeshwa (Principal TZS) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="principal_amount" id="principal_amount" x-model.number="principal" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_payable_amount" class="block text-xs font-semibold text-slate-300">Jumla ya Kulipa (Total Payable TZS) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="total_payable_amount" id="total_payable_amount" x-model.number="totalPayable" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1.5">
                        <label for="start_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Kuanza Mkopo <span class="text-rose-400">*</span></label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1.5">
                        <label for="maturity_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Mwisho wa Deni (Maturity Date) <span class="text-rose-400">*</span></label>
                        <input type="date" name="maturity_date" id="maturity_date" value="{{ old('maturity_date', date('Y-m-d', strtotime('+1 month'))) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1.5">
                        <label for="installment_frequency" class="block text-xs font-semibold text-slate-300">Mzunguko wa Awamu <span class="text-rose-400">*</span></label>
                        <select name="installment_frequency" id="installment_frequency" x-model="frequency" required
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                            <option value="Daily">Kila Siku (Daily)</option>
                            <option value="Weekly">Kila Wiki (Weekly)</option>
                            <option value="Bi-Weekly">Kila Wiki Mbili (Bi-Weekly)</option>
                            <option value="Monthly">Kila Mwezi (Monthly)</option>
                            <option value="Lump Sum">Awamu Moja Mwishoni (Lump Sum)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_installments" class="block text-xs font-semibold text-slate-300">Idadi ya Awamu za Malipo <span class="text-rose-400">*</span></label>
                        <input type="number" min="1" max="120" name="total_installments" id="total_installments" x-model.number="installments" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <!-- Real-time Installment Calculation Display -->
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-slate-400">Makadirio ya kila awamu:</span>
                        <div class="text-lg font-black text-amber-300 mt-0.5">
                            TZS <span x-text="installmentAmount.toLocaleString()"></span>
                        </div>
                    </div>
                    <div class="text-right text-[11px] text-slate-400">
                        <span x-text="installments"></span> Awamu &bull; Mzunguko: <span x-text="frequency"></span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Notification Strategy -->
            <div class="space-y-4 pt-4">
                <div class="border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 flex items-center gap-2">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span>3. Mfumo wa Arifa & Vikumbusho (SMS & Email Alerts)</span>
                    </h3>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-300">Nani apate arifa pindi tarehe ya malipo inapokaribia? <span class="text-rose-400">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="p-3.5 rounded-2xl bg-slate-950/80 border border-slate-800 flex items-center gap-3 cursor-pointer hover:border-amber-500/50 transition-colors">
                            <input type="radio" name="notification_target" value="both" checked class="text-amber-500 focus:ring-amber-500 bg-slate-900 border-slate-700">
                            <div>
                                <span class="text-xs font-bold text-white block">Wote Wawili (Both)</span>
                                <span class="text-[10px] text-slate-400">Mkopaji & Msimamizi</span>
                            </div>
                        </label>

                        <label class="p-3.5 rounded-2xl bg-slate-950/80 border border-slate-800 flex items-center gap-3 cursor-pointer hover:border-amber-500/50 transition-colors">
                            <input type="radio" name="notification_target" value="borrower_only" class="text-amber-500 focus:ring-amber-500 bg-slate-900 border-slate-700">
                            <div>
                                <span class="text-xs font-bold text-white block">Mkopaji Pekee</span>
                                <span class="text-[10px] text-slate-400">Borrower Only</span>
                            </div>
                        </label>

                        <label class="p-3.5 rounded-2xl bg-slate-950/80 border border-slate-800 flex items-center gap-3 cursor-pointer hover:border-amber-500/50 transition-colors">
                            <input type="radio" name="notification_target" value="lender_only" class="text-amber-500 focus:ring-amber-500 bg-slate-900 border-slate-700">
                            <div>
                                <span class="text-xs font-bold text-white block">Msimamizi Pekee</span>
                                <span class="text-[10px] text-slate-400">Lender/Admin Only</span>
                            </div>
                        </label>
                    </div>

                    <div class="flex items-center gap-6 pt-2 text-xs">
                        <label class="flex items-center gap-2 text-slate-300 cursor-pointer">
                            <input type="checkbox" name="send_sms_reminders" value="1" checked class="rounded bg-slate-800 border-slate-700 text-amber-500 focus:ring-amber-500">
                            <span>Tuma SMS kupitia Beem Africa</span>
                        </label>
                        <label class="flex items-center gap-2 text-slate-300 cursor-pointer">
                            <input type="checkbox" name="send_email_reminders" value="1" checked class="rounded bg-slate-800 border-slate-700 text-amber-500 focus:ring-amber-500">
                            <span>Tuma Barua Pepe (Email)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Section 4: Details & Contract File -->
            <div class="space-y-4 pt-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="purpose_description" class="block text-xs font-semibold text-slate-300">Maelezo ya Deni / Kusudi la Mkopo</label>
                        <textarea name="purpose_description" id="purpose_description" rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500"
                                  placeholder="Mfano: Mkopo wa kukuza mtaji wa bidhaa au vifaa vya ujenzi...">{{ old('purpose_description') }}</textarea>
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="contract_attachment" class="block text-xs font-semibold text-slate-300">Kiambatisho cha Mkataba / Fomu ya Mkopo (PDF/Picha)</label>
                        <input type="file" name="contract_attachment" id="contract_attachment" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('custom-loans.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition-colors">
                    Ghairi
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-semibold shadow-lg shadow-amber-500/25 transition-all">
                    Sajili Deni & Tengeneza Ratiba ya Awamu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
