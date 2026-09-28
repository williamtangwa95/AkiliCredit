@extends('layouts.app')

@section('title', 'Sajili Muuzaji Mpya')
@section('header_title', 'Sajili Muuzaji Mpya (Supplier)')
@section('header_subtitle', 'Taarifa za kampuni, akaunti ya benki, TIN, na mawasiliano')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wauzaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="company" class="block text-xs font-semibold text-slate-300">Jina la Kampuni / Duka la Muuzaji <span class="text-rose-400">*</span></label>
                    <input type="text" name="company" id="company" value="{{ old('company') }}" required placeholder="Mfano: B4B Pharmacy"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-semibold text-slate-300">Jina la Mwakilishi / Muhusika <span class="text-rose-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Mfano: Mr Baraka"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="phone" class="block text-xs font-semibold text-slate-300">Nambari ya Simu</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Mfano: 0621500500"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-300">Barua Pepe (Email)</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="supplier@gmail.com"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="account_number" class="block text-xs font-semibold text-slate-300">Nambari ya Akaunti ya Benki</label>
                    <input type="text" name="account_number" id="account_number" value="{{ old('account_number') }}" placeholder="Mfano: CRDB A/C 10020098812"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="tin_number" class="block text-xs font-semibold text-slate-300">Nambari ya TIN</label>
                    <input type="text" name="tin_number" id="tin_number" value="{{ old('tin_number') }}" placeholder="Mfano: 123-222-678"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-semibold text-slate-300">Hali <span class="text-rose-400">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Not Active" {{ old('status') == 'Not Active' ? 'selected' : '' }}>Haitumiki (Not Active)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="address" class="block text-xs font-semibold text-slate-300">Anwani / Mahali</label>
                    <input type="text" name="address" id="address" value="{{ old('address') }}" placeholder="Mfano: Soko Kuu, Morogoro"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="company_description" class="block text-xs font-semibold text-slate-300">Maelezo ya Huduma / Bidhaa za Muuzaji</label>
                    <textarea name="company_description" id="company_description" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">{{ old('company_description') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/25">
                    Hifadhi Muuzaji
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
