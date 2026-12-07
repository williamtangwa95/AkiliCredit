@extends('layouts.app')

@section('title', 'Sajili Biashara & Mmiliki')
@section('header_title', 'Sajili Biashara Mpya & Mmiliki')
@section('header_subtitle', 'Sajili biashara ya kukopesha fedha na akaunti ya mmiliki (Role: Owner)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('super-admin.businesses.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya biashara</span>
        </a>
    </div>

    <form method="POST" action="{{ route('super-admin.businesses.store') }}" class="space-y-6">
        @csrf

        <!-- Section 1: Business Information -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="h-10 w-10 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">1. Taarifa za Biashara</h3>
                    <p class="text-xs text-slate-500">Jaza taarifa za msingi za biashara ya kukopesha fedha</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Biashara *</label>
                    <input type="text" name="business_name" value="{{ old('business_name') }}" required
                           placeholder="Mfano: Tumaini Microfinance"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Usajili / Leseni (Hiari)</label>
                    <input type="text" name="registration_number" value="{{ old('registration_number') }}"
                           placeholder="Mfano: BRELA-2026-001"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Simu ya Biashara (Hiari)</label>
                    <input type="text" name="business_phone" value="{{ old('business_phone') }}"
                           placeholder="0712 345 678"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email ya Biashara (Hiari)</label>
                    <input type="email" name="business_email" value="{{ old('business_email') }}"
                           placeholder="info@biashara.co.tz"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Eneo / Anwani ya Biashara</label>
                    <input type="text" name="business_address" value="{{ old('business_address') }}"
                           placeholder="Mfano: Morogoro Mjini"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Biashara *</label>
                    <select name="business_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="active" {{ old('business_status', 'active') === 'active' ? 'selected' : '' }}>Active (Hai)</option>
                        <option value="inactive" {{ old('business_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('business_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Owner Information -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">2. Taarifa za Mmiliki wa Biashara</h3>
                        <p class="text-xs text-slate-500">Mmiliki atapata akaunti yenye jukumu la <strong>Owner</strong></p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                    Role: Owner
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kwanza *</label>
                    <input type="text" name="owner_first_name" value="{{ old('owner_first_name') }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Mwisho *</label>
                    <input type="text" name="owner_last_name" value="{{ old('owner_last_name') }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jinsia *</label>
                    <select name="owner_gender" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua Jinsia --</option>
                        <option value="male" {{ old('owner_gender') === 'male' ? 'selected' : '' }}>Mwanaume (Male)</option>
                        <option value="female" {{ old('owner_gender') === 'female' ? 'selected' : '' }}>Mwanamke (Female)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Simu *</label>
                    <input type="text" name="owner_phone" value="{{ old('owner_phone') }}" required
                           placeholder="0712 345 678"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya NIDA (Hiari / Optional)</label>
                    <input type="text" name="owner_nida_number" value="{{ old('owner_nida_number') }}"
                           placeholder="19900101-12345-00001-12"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Barua Pepe (Email) *</label>
                    <input type="email" name="owner_email" value="{{ old('owner_email') }}" required
                           placeholder="owner@biashara.co.tz"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nenosiri (Password) *</label>
                    <input type="password" name="owner_password" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Thibitisha Nenosiri *</label>
                    <input type="password" name="owner_password_confirmation" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('super-admin.businesses.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Ghairi
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Hifadhi Biashara & Mmiliki</span>
            </button>
        </div>
    </form>
</div>
@endsection
