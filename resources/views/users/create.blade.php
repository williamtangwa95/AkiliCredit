@extends('layouts.app')

@section('title', 'Ongeza Mtumiaji Mpya')
@section('header_title', 'Ongeza Mtumiaji Mpya wa Mfumo')
@section('header_subtitle', 'Sajili mkurugenzi, msimamizi au afisa mkopo mpya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('users.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya watumiaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-slate-300">Jina Kamili <span class="text-rose-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Barua Pepe (Email) <span class="text-rose-400">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Nambari ya Simu</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Jukumu (Role) <span class="text-rose-400">*</span></label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="supervisor" {{ old('role') == 'supervisor' ? 'selected' : '' }}>Msimamizi (Supervisor)</option>
                        <option value="loan_officer" {{ old('role') == 'loan_officer' ? 'selected' : '' }}>Afisa Mkopo (Loan Officer)</option>
                        <option value="director" {{ old('role') == 'director' ? 'selected' : '' }}>Mkurugenzi (Director)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Cheo / Nafasi</label>
                    <input type="text" name="position" value="{{ old('position') }}" placeholder="Mfano: Meneja wa Mauzo"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300">Hali ya Akaunti <span class="text-rose-400">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="Active" selected>Hai (Active)</option>
                        <option value="Not Active">Haitumiki (Not Active)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Nenosiri <span class="text-rose-400">*</span></label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Thibitisha Nenosiri <span class="text-rose-400">*</span></label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/25">
                    Sajili Mtumiaji
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
