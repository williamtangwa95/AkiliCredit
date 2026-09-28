@extends('layouts.app')

@section('title', "Hariri Ankara #{$debt->invoice_number}")
@section('header_title', "Hariri Ankara ya Muuzaji")
@section('header_subtitle', "Badilisha nambari ya ankara, tarehe au maelezo")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('supplier-debts.show', $debt) }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('supplier-debts.update', $debt) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Supplier -->
            <div class="space-y-1.5">
                <label for="supplier_id" class="block text-xs font-bold text-slate-700">Muuza Huduma / Bidhaa (Supplier) <span class="text-rose-500">*</span></label>
                <select name="supplier_id" id="supplier_id" required placeholder="Tafuta Muuzaji (Kampuni, Jina, Simu)..."
                        class="searchable-select w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $debt->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company }} ({{ $supplier->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Invoice Number -->
                <div class="space-y-1.5">
                    <label for="invoice_number" class="block text-xs font-bold text-slate-700">Nambari ya Ankara / Risiti <span class="text-rose-500">*</span></label>
                    <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number', $debt->invoice_number) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Total Amount -->
                <div class="space-y-1.5">
                    <label for="total_amount" class="block text-xs font-bold text-slate-700">Jumla ya Gharama (TZS) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" name="total_amount" id="total_amount" value="{{ old('total_amount', number_format((float)$debt->total_amount)) }}" required
                           class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold">
                </div>

                <!-- Invoice Date -->
                <div class="space-y-1.5">
                    <label for="invoice_date" class="block text-xs font-bold text-slate-700">Tarehe ya Ankara <span class="text-rose-500">*</span></label>
                    <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date', $debt->invoice_date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Deadline Date -->
                <div class="space-y-1.5">
                    <label for="deadline_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho (Deadline) <span class="text-rose-500">*</span></label>
                    <input type="date" name="deadline_date" id="deadline_date" value="{{ old('deadline_date', $debt->deadline_date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Cargo Transporter -->
                <div class="space-y-1.5">
                    <label for="cargo_transporter" class="block text-xs font-bold text-slate-700">Msafirishaji wa Mzigo</label>
                    <input type="text" name="cargo_transporter" id="cargo_transporter" value="{{ old('cargo_transporter', $debt->cargo_transporter) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <!-- Cargo Receiver -->
                <div class="space-y-1.5">
                    <label for="cargo_receiver" class="block text-xs font-bold text-slate-700">Mpokeaji wa Mzigo</label>
                    <input type="text" name="cargo_receiver" id="cargo_receiver" value="{{ old('cargo_receiver', $debt->cargo_receiver) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Maelezo ya Ankara</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">{{ old('description', $debt->description) }}</textarea>
            </div>

            <!-- Attachment File -->
            <div class="space-y-1.5">
                <label for="attachment" class="block text-xs font-bold text-slate-700">Badilisha Kiambatisho cha Ankara</label>
                <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[rgb(0,102,254)] hover:file:bg-blue-100 cursor-pointer">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('supplier-debts.show', $debt) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Sasisha Ankara</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
