@php
    $globalLoanUser = auth()->user();
    $globalBorrowers = \App\Models\Borrower::forUser($globalLoanUser)
        ->where('status', 'Active')
        ->with('group')
        ->withSum(['loans as open_debt' => fn ($q) => $q->where('status', '!=', 'Completed')->where('remaining_balance', '>', 0)], 'remaining_balance')
        ->orderBy('full_name')
        ->get();
    $globalBorrowerGroupMap = $globalBorrowers->mapWithKeys(fn ($b) => [$b->id => $b->group_id]);
    $globalBorrowerOpenDebtMap = $globalBorrowers
        ->filter(fn ($b) => (float) ($b->open_debt ?? 0) > 0)
        ->mapWithKeys(fn ($b) => [$b->id => ['name' => $b->full_name, 'debt' => (float) $b->open_debt]]);
    $globalPreventMultipleLoans = (bool) \App\Models\CompanySetting::current()->prevent_multiple_active_loans;
    $globalGroupMembersMap = \App\Models\Borrower::forUser($globalLoanUser)
        ->whereNotNull('group_id')
        ->orderBy('full_name')
        ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin'])
        ->groupBy('group_id');
@endphp

<!-- GLOBAL REGISTER LOAN POPUP MODAL -->
<div x-data="{
        open: false,
        principal: '100,000',
        interestRate: '20',
        interest: '20,000',
        totalPayable: '120,000',
        applicationFee: '5,000',
        installments: 30,
        frequency: 'Daily',
        startDate: '{{ date('Y-m-d') }}',
        maturityDate: '',
        borrowerGroupMap: {{ Js::from($globalBorrowerGroupMap) }},
        borrowerOpenDebtMap: {{ Js::from($globalBorrowerOpenDebtMap) }},
        preventMultipleLoans: {{ $globalPreventMultipleLoans ? 'true' : 'false' }},
        groupMembersMap: {{ Js::from($globalGroupMembersMap) }},
        selectedBorrowerId: '',
        selectedGuarantorId: '',
        guarantorName: '',
        guarantorPhone: '',
        guarantorIdNumber: '',
        guarantorCollateral: '',

        init() {
            if (!this.maturityDate) {
                this.recalculateMaturityDate();
            }
        },
        openModal() {
            this.open = true;
            this.$nextTick(() => {
                if (window.initTomSelects) window.initTomSelects();
                if (window.lucide) lucide.createIcons();
            });
        },
        get selectedGroupId() {
            return this.borrowerGroupMap[this.selectedBorrowerId] || '';
        },
        get availableGuarantors() {
            const list = this.groupMembersMap[this.selectedGroupId] || [];
            return list.filter(m => String(m.id) !== String(this.selectedBorrowerId));
        },
        onBorrowerChange(val, el = null) {
            if (window.guardBorrowerDebt && !window.guardBorrowerDebt(this.borrowerOpenDebtMap, this.preventMultipleLoans, val, el)) {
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
            this.principal = window.formatMoney ? window.formatMoney(val) : val;
            const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
            this.interest = window.formatMoney ? window.formatMoney(calcInterest) : calcInterest;
            this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + calcInterest) : (this.numPrincipal + calcInterest);
            this.applicationFee = window.formatMoney ? window.formatMoney(Math.round(this.numPrincipal * 0.05)) : Math.round(this.numPrincipal * 0.05);
        },
        updateInterestRate(val) {
            this.interestRate = val;
            const calcInterest = Math.round(this.numPrincipal * (this.numInterestRate / 100));
            this.interest = window.formatMoney ? window.formatMoney(calcInterest) : calcInterest;
            this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + calcInterest) : (this.numPrincipal + calcInterest);
        },
        updateInterest(val) {
            this.interest = window.formatMoney ? window.formatMoney(val) : val;
            if (this.numPrincipal > 0) {
                this.interestRate = ((this.numInterest / this.numPrincipal) * 100).toFixed(1).replace(/\.0$/, '');
            }
            this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + this.numInterest) : (this.numPrincipal + this.numInterest);
        },
        updateTotalPayable(val) {
            this.totalPayable = window.formatMoney ? window.formatMoney(val) : val;
        },
        recalculateMaturityDate() {
            if (!this.startDate) return;
            const parts = this.startDate.split('-').map(Number);
            if (parts.length !== 3) return;
            const d = new Date(parts[0], parts[1] - 1, parts[2]);
            const n = Math.max(1, parseInt(this.installments) || 1);
            if (this.frequency === 'Daily') d.setDate(d.getDate() + n);
            else if (this.frequency === 'Weekly') d.setDate(d.getDate() + n * 7);
            else if (this.frequency === 'Bi-Weekly') d.setDate(d.getDate() + n * 14);
            else d.setMonth(d.getMonth() + n);
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            this.maturityDate = `${yyyy}-${mm}-${dd}`;
        },
        get installmentAmount() {
            return this.installments > 0 ? Math.round(this.numTotalPayable / this.installments) : 0;
        }
    }"
    @open-global-register-loan-modal.window="openModal()"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">

    <div @click="open = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

    <div class="relative w-full max-w-4xl max-h-[90vh] flex flex-col rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black text-slate-900">Sajili Mkopo Mpya</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Weka taarifa za mkopaji, ratiba ya awamu, dhamana na mdhamini</p>
                </div>
            </div>
            <button type="button" @click="open = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="p-6 space-y-5 overflow-y-auto">
            @csrf

            <!-- 1. Mkopaji -->
            <div class="space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">1. Chagua Mkopaji</h4>
                    <a href="{{ route('borrowers.index') }}" class="text-[11px] font-bold text-[rgb(0,102,254)] hover:underline">+ Orodha ya Wakopaji</a>
                </div>
                <div>
                    <select name="borrower_id" required @change="onBorrowerChange($event.target.value, $event.target)"
                            placeholder="Tafuta Mkopaji (Jina, Simu, NIDA)..."
                            class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 font-medium">
                        <option value="">-- Tafuta Mkopaji (Jina, Simu, NIDA) --</option>
                        @foreach($globalBorrowers as $borrower)
                            <option value="{{ $borrower->id }}">
                                {{ $borrower->full_name }} ({{ $borrower->phone_number }}) - NIDA: {{ $borrower->national_id_nin ?: 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- 2. Kiasi, Riba & Awamu -->
            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">2. Kiasi, Riba & Mpango wa Awamu</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) *</label>
                        <input type="text" inputmode="numeric" name="principal_amount" required :value="principal" @input="updatePrincipal($event.target.value)"
                               class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                        <p class="text-[10px] text-slate-400">Chini: TZS 50,000/=</p>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Asilimia ya Riba (%) *</label>
                        <input type="number" step="0.1" min="0" max="500" name="interest_rate" required x-model="interestRate" @input="updateInterestRate($event.target.value)"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Riba (TZS)</label>
                        <input type="text" inputmode="numeric" name="interest_amount" :value="interest" @input="updateInterest($event.target.value)"
                               class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Jumla ya Kulipwa (TZS) *</label>
                        <input type="text" inputmode="numeric" name="total_payable_amount" required :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                               class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Mzunguko *</label>
                        <select name="installment_frequency" required x-model="frequency" @change="recalculateMaturityDate()"
                                class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                            <option value="Daily">Daily (Kila Siku)</option>
                            <option value="Weekly">Weekly (Kila Wiki)</option>
                            <option value="Bi-Weekly">Bi-Weekly</option>
                            <option value="Monthly">Monthly (Kila Mwezi)</option>
                            <option value="Lump Sum">Lump Sum</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Idadi ya Awamu *</label>
                        <input type="number" min="1" max="120" name="total_installments" required x-model="installments" @input="recalculateMaturityDate()"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza *</label>
                        <input type="date" name="start_date" required x-model="startDate" @change="recalculateMaturityDate()"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho</label>
                        <input type="date" name="maturity_date" x-model="maturityDate"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-between text-xs">
                    <span class="font-bold text-[rgb(0,102,254)]">Makadirio ya Kila Awamu (<span x-text="installments"></span> &times; <span x-text="frequency"></span>):</span>
                    <strong class="text-sm font-black text-[rgb(0,102,254)]">TZS <span x-text="Number(installmentAmount).toLocaleString()"></span></strong>
                </div>
            </div>

            <!-- 3. Ada ya Fomu, Dhamana & PDF -->
            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">3. Dhamana, Fomu ya Mkopo & Ada ya Fomu</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700">Ada ya Fomu (TZS)</label>
                        <input type="text" inputmode="numeric" name="application_fee" x-model="applicationFee"
                               class="money-input w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900">
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] font-bold text-emerald-800 cursor-pointer">
                                <input type="checkbox" name="application_fee_paid" value="1" checked class="rounded text-emerald-600">
                                <span>Ada Imelipwa</span>
                            </label>
                            <select name="application_fee_payment_method" class="no-search w-full px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-[11px] font-semibold text-slate-900">
                                <option value="Cash">Cash</option>
                                <option value="M-Pesa">M-Pesa</option>
                                <option value="Tigo Pesa">Tigo Pesa</option>
                                <option value="Airtel Money">Airtel Money</option>
                                <option value="Bank">Bank</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Dhamana ya Mkopo Huu *</label>
                        <textarea name="collateral_description" rows="3" required placeholder="Mfano: TV Samsung 43', Friji, Pikipiki..."
                                  class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <x-pdf-dropzone name="loan_application_form_pdf" label="Fomu ya Kuombea Mkopo yenye Passport (PDF)" hint="PDF pekee • Ukubwa usiozidi 5MB" :required="true" />
                    </div>
                </div>
            </div>

            <!-- 4. Mdhamini -->
            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] border-b border-slate-100 pb-2">4. Taarifa za Mdhamini (Kikundi Kimoja)</h4>
                <div>
                    <select name="guarantor_borrower_id" x-model="selectedGuarantorId" @change="onGuarantorSelect()"
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua mwanachama wa kikundi kimoja (hiari) au jaza chini --</option>
                        <template x-for="member in availableGuarantors" :key="member.id">
                            <option :value="member.id" x-text="member.full_name + ' (' + member.phone_number + ')'"></option>
                        </template>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="guarantor_name" x-model="guarantorName" required placeholder="Majina ya Mdhamini *"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                    <input type="text" name="guarantor_phone" x-model="guarantorPhone" required placeholder="Simu ya Mdhamini *"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                    <input type="text" name="guarantor_id_number" x-model="guarantorIdNumber" required placeholder="Namba ya Kitambulisho *"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900">
                    <textarea name="guarantor_collateral" x-model="guarantorCollateral" rows="2" required placeholder="Dhamana za Mdhamini *"
                              class="sm:col-span-3 w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs text-slate-900"></textarea>
                    <div class="sm:col-span-3">
                        <x-pdf-dropzone name="guarantor_attachment_pdf" label="Kiambatanisho cha Mdhamini (PDF)" :required="true" />
                    </div>
                </div>
            </div>

            <input type="hidden" name="notification_target" value="both">

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Ghairi
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Sajili Mkopo &amp; Tengeneza Ratiba</span>
                </button>
            </div>
        </form>
    </div>
</div>
