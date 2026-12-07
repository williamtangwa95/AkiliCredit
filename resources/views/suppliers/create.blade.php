@extends('layouts.app')

@section('title', 'Sajili Mdai Mpya')
@section('header_title', 'Sajili Mdai Mpya')
@section('header_subtitle', 'Taarifa za kampuni ya mdai, anwani, na mawasiliano')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="company" class="block text-xs font-bold text-slate-700">Jina la Kampuni / Shirika la Mdai <span class="text-rose-500">*</span></label>
                    <input type="text" name="company" id="company" value="{{ old('company') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold text-slate-700">Jina la Mwakilishi / Muhusika</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="phone" class="block text-xs font-bold text-slate-700">Nambari ya Simu <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold text-slate-700">Barua Pepe</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold text-slate-700">Hali ya Mdai <span class="text-rose-500">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Haitumiki (Inactive)</option>
                    </select>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="address" class="block text-xs font-bold text-slate-700">Anwani ya Ofisi / Mtu binafsi (Hiari)</label>
                    <input type="text" name="address" id="address" value="{{ old('address') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="notes" class="block text-xs font-bold text-slate-700">Maelezo ya Ziada</label>
                    <textarea name="notes" id="notes" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Mdai</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
