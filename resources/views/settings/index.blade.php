@extends('layouts.app')

@section('title', 'Mipangilio ya Kampuni & SMS')
@section('header_title', 'Mipangilio ya Kampuni & SMS Gateway')
@section('header_subtitle', 'Sanidi taarifa za kampuni, anwani, na funguo za Beem Africa SMS API')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Settings Form -->
        <div class="md:col-span-2 rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl space-y-6">
            <h3 class="text-base font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
                <i data-lucide="building-2" class="w-5 h-5 text-cyan-400"></i>
                <span>Taarifa za Kampuni & Mawasiliano</span>
            </h3>

            <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300">Jina la Kampuni / Shirika <span class="text-rose-400">*</span></label>
                        <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-300">Nambari ya Usajili</label>
                        <input type="text" name="registration_number" value="{{ old('registration_number', $setting->registration_number) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-300">Nambari ya Simu ya Kampuni</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300">Barua Pepe ya Kampuni</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300">Anwani ya Makazi / Ofisi</label>
                        <input type="text" name="address" value="{{ old('address', $setting->address) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300">Simu ya Mpokeaji Taarifa za Msimamizi (Admin Alerts Phone)</label>
                        <input type="text" name="notification_receiver_phone" value="{{ old('notification_receiver_phone', $setting->notification_receiver_phone) }}"
                               placeholder="Mfano: 0621462229"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-cyan-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400 flex items-center gap-2">
                        <i data-lucide="radio" class="w-4 h-4"></i>
                        <span>Beem Africa SMS Gateway Credentials</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-300">Beem API Key</label>
                            <input type="text" name="beem_api_key" value="{{ old('beem_api_key', $setting->beem_api_key) }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs font-mono text-white focus:outline-none focus:border-amber-500">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-300">Beem Sender Name</label>
                            <input type="text" name="beem_sender_name" value="{{ old('beem_sender_name', $setting->beem_sender_name ?: 'INFO') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs font-mono text-white focus:outline-none focus:border-amber-500">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-300">Beem Secret Key</label>
                            <input type="password" name="beem_secret_key" value="{{ old('beem_secret_key', $setting->beem_secret_key) }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs font-mono text-white focus:outline-none focus:border-amber-500">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20">
                        Hifadhi Mipangilio
                    </button>
                </div>
            </form>
        </div>

        <!-- Test SMS Side Card -->
        <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-6 shadow-2xl space-y-4 h-fit">
            <h3 class="text-sm font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
                <i data-lucide="send" class="w-4 h-4 text-amber-400"></i>
                <span>Majaribio ya SMS (Test SMS)</span>
            </h3>

            <p class="text-xs text-slate-400">
                Pima kama SMS inatoka vizuri kwenda kwenye simu kupitia Beem Africa API.
            </p>

            <form method="POST" action="{{ route('settings.test-sms') }}" class="space-y-3">
                @csrf

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Nambari ya Simu ya Kupokea</label>
                    <input type="text" name="test_phone" value="{{ old('test_phone', $setting->phone) }}" required placeholder="Mfano: 0712345678"
                           class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-300">Ujumbe wa Majaribio</label>
                    <textarea name="test_message" rows="3" required
                              class="w-full px-3 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white focus:outline-none focus:border-amber-500">Huu ni ujumbe wa majaribio kutoka DebtTrack System.</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-lg shadow-amber-500/20 transition-all">
                    Tuma SMS Sasa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
