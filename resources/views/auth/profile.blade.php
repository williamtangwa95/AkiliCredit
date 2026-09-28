@extends('layouts.app')

@section('title', __('Profile'))
@section('header_title', __('Profile'))
@section('header_subtitle', 'Badilisha jina, barua pepe, namba ya simu au nenosiri')

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Profile Info Form -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i data-lucide="user" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
            <span>Taarifa Binafsi</span>
        </h3>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-bold text-slate-700">Jina Kamili <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold text-slate-700">Barua Pepe <span class="text-rose-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="space-y-1.5">
                <label for="phone" class="block text-xs font-bold text-slate-700">Nambari ya Simu</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="space-y-1.5">
                <label for="position" class="block text-xs font-bold text-slate-700">Nafasi / Cheo</label>
                <input type="text" name="position" id="position" value="{{ old('position', $user->position) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-xs text-white transition-all shadow-brand">
                    Hifadhi Mabadiliko ya Wasifu
                </button>
            </div>
        </form>
    </div>

    <!-- Password Change Form -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
            <i data-lucide="key" class="w-5 h-5 text-amber-600"></i>
            <span>Badilisha Nenosiri</span>
        </h3>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="current_password" class="block text-xs font-bold text-slate-700">Nenosiri la Sasa <span class="text-rose-500">*</span></label>
                <input type="password" name="current_password" id="current_password" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700">Nenosiri Jipya <span class="text-rose-500">*</span></label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700">Thibitisha Nenosiri Jipya <span class="text-rose-500">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 font-bold text-xs text-white transition-all shadow-md">
                    Sasisha Nenosiri
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
