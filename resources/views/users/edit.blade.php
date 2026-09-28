@extends('layouts.app')

@section('title', "Hariri Mtumiaji: {$user->name}")
@section('header_title', "Hariri Mtumiaji")
@section('header_subtitle', "Badilisha jukumu, barua pepe, au nenosiri la mtumiaji")

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('users.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya watumiaji</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-slate-300">Jina Kamili <span class="text-rose-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Barua Pepe (Email) <span class="text-rose-400">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Nambari ya Simu</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Jukumu (Role) <span class="text-rose-400">*</span></label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="supervisor" {{ old('role', $user->role) == 'supervisor' ? 'selected' : '' }}>Msimamizi (Supervisor)</option>
                        <option value="loan_officer" {{ old('role', $user->role) == 'loan_officer' ? 'selected' : '' }}>Afisa Mkopo (Loan Officer)</option>
                        <option value="director" {{ old('role', $user->role) == 'director' ? 'selected' : '' }}>Mkurugenzi (Director)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Cheo / Nafasi</label>
                    <input type="text" name="position" value="{{ old('position', $user->position) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300">Hali ya Akaunti <span class="text-rose-400">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                        <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Not Active" {{ old('status', $user->status) == 'Not Active' ? 'selected' : '' }}>Haitumiki (Not Active)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Nenosiri Jipya (Acha wazi kama hubadili)</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Thibitisha Nenosiri Jipya</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/25">
                    Sasisha Mtumiaji
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
