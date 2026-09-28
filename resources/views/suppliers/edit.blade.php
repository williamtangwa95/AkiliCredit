@extends('layouts.app')

@section('title', "Hariri Muuzaji: {$supplier->company}")
@section('header_title', "Hariri Taarifa za Muuzaji")
@section('header_subtitle', "Badilisha namba ya simu, akaunti ya benki, TIN, au anwani")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('suppliers.show', $supplier) }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye wasifu wa muuzaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="company" class="block text-xs font-semibold text-slate-300">Jina la Kampuni <span class="text-rose-400">*</span></label>
                    <input type="text" name="company" id="company" value="{{ old('company', $supplier->company) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-semibold text-slate-300">Jina la Mwakilishi <span class="text-rose-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $supplier->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="phone" class="block text-xs font-semibold text-slate-300">Nambari ya Simu</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $supplier->phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-300">Barua Pepe</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $supplier->email) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="account_number" class="block text-xs font-semibold text-slate-300">Akaunti ya Benki</label>
                    <input type="text" name="account_number" id="account_number" value="{{ old('account_number', $supplier->account_number) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="tin_number" class="block text-xs font-semibold text-slate-300">Namba ya TIN</label>
                    <input type="text" name="tin_number" id="tin_number" value="{{ old('tin_number', $supplier->tin_number) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-semibold text-slate-300">Hali <span class="text-rose-400">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="Active" {{ old('status', $supplier->status) == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Not Active" {{ old('status', $supplier->status) == 'Not Active' ? 'selected' : '' }}>Haitumiki (Not Active)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="address" class="block text-xs font-semibold text-slate-300">Anwani</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $supplier->address) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="company_description" class="block text-xs font-semibold text-slate-300">Maelezo ya Muuzaji</label>
                    <textarea name="company_description" id="company_description" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">{{ old('company_description', $supplier->company_description) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('suppliers.show', $supplier) }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/25">
                    Sasisha Taarifa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
