@extends('layouts.app')

@section('title', 'Ongeza Ankara Mpya ya Muuzaji')
@section('header_title', 'Ongeza Ankara ya Deni la Muuzaji')
@section('header_subtitle', 'Sajili ankara mpya, kiasi, muda wa ukomo, na kiambatisho cha PDF')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya ankara</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('supplier-debts.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="supplier_id" class="block text-xs font-semibold text-slate-300">Chagua Muuzaji (Supplier) <span class="text-rose-400">*</span></label>
                    <select name="supplier_id" id="supplier_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="">-- Chagua muuzaji --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ (old('supplier_id') == $supplier->id || ($selectedSupplier && $selectedSupplier->id == $supplier->id)) ? 'selected' : '' }}>
                                {{ $supplier->company }} ({{ $supplier->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="invoice_number" class="block text-xs font-semibold text-slate-300">Nambari ya Ankara (Invoice#) <span class="text-rose-400">*</span></label>
                    <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" required placeholder="Mfano: SYS-INV-0199"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="total_amount" class="block text-xs font-semibold text-slate-300">Jumla ya Kiasi cha Deni (TZS) <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" value="{{ old('total_amount') }}" required placeholder="Mfano: 650000"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="invoice_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Ankara <span class="text-rose-400">*</span></label>
                    <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="deadline_date" class="block text-xs font-semibold text-slate-300">Tarehe ya Ukomo (Deadline) <span class="text-rose-400">*</span></label>
                    <input type="date" name="deadline_date" id="deadline_date" value="{{ old('deadline_date', date('Y-m-d', strtotime('+7 days'))) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="cargo_transporter" class="block text-xs font-semibold text-slate-300">Msafirishaji wa Mzigo (Transporter)</label>
                    <input type="text" name="cargo_transporter" id="cargo_transporter" value="{{ old('cargo_transporter') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="cargo_receiver" class="block text-xs font-semibold text-slate-300">Mpokeaji wa Mzigo (Receiver)</label>
                    <input type="text" name="cargo_receiver" id="cargo_receiver" value="{{ old('cargo_receiver') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="description" class="block text-xs font-semibold text-slate-300">Maelezo ya Bidhaa / Huduma Zilizopokelewa</label>
                    <textarea name="description" id="description" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500"
                              placeholder="Mfano: Vifaa vya kompyuta, karatasi za ream, peni n.k...">{{ old('description') }}</textarea>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="attachment" class="block text-xs font-semibold text-slate-300">Kiambatisho cha Ankara ya Muuzaji (PDF / Picha)</label>
                    <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('supplier-debts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/25">
                    Hifadhi Ankara
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
