@extends('layouts.app')

@section('title', 'Wasifu Wangu')
@section('header_title', 'Wasifu wa Mtumiaji')
@section('header_subtitle', 'Badilisha jina, barua pepe, namba ya simu au nenosiri')

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Profile Info Form -->
    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl space-y-5">
        <h3 class="text-base font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
            <i data-lucide="user" class="w-5 h-5 text-cyan-400"></i>
            <span>Taarifa Binafsi</span>
        </h3>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-semibold text-slate-300">Jina Kamili <span class="text-rose-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-semibold text-slate-300">Barua Pepe <span class="text-rose-400">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="space-y-1.5">
                <label for="phone" class="block text-xs font-semibold text-slate-300">Nambari ya Simu</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="space-y-1.5">
                <label for="position" class="block text-xs font-semibold text-slate-300">Nafasi / Cheo</label>
                <input type="text" name="position" id="position" value="{{ old('position', $user->position) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 font-semibold text-xs text-white transition-all shadow-lg shadow-cyan-500/20">
                    Hifadhi Mabadiliko ya Wasifu
                </button>
            </div>
        </form>
    </div>

    <!-- Password Change Form -->
    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl space-y-5">
        <h3 class="text-base font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
            <i data-lucide="key" class="w-5 h-5 text-amber-400"></i>
            <span>Badilisha Nenosiri</span>
        </h3>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="current_password" class="block text-xs font-semibold text-slate-300">Nenosiri la Sasa <span class="text-rose-400">*</span></label>
                <input type="password" name="current_password" id="current_password" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-300">Nenosiri Jipya <span class="text-rose-400">*</span></label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-300">Thibitisha Nenosiri Jipya <span class="text-rose-400">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 font-semibold text-xs text-white transition-all shadow-lg shadow-amber-500/20">
                    Sasisha Nenosiri
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
