@extends('layouts.app')

@section('title', 'Rekodi Malipo ya Ankara')
@section('header_title', 'Rekodi Malipo ya Ankara ya Muuzaji')
@section('header_subtitle', 'Lipa deni lote au awamu ya deni la muuzaji')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    selectedDebtId: '{{ old('debt_id', $selectedDebt?->id ?? '') }}',
    debts: @json($unpaidDebts),
    get currentDebt() {
        return this.debts.find(d => d.id == this.selectedDebtId);
    }
}">
    <div class="flex items-center justify-between">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara za wauzaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('supplier-payments.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Debt Select -->
            <div class="space-y-1.5">
                <label for="debt_id" class="block text-xs font-semibold text-slate-300">Chagua Ankara Inayolipwa <span class="text-rose-400">*</span></label>
                <select name="debt_id" id="debt_id" x-model="selectedDebtId" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    <option value="">-- Chagua ankara --</option>
                    @foreach($unpaidDebts as $debt)
                        <option value="{{ $debt->id }}" {{ (old('debt_id') == $debt->id || ($selectedDebt && $selectedDebt->id == $debt->id)) ? 'selected' : '' }}>
                            {{ $debt->invoice_number }} - {{ $debt->supplier->company }} (Salio: TZS {{ number_format($debt->remaining_amount) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Debt Balance Details -->
            <div x-show="currentDebt" x-cloak class="p-4 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-400">Muuzaji:</span>
                    <strong class="text-white" x-text="currentDebt?.supplier?.company"></strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Salio Linalobakia:</span>
                    <strong class="text-rose-400 text-sm">TZS <span x-text="Number(currentDebt?.remaining_amount || 0).toLocaleString()"></span></strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="payer_name" class="block text-xs font-semibold text-slate-300">Jina la Mlipaji <span class="text-rose-400">*</span></label>
                    <input type="text" name="payer_name" id="payer_name" value="{{ old('payer_name', auth()->user()->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="payment_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Malipo <span class="text-rose-400">*</span></label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="amount" class="block text-xs font-semibold text-slate-300">Kiasi Kinacholipwa (TZS) <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="attachment" class="block text-xs font-semibold text-slate-300">Kiambatisho cha Risiti / Stakabadhi (PDF/Picha)</label>
                    <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="description" class="block text-xs font-semibold text-slate-300">Maelezo ya Malipo</label>
                    <textarea name="description" id="description" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500"
                              placeholder="Mfano: Malipo ya awamu ya kwanza ya ankara...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('supplier-debts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-semibold shadow-lg shadow-emerald-500/25">
                    Hifadhi Malipo
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
