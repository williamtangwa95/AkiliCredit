@extends('layouts.app')

@section('title', 'Pokea Malipo ya Mkopo')
@section('header_title', 'Pokea Malipo ya Awamu ya Mkopo')
@section('header_subtitle', 'Rekodi malipo ya awamu na toa risiti ya malipo kiotomatiki')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    selectedLoanId: '{{ old('custom_loan_id', $selectedLoan?->id ?? '') }}',
    loans: @json($activeLoans),
    get currentLoan() {
        return this.loans.find(l => l.id == this.selectedLoanId);
    }
}">
    <div class="flex items-center justify-between">
        <a href="{{ route('custom-loans.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya mikopo</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('loan-payments.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Select Loan -->
            <div class="space-y-1.5">
                <label for="custom_loan_id" class="block text-xs font-semibold text-slate-300">Chagua Mkopo wa Mteja <span class="text-rose-400">*</span></label>
                <select name="custom_loan_id" id="custom_loan_id" x-model="selectedLoanId" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500">
                    <option value="">-- Chagua mkopo unaolipwa --</option>
                    @foreach($activeLoans as $loan)
                        <option value="{{ $loan->id }}" {{ (old('custom_loan_id') == $loan->id || ($selectedLoan && $selectedLoan->id == $loan->id)) ? 'selected' : '' }}>
                            {{ $loan->loan_code }} - {{ $loan->borrower->full_name }} (Salio: TZS {{ number_format($loan->remaining_balance) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Loan Balance Banner -->
            <div x-show="currentLoan" x-cloak class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-400">Mkopaji:</span>
                    <strong class="text-white" x-text="currentLoan?.borrower?.full_name"></strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Salio Linalobakia:</span>
                    <strong class="text-emerald-300 text-sm">TZS <span x-text="Number(currentLoan?.remaining_balance || 0).toLocaleString()"></span></strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Payment Amount -->
                <div class="space-y-1.5">
                    <label for="amount" class="block text-xs font-semibold text-slate-300">Kiasi Kinacholipwa (TZS) <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500"
                           placeholder="Mfano: 300000">
                </div>

                <!-- Payment Date -->
                <div class="space-y-1.5">
                    <label for="payment_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Malipo <span class="text-rose-400">*</span></label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500">
                </div>

                <!-- Payment Method -->
                <div class="space-y-1.5">
                    <label for="payment_method" class="block text-xs font-semibold text-slate-300">Njia ya Malipo <span class="text-rose-400">*</span></label>
                    <select name="payment_method" id="payment_method" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500">
                        <option value="M-Pesa">Vodacom M-Pesa</option>
                        <option value="Airtel Money">Airtel Money</option>
                        <option value="Tigo Pesa">Mixx by Yas / Tigo Pesa</option>
                        <option value="Halopesa">Halopesa</option>
                        <option value="Bank Transfer">Benki (NMB / CRDB n.k)</option>
                        <option value="Cash">Pesa Taslimu (Cash)</option>
                    </select>
                </div>

                <!-- Reference Number -->
                <div class="space-y-1.5">
                    <label for="reference_number" class="block text-xs font-semibold text-slate-300">Namba ya Muamala / Ref #</label>
                    <input type="text" name="reference_number" id="reference_number" value="{{ old('reference_number') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500"
                           placeholder="Mfano: 9HG782194">
                </div>

                <!-- Receipt Attachment -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="receipt_attachment" class="block text-xs font-semibold text-slate-300">Kiambatisho cha Risiti / Picha ya Muamala (PDF/Picha)</label>
                    <input type="file" name="receipt_attachment" id="receipt_attachment" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700">
                </div>

                <!-- Notes -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="notes" class="block text-xs font-semibold text-slate-300">Maelezo ya Malipo</label>
                    <textarea name="notes" id="notes" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-emerald-500"
                              placeholder="Mfano: Malipo ya awamu ya kwanza ya mwezi...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('custom-loans.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-semibold shadow-lg shadow-emerald-500/25">
                    Thibitisha Malipo & Tuma Arifa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
