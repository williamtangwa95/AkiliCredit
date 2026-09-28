@extends('layouts.app')

@section('title', 'Rekodi Malipo ya Ankara')
@section('header_title', 'Rekodi Malipo ya Ankara ya Muuzaji')
@section('header_subtitle', 'Lipa deni lote au awamu ya deni la muuzaji')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="supplierPaymentForm()">
    <div class="flex items-center justify-between">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara za wauzaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('supplier-payments.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Debt Select -->
            <div class="space-y-1.5">
                <label for="debt_id" class="block text-xs font-bold text-slate-700">Chagua Ankara Inayolipwa <span class="text-rose-500">*</span></label>
                <select name="debt_id" id="debt_id" x-model="selectedDebtId" required placeholder="Tafuta Ankara (Namba ya Ankara, Muuzaji, Salio)..."
                        class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="">-- Tafuta Ankara (Namba, Muuzaji, Salio) --</option>
                    @foreach($unpaidDebts as $debt)
                        <option value="{{ $debt->id }}" {{ (old('debt_id') == $debt->id || ($selectedDebt && $selectedDebt->id == $debt->id)) ? 'selected' : '' }}>
                            {{ $debt->invoice_number }} - {{ $debt->supplier->company }} (Salio: TZS {{ number_format($debt->remaining_amount) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Debt Balance Details -->
            <div x-show="currentDebt" x-cloak class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Muuzaji:</span>
                    <strong class="text-slate-900 font-bold" x-text="currentDebt?.supplier?.company"></strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Salio Linalodaiwa:</span>
                    <strong class="text-rose-600 text-sm font-black">TZS <span x-text="Number(currentDebt?.remaining_amount || 0).toLocaleString()"></span></strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Payment Amount -->
                <div class="space-y-1.5">
                    <label for="amount" class="block text-xs font-bold text-slate-700">Kiasi Kinacholipwa (TZS) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" name="amount" id="amount" value="{{ old('amount') }}" required
                           class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                           placeholder="Mfano: 500,000">
                </div>

                <!-- Payment Date -->
                <div class="space-y-1.5">
                    <label for="payment_date" class="block text-xs font-bold text-slate-700">Tarehe ya Malipo <span class="text-rose-500">*</span></label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Payer Name -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="payer_name" class="block text-xs font-bold text-slate-700">Jina la Mlipaji / Aliyetoa Malipo</label>
                    <input type="text" name="payer_name" id="payer_name" value="{{ old('payer_name', auth()->user()->name) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Maelezo ya Malipo</label>
                <textarea name="description" id="description" rows="2"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                          placeholder="Mfano: Malipo ya awamu ya kwanza kupitia hundi/benki...">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('supplier-debts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Malipo ya Muuzaji</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function supplierPaymentForm() {
    return {
        selectedDebtId: '{{ old('debt_id', $selectedDebt?->id ?? '') }}',
        debts: @json($unpaidDebts),
        get currentDebt() {
            return this.debts.find(d => d.id == this.selectedDebtId);
        }
    };
}
</script>
@endsection
