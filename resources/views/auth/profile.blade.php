@extends('layouts.app')

@section('title', 'Wasifu Wangu')
@section('header_title', 'Wasifu Wangu')
@section('header_subtitle', 'Simamia taarifa binafsi za akaunti yako, picha ya wasifu, na usalama wa nenosiri')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name ?: 'U')))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $roleLabel = match ($user->role) {
        'super_admin' => 'Super Admin',
        'owner' => 'Mmiliki (Owner)',
        'director' => 'Mkurugenzi (Director)',
        'loan_officer' => 'Afisa Mikopo',
        default => ucfirst(str_replace('_', ' ', (string) $user->role)),
    };
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Profile Hero Card -->
    <div class="rounded-3xl bg-white border border-slate-200/80 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.07)] overflow-hidden">
        <div class="h-28 sm:h-32 bg-gradient-to-r from-[rgb(0,102,254)] via-blue-600 to-indigo-600 relative">
            <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(circle at 20% 50%, #ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        </div>

        <div class="px-6 sm:px-8 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12 sm:-mt-14">
                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="h-24 w-24 rounded-3xl bg-white p-1.5 shadow-lg border border-slate-100 shrink-0">
                        @if(!empty($user->avatar_path))
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}"
                                 class="h-full w-full rounded-2xl object-cover">
                        @else
                            <div class="h-full w-full rounded-2xl bg-gradient-to-br from-[rgb(0,102,254)] to-indigo-600 text-white flex items-center justify-center text-2xl font-black tracking-wide">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-1 sm:pb-1 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $user->name }}</h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                                {{ $roleLabel }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                {{ $user->status ?: 'Active' }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 font-medium">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $user->email }}
                            </span>
                            @if($user->phone)
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $user->phone }}
                                </span>
                            @endif
                            @if($user->business)
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $user->business->name }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:pb-1">
                    <a href="#change-password"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                        <span>Nenosiri</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold transition-colors cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>Toka</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Responsive Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Profile Info Form (7 cols) -->
        <div id="profile-info" class="lg:col-span-7 rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06)] space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="h-10 w-10 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shrink-0">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Taarifa Binafsi</h3>
                    <p class="text-xs text-slate-500 font-medium">Sasisha jina, barua pepe, simu, cheo na picha ya wasifu</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="name" class="block text-xs font-bold text-slate-700">Jina Kamili <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="email" class="block text-xs font-bold text-slate-700">Barua Pepe (Email) <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label for="phone" class="block text-xs font-bold text-slate-700">Namba ya Simu</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="Mfano: 0712 345 678"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                    </div>

                    <div class="space-y-1.5">
                        <label for="position" class="block text-xs font-bold text-slate-700">Nafasi / Cheo</label>
                        <input type="text" name="position" id="position" value="{{ old('position', $user->position) }}" placeholder="Mfano: Mkurugenzi"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="avatar" class="block text-xs font-bold text-slate-700">Picha ya Wasifu (Hiari)</label>
                        <input type="file" name="avatar" id="avatar" accept="image/*"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[rgb(0,102,254)] hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400">JPG, PNG au WEBP • Ukubwa usiozidi 2MB</p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-xs text-white transition-all shadow-brand cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Hifadhi Mabadiliko ya Wasifu</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Change Form (5 cols) -->
        <div id="change-password" class="lg:col-span-5 rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06)] space-y-6 scroll-mt-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="h-10 w-10 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Badilisha Nenosiri</h3>
                    <p class="text-xs text-slate-500 font-medium">Weka nenosiri imara kulinda akaunti yako</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label for="current_password" class="block text-xs font-bold text-slate-700">Nenosiri la Sasa <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="current_password" id="current_password" required
                               class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                        <button type="button" @click="show = !show" class="absolute right-3 top-2.5 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                            <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label for="password" class="block text-xs font-bold text-slate-700">Nenosiri Jipya <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required
                               class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                        <button type="button" @click="show = !show" class="absolute right-3 top-2.5 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                            <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="space-y-1.5" x-data="{ show: false }">
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700">Thibitisha Nenosiri Jipya <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required
                               class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium transition-colors">
                        <button type="button" @click="show = !show" class="absolute right-3 top-2.5 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                            <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 flex items-start gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5"></i>
                    <span>Tumia angalau herufi 6 au zaidi. Mchanganyiko wa herufi na namba huongeza usalama.</span>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 font-bold text-xs text-white transition-all shadow-md cursor-pointer">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                        <span>Sasisha Nenosiri</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
