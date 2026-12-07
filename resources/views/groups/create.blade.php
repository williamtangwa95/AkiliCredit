@extends('layouts.app')

@section('title', 'Sajili Kikundi Kipya')
@section('header_title', 'Sajili Kikundi Kipya')
@section('header_subtitle', 'Jaza taarifa za kikundi cha wakopaji (idadi ya wanachama wa kuanzia ni angalau 5)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('groups.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya vikundi</span>
        </a>
    </div>

    <form method="POST" action="{{ route('groups.store') }}" class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kikundi *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Mfano: Kikundi cha Amani"
                       class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Eneo Wanalotokea / Kupatikana *</label>
                <input type="text" name="location" value="{{ old('location') }}" required
                       placeholder="Mfano: Msamvu, Morogoro"
                       class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tarehe ya Kusajiliwa *</label>
                <input type="date" name="registered_date" value="{{ old('registered_date', now()->format('Y-m-d')) }}" required
                       class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Idadi ya Wanachama wa Kuanzia (Min: 5) *</label>
                <input type="number" name="min_members" value="{{ old('min_members', 5) }}" min="5" required
                       class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Kikundi *</label>
                <select name="status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="paused" {{ old('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Maelezo ya Ziada (Hiari)</label>
                <textarea name="notes" rows="3" placeholder="Maelezo yoyote muhimu kuhusu kikundi..."
                          class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('groups.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Ghairi
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Sajili Kikundi</span>
            </button>
        </div>
    </form>
</div>
@endsection
