@extends('layouts.app')

@section('title', "Hariri Mtumiaji: {$user->name}")
@section('header_title', "Hariri Taarifa za Mtumiaji")
@section('header_subtitle', "Badilisha jina, jukumu, au hali ya akaunti ya mtumiaji")

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('users.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya watumiaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Jina Kamili <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Barua Pepe (Email) <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Nambari ya Simu</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Jukumu (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <option value="supervisor" {{ old('role', $user->role) == 'supervisor' ? 'selected' : '' }}>Msimamizi (Supervisor)</option>
                        <option value="loan_officer" {{ old('role', $user->role) == 'loan_officer' ? 'selected' : '' }}>Afisa Mkopo (Loan Officer)</option>
                        <option value="director" {{ old('role', $user->role) == 'director' ? 'selected' : '' }}>Mkurugenzi (Director)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Cheo / Nafasi</label>
                    <input type="text" name="position" value="{{ old('position', $user->position) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700">Hali ya Akaunti <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Not Active" {{ old('status', $user->status) == 'Not Active' ? 'selected' : '' }}>Haitumiki (Not Active)</option>
                    </select>
                </div>

                <div class="space-y-1.5 sm:col-span-2 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-slate-500">Badilisha Nenosiri (Acha wazi kama hutaki kubadili):</span>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-700">Nenosiri Jipya</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password"
                               class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <button type="button" @click="show = !show" class="absolute right-3 top-2 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                            <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-700">Thibitisha Nenosiri Jipya</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_confirmation"
                               class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        <button type="button" @click="show = !show" class="absolute right-3 top-2 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                            <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Sasisha Mtumiaji</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
