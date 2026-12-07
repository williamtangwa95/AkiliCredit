@extends('layouts.app')

@section('title', __('Register Loan'))
@section('header_title', __('Register Loan / Installments'))
@section('header_subtitle', 'Weka taarifa za mkopaji, ratiba ya awamu, na mpangilio wa vikumbusho')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    principal: '{{ number_format((float)str_replace(',', '', old('principal_amount', '100000'))) }}',
    interestRate: '{{ old('interest_rate', 20) }}',
    interest: '{{ number_format((float)str_replace(',', '', old('interest_amount', '20000'))) }}',
    totalPayable: '{{ number_format((float)str_replace(',', '', old('total_payable_amount', '120000'))) }}',
    applicationFee: '{{ number_format((float)str_replace(',', '', old('application_fee', '5000'))) }}',
    installments: {{ old('total_installments', 30) }},
    frequency: '{{ old('installment_frequency', 'Daily') }}',
    startDate: '{{ old('start_date', date('Y-m-d')) }}',
    maturityDate: '{{ old('maturity_date', '') }}',

    borrowerGroupMap: {{ Js::from($borrowerGroupMap) }},
    borrowerOpenDebtMap: {{ Js::from($borrowerOpenDebtMap) }},
    preventMultipleLoans: {{ $preventMultipleLoans ? 'true' : 'false' }},
    groupMembersMap: {{ Js::from($groupMembersMap) }},
    selectedBorrowerId: '{{ old('borrower_id', $selectedBorrower?->id ?? '') }}',
    selectedGuarantorId: '{{ old('guarantor_borrower_id', '') }}',
    guarantorName: {{ Js::from(old('guarantor_name', '')) }},
    guarantorPhone: {{ Js::from(old('guarantor_phone', '')) }},
    guarantorIdNumber: {{ Js::from(old('guarantor_id_number', '')) }},
    guarantorCollateral: {{ Js::from(old('guarantor_collateral', '')) }},

    init() {
        if (!this.maturityDate) {
            this.recalculateMaturityDate();
        }
    },

    get selectedGroupId() {
        return this.borrowerGroupMap[this.selectedBorrowerId] || '';
    },
    get availableGuarantors() {
        const list = this.groupMembersMap[this.selectedGroupId] || [];
        return list.filter(m => String(m.id) !== String(this.selectedBorrowerId));
    },
    onBorrowerChange(val, el = null) {
        if (!window.guardBorrowerDebt(this.borrowerOpenDebtMap, this.preventMultipleLoans, val, el)) {
            this.selectedBorrowerId = '';
            this.selectedGuarantorId = '';
            return;
        }
        this.selectedBorrowerId = val;
        this.selectedGuarantorId = '';
    },
    onGuarantorSelect() {
        const found = this.availableGuarantors.find(m => String(m.id) === String(this.selectedGuarantorId));
        if (found) {
            this.guarantorName = found.full_name || '';
            this.guarantorPhone = found.phone_number || '';
            this.guarantorIdNumber = found.national_id_nin || '';
        }
    },

    get numPrincipal() { return parseFloat(this.principal.toString().replace(/,/g, '')) || 0; },
    get numInterestRate() { return parseFloat(this.interestRate) || 0; },
    get numInterest() { return parseFloat(this.interest.toString().replace(/,/g, '')) || 0; },
    get numTotalPayable() { return parseFloat(this.totalPayable.toString().replace(/,/g, '')) || 0; },

    updatePrincipal(val) {
        this.principal = window.formatMoney(val);
        const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
        this.interest = window.formatMoney(calcInterest);
        this.totalPayable = window.formatMoney(this.numPrincipal + calcInterest);
        this.applicationFee = window.formatMoney(Math.round(this.numPrincipal * 0.05));
    },
    updateInterestRate(val) {
        this.interestRate = val;
        const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
        this.interest = window.formatMoney(calcInterest);
        this.totalPayable = window.formatMoney(this.numPrincipal + calcInterest);
    },
    updateInterest(val) {
        this.interest = window.formatMoney(val);
        if (this.numPrincipal > 0) {
            this.interestRate = ((this.numInterest / this.numPrincipal) * 100).toFixed(1).replace(/\.0$/, '');
        }
        this.totalPayable = window.formatMoney(this.numPrincipal + this.numInterest);
    },
    updateTotalPayable(val) {
        this.totalPayable = window.formatMoney(val);
    },
    recalculateMaturityDate() {
        if (!this.startDate) return;
        const parts = this.startDate.split('-').map(Number);
        if (parts.length !== 3) return;
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        const n = Math.max(1, parseInt(this.installments) || 1);
        if (this.frequency === 'Daily') {
            d.setDate(d.getDate() + n);
        } else if (this.frequency === 'Weekly') {
            d.setDate(d.getDate() + n * 7);
        } else if (this.frequency === 'Bi-Weekly') {
            d.setDate(d.getDate() + n * 14);
        } else {
            d.setMonth(d.getMonth() + n);
        }
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        this.maturityDate = `${yyyy}-${mm}-${dd}`;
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
                                @change="onBorrowerChange($event.target.value, $event.target)"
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

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="space-y-1.5">
                        <label for="principal_amount" class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" name="principal_amount" id="principal_amount" required 
                               :value="principal" @input="updatePrincipal($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                               placeholder="100,000">
                        <p class="text-[10px] text-slate-400 font-medium">Kima cha chini: TZS 50,000/=</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="interest_rate" class="block text-xs font-bold text-slate-700">Asilimia ya Riba (%) <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.1" min="0" max="500" name="interest_rate" id="interest_rate" required
                               x-model="interestRate" @input="updateInterestRate($event.target.value)"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                               placeholder="20">
                        <p class="text-[10px] text-slate-400 font-medium">Chaguo-msingi: 20%</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="interest_amount" class="block text-xs font-bold text-slate-700">Riba / Faida ya Ziada (TZS)</label>
                        <input type="text" inputmode="numeric" name="interest_amount" id="interest_amount" 
                               :value="interest" @input="updateInterest($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                               placeholder="20,000">
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_payable_amount" class="block text-xs font-bold text-slate-700">Jumla Inayotakiwa Kulipwa (TZS) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" name="total_payable_amount" id="total_payable_amount" required 
                               :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                               placeholder="120,000">
                    </div>

                    <div class="space-y-1.5">
                        <label for="installment_frequency" class="block text-xs font-bold text-slate-700">Mzunguko wa Kulipa Awamu <span class="text-rose-500">*</span></label>
                        <select name="installment_frequency" id="installment_frequency" required x-model="frequency" @change="recalculateMaturityDate()"
                                class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            <option value="Daily">{{ __('Daily') }} (Kila Siku)</option>
                            <option value="Weekly">{{ __('Weekly') }} (Kila Wiki)</option>
                            <option value="Bi-Weekly">{{ __('Bi-Weekly') }}</option>
                            <option value="Monthly">{{ __('Monthly') }} (Kila Mwezi)</option>
                            <option value="Lump Sum">{{ __('Lump Sum') }}</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="total_installments" class="block text-xs font-bold text-slate-700">Idadi ya Awamu za Kulipa <span class="text-rose-500">*</span></label>
                        <input type="number" min="1" max="120" name="total_installments" id="total_installments" required x-model="installments" @input="recalculateMaturityDate()"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <p class="text-[10px] text-slate-400 font-medium">Mwezi 1 = siku 30 (Daily)</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="start_date" class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza Mkopo <span class="text-rose-500">*</span></label>
                        <input type="date" name="start_date" id="start_date" required x-model="startDate" @change="recalculateMaturityDate()"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5">
                        <label for="maturity_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho (Auto)</label>
                        <input type="date" name="maturity_date" id="maturity_date" x-model="maturityDate"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold">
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

            <!-- Section 3: Dhamana, Fomu ya Mkopo & Ada ya Fomu -->
            <div class="space-y-4 pt-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>3. Dhamana, Fomu ya Mkopo & Ada ya Fomu</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Taarifa za dhamana na fomu ya kuombea mkopo yenye passport pamoja na ada ya fomu (chaguo-msingi TZS 5,000, inaweza kubadilika)</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="application_fee" class="block text-xs font-bold text-slate-700">Ada ya Fomu ya Kuombea Mkopo (TZS)</label>
                        <input type="text" inputmode="numeric" name="application_fee" id="application_fee"
                               x-model="applicationFee"
                               class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                               placeholder="5,000">
                        <p class="text-[11px] text-slate-400">50,000 &rarr; 2,500/= | 100,000 &rarr; 5,000/= (Inaweza kubadilika)</p>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs font-bold text-emerald-800 cursor-pointer">
                                <input type="checkbox" name="application_fee_paid" value="1" {{ old('application_fee_paid', '1') ? 'checked' : '' }} class="rounded text-emerald-600">
                                <span>Ada Imelipwa</span>
                            </label>
                            <select name="application_fee_payment_method" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 font-semibold">
                                <option value="Cash" {{ old('application_fee_payment_method', 'Cash') === 'Cash' ? 'selected' : '' }}>Cash (Taslimu)</option>
                                <option value="M-Pesa" {{ old('application_fee_payment_method') === 'M-Pesa' ? 'selected' : '' }}>M-Pesa</option>
                                <option value="Tigo Pesa" {{ old('application_fee_payment_method') === 'Tigo Pesa' ? 'selected' : '' }}>Tigo Pesa</option>
                                <option value="Airtel Money" {{ old('application_fee_payment_method') === 'Airtel Money' ? 'selected' : '' }}>Airtel Money</option>
                                <option value="Bank" {{ old('application_fee_payment_method') === 'Bank' ? 'selected' : '' }}>Bank</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="collateral_description" class="block text-xs font-bold text-slate-700">Dhamana ya Mkopo Huu (Vitu Vinavyohamishika) <span class="text-rose-500">*</span></label>
                        <textarea name="collateral_description" id="collateral_description" rows="2" required
                                  placeholder="Mfano: TV Samsung 43', Friji, Pikipiki..."
                                  class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">{{ old('collateral_description', $selectedBorrower?->collateral_description) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <x-pdf-dropzone
                            name="loan_application_form_pdf"
                            label="Fomu ya Kuombea Mkopo iliyojazwa yenye Passport ya Mkopaji (PDF)"
                            hint="PDF pekee â€¢ Ukubwa usiozidi 5MB"
                            :required="true"
                        />
                    </div>
                </div>
            </div>

            <!-- Section 4: Taarifa za Mdhamini (Kikundi Kimoja) -->
            <div class="space-y-4 pt-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>4. Taarifa za Mdhamini</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Mdhamini lazima awe kwenye kikundi kimoja na mkopaji, na kiambatanisho kiwe PDF</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 w-fit">
                        Kikundi Kimoja
                    </span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Chagua Mwanachama Kutoka Kwenye Kikundi cha Mkopaji (Hiari - kujaza taarifa moja kwa moja)</label>
                    <select name="guarantor_borrower_id" x-model="selectedGuarantorId" @change="onGuarantorSelect()"
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua mwanachama wa kikundi kimoja au jaza hapa chini --</option>
                        <template x-for="member in availableGuarantors" :key="member.id">
                            <option :value="member.id" x-text="member.full_name + ' (' + member.phone_number + ')'"></option>
                        </template>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Majina ya Mdhamini <span class="text-rose-500">*</span></label>
                        <input type="text" name="guarantor_name" x-model="guarantorName" required
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Simu ya Mdhamini <span class="text-rose-500">*</span></label>
                        <input type="text" name="guarantor_phone" x-model="guarantorPhone" required
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Kitambulisho cha Mdhamini <span class="text-rose-500">*</span></label>
                        <input type="text" name="guarantor_id_number" x-model="guarantorIdNumber" required
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Dhamana za Mdhamini (Vitu Vinavyohamishika) <span class="text-rose-500">*</span></label>
                        <textarea name="guarantor_collateral" x-model="guarantorCollateral" rows="2" required
                                  placeholder="Mfano: Friji, TV, Pikipiki..."
                                  class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900"></textarea>
                    </div>
                    <div class="sm:col-span-3">
                        <x-pdf-dropzone
                            name="guarantor_attachment_pdf"
                            label="Kiambatanisho cha Mdhamini (PDF)"
                            :required="true"
                        />
                    </div>
                </div>
            </div>

            <!-- Section 5: Notification Target -->
            <div class="space-y-4 pt-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span>5. {{ __('Notification Target') }}</span>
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
