@extends('layouts.app')

@section('title', 'Sajili Mkopaji Mpya')
@section('header_title', 'Sajili Mkopaji Mpya')
@section('header_subtitle', 'Taarifa za mawasiliano, NIDA, na mdhamini wa mkopaji')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('borrowers.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('borrowers.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="full_name" class="block text-xs font-bold text-slate-700">Jina Kamili la Mkopaji <span class="text-rose-500">*</span></label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="phone_number" class="block text-xs font-bold text-slate-700">Nambari ya Simu (Kwa SMS) <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required placeholder="Mfano: 0712345678"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold text-slate-700">Barua Pepe (Email)</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="mkopaji@gmail.com"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="national_id_nin" class="block text-xs font-bold text-slate-700">Nambari ya NIDA / Kitambulisho</label>
                    <input type="text" name="national_id_nin" id="national_id_nin" value="{{ old('national_id_nin') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold text-slate-700">Hali ya Mkopaji <span class="text-rose-500">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Haitumiki (Inactive)</option>
                        <option value="Blacklisted" {{ old('status') == 'Blacklisted' ? 'selected' : '' }}>Amepigwa Marufuku (Blacklisted)</option>
                    </select>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="physical_address" class="block text-xs font-bold text-slate-700">Anwani ya Makazi / Mahali Anapopatikana</label>
                    <input type="text" name="physical_address" id="physical_address" value="{{ old('physical_address') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="guarantor_name" class="block text-xs font-bold text-slate-700">Jina la Mdhamini (Guarantor)</label>
                    <input type="text" name="guarantor_name" id="guarantor_name" value="{{ old('guarantor_name') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label for="guarantor_phone" class="block text-xs font-bold text-slate-700">Simu ya Mdhamini</label>
                    <input type="text" name="guarantor_phone" id="guarantor_phone" value="{{ old('guarantor_phone') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="notes" class="block text-xs font-bold text-slate-700">Maelezo ya Ziada / Vidokezo</label>
                    <textarea name="notes" id="notes" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('borrowers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Hifadhi Mkopaji</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
