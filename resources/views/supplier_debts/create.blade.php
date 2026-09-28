@extends('layouts.app')

@section('title', 'Ongeza Ankara Mpya')
@section('header_title', 'Ongeza Ankara Mpya ya Muuzaji')
@section('header_subtitle', 'Sajili ankara ya mzigo, kiasi, tarehe ya mwisho, na pakia PDF/picha ya ankara')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('supplier-debts.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Supplier -->
            <div class="space-y-1.5">
                <label for="supplier_id" class="block text-xs font-bold text-slate-700">Muuza Huduma / Bidhaa (Supplier) <span class="text-rose-500">*</span></label>
                <select name="supplier_id" id="supplier_id" required placeholder="Tafuta Muuzaji (Kampuni, Jina, Simu)..."
                        class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    <option value="">-- Tafuta Muuzaji (Kampuni, Jina, Simu) --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ (old('supplier_id') == $supplier->id || ($selectedSupplier && $selectedSupplier->id == $supplier->id)) ? 'selected' : '' }}>
                            {{ $supplier->company }} ({{ $supplier->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Invoice Number -->
                <div class="space-y-1.5">
                    <label for="invoice_number" class="block text-xs font-bold text-slate-700">Nambari ya Ankara / Risiti <span class="text-rose-500">*</span></label>
                    <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                           placeholder="Mfano: INV-2026-089">
                </div>

                <!-- Total Amount -->
                <div class="space-y-1.5">
                    <label for="total_amount" class="block text-xs font-bold text-slate-700">Jumla ya Gharama (TZS) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" name="total_amount" id="total_amount" value="{{ old('total_amount') }}" required
                           class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                           placeholder="Mfano: 1,500,000">
                </div>

                <!-- Invoice Date -->
                <div class="space-y-1.5">
                    <label for="invoice_date" class="block text-xs font-bold text-slate-700">Tarehe ya Ankara (Invoice Date) <span class="text-rose-500">*</span></label>
                    <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Deadline Date -->
                <div class="space-y-1.5">
                    <label for="deadline_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho wa Kulipa (Deadline) <span class="text-rose-500">*</span></label>
                    <input type="date" name="deadline_date" id="deadline_date" value="{{ old('deadline_date', date('Y-m-d', strtotime('+30 days'))) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Cargo Transporter -->
                <div class="space-y-1.5">
                    <label for="cargo_transporter" class="block text-xs font-bold text-slate-700">Msafirishaji wa Mzigo (Transporter)</label>
                    <input type="text" name="cargo_transporter" id="cargo_transporter" value="{{ old('cargo_transporter') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                           placeholder="Mfano: Simba Logistics">
                </div>

                <!-- Cargo Receiver -->
                <div class="space-y-1.5">
                    <label for="cargo_receiver" class="block text-xs font-bold text-slate-700">Mpokeaji wa Mzigo (Receiver)</label>
                    <input type="text" name="cargo_receiver" id="cargo_receiver" value="{{ old('cargo_receiver') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                           placeholder="Mfano: William Tangwa">
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Maelezo ya Ankara / Bidhaa Zilizopokelewa</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                          placeholder="Weka orodha ya vitu vilivyoagizwa au maelezo...">{{ old('description') }}</textarea>
            </div>

            <!-- Attachment File -->
            <div class="space-y-1.5">
                <label for="attachment" class="block text-xs font-bold text-slate-700">Kiambatisho cha Ankara (PDF, Picha, Scan)</label>
                <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[rgb(0,102,254)] hover:file:bg-blue-100 cursor-pointer">
                <p class="text-[11px] text-slate-400 font-medium">Inaruhusu PDF, PNG au JPG hadi 10MB</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('supplier-debts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Ankara Mpya</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
