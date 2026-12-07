@extends('layouts.app')

@section('title', "Hariri: {$business->name}")
@section('header_title', "Hariri Biashara: {$business->name}")
@section('header_subtitle', 'Sasisha taarifa za biashara na mmiliki wake')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('super-admin.businesses.show', $business) }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye taarifa za biashara</span>
        </a>
    </div>

    <form method="POST" action="{{ route('super-admin.businesses.update', $business) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Section 1: Business -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">1. Taarifa za Biashara</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Biashara *</label>
                    <input type="text" name="business_name" value="{{ old('business_name', $business->name) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Usajili (Hiari)</label>
                    <input type="text" name="registration_number" value="{{ old('registration_number', $business->registration_number) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Simu ya Biashara</label>
                    <input type="text" name="business_phone" value="{{ old('business_phone', $business->phone) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email ya Biashara</label>
                    <input type="email" name="business_email" value="{{ old('business_email', $business->email) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Eneo / Anwani</label>
                    <input type="text" name="business_address" value="{{ old('business_address', $business->address) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Biashara *</label>
                    <select name="business_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="active" {{ old('business_status', $business->status) === 'active' ? 'selected' : '' }}>Active (Hai)</option>
                        <option value="inactive" {{ old('business_status', $business->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('business_status', $business->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Owner -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">2. Taarifa za Mmiliki (Role: Owner)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kwanza *</label>
                    <input type="text" name="owner_first_name" value="{{ old('owner_first_name', $business->owner?->first_name) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Mwisho *</label>
                    <input type="text" name="owner_last_name" value="{{ old('owner_last_name', $business->owner?->last_name) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jinsia *</label>
                    <select name="owner_gender" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="male" {{ old('owner_gender', $business->owner?->gender) === 'male' ? 'selected' : '' }}>Mwanaume (Male)</option>
                        <option value="female" {{ old('owner_gender', $business->owner?->gender) === 'female' ? 'selected' : '' }}>Mwanamke (Female)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Simu *</label>
                    <input type="text" name="owner_phone" value="{{ old('owner_phone', $business->owner?->phone) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya NIDA (Hiari)</label>
                    <input type="text" name="owner_nida_number" value="{{ old('owner_nida_number', $business->owner?->nida_number) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Barua Pepe (Email) *</label>
                    <input type="email" name="owner_email" value="{{ old('owner_email', $business->owner?->email) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nenosiri Jipya (Acha wazi kama hubadilishi)</label>
                    <input type="password" name="owner_password"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Thibitisha Nenosiri Jipya</label>
                    <input type="password" name="owner_password_confirmation"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('super-admin.businesses.show', $business) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Ghairi
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Sasisha Taarifa</span>
            </button>
        </div>
    </form>
</div>
@endsection
