@extends('layouts.app')

@section('title', __('Receive Payment'))
@section('header_title', __('Receive Installment Payment'))
@section('header_subtitle', 'Rekodi malipo ya awamu na toa risiti ya malipo kiotomatiki')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="loanPaymentForm()">
    <div class="flex items-center justify-between">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya mikopo</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('loan-payments.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Select Loan -->
            <div class="space-y-1.5">
                <label for="custom_loan_id" class="block text-xs font-bold text-slate-700">Chagua Mkopo wa Mteja <span class="text-rose-500">*</span></label>
                <select name="custom_loan_id" id="custom_loan_id" x-model="selectedLoanId" required placeholder="Tafuta Mkopo (Namba ya Mkopo, Mkopaji, Salio)..."
                        class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="">-- Tafuta Mkopo (Namba, Mkopaji, Salio) --</option>
                    @foreach($activeLoans as $loan)
                        <option value="{{ $loan->id }}" {{ (old('custom_loan_id') == $loan->id || ($selectedLoan && $selectedLoan->id == $loan->id)) ? 'selected' : '' }}>
                            {{ $loan->loan_code }} - {{ $loan->borrower->full_name }} (Salio: TZS {{ number_format($loan->remaining_balance) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Loan Balance Banner -->
            <div x-show="currentLoan" x-cloak class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Mkopaji:</span>
                    <strong class="text-slate-900 font-bold" x-text="currentLoan?.borrower?.full_name"></strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Salio Linalobakia:</span>
                    <strong class="text-[rgb(0,102,254)] text-sm font-black">TZS <span x-text="Number(currentLoan?.remaining_balance || 0).toLocaleString()"></span></strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Payment Amount -->
                <div class="space-y-1.5">
                    <label for="amount" class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" name="amount" id="amount" value="{{ old('amount') }}" required
                           class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                           placeholder="Mfano: 300,000">
                </div>

                <!-- Payment Date -->
                <div class="space-y-1.5">
                    <label for="payment_date" class="block text-xs font-bold text-slate-700">Tarehe ya Malipo <span class="text-rose-500">*</span></label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Payment Method -->
                <div class="space-y-1.5">
                    <label for="payment_method" class="block text-xs font-bold text-slate-700">Njia ya Malipo <span class="text-rose-500">*</span></label>
                    <select name="payment_method" id="payment_method" required
                            class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <option value="Cash">Pesa Taslimu (Cash)</option>
                        <option value="Bank Transfer">Benki (Bank Transfer)</option>
                        <option value="Mobile Money">Mtandao wa Simu (M-Pesa, Tigopesa, AirtelMoney)</option>
                        <option value="Cheque">Hundi (Cheque)</option>
                    </select>
                </div>

                <!-- Reference Number -->
                <div class="space-y-1.5">
                    <label for="reference_number" class="block text-xs font-bold text-slate-700">Namba ya Muamala / Kumbukumbu</label>
                    <input type="text" name="reference_number" id="reference_number" value="{{ old('reference_number') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                           placeholder="Mfano: MP240928.1234">
                </div>
            </div>

            <!-- Notes -->
            <div class="space-y-1.5">
                <label for="notes" class="block text-xs font-bold text-slate-700">Maelezo ya Ziada</label>
                <textarea name="notes" id="notes" rows="2"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                          placeholder="Maelezo kuhusu malipo haya...">{{ old('notes') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('custom-loans.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Malipo & Toa Risiti</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function loanPaymentForm() {
    return {
        selectedLoanId: '{{ old('custom_loan_id', $selectedLoan?->id ?? '') }}',
        loans: @json($activeLoans),
        get currentLoan() {
            return this.loans.find(l => l.id == this.selectedLoanId);
        }
    };
}
</script>
@endsection
