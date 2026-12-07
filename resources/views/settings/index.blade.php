@extends('layouts.app')

@section('title', __('Company & SMS Settings'))
@section('header_title', __('Company & SMS Settings'))
@section('header_subtitle', 'Sanidi taarifa za kampuni, anwani, na funguo za Beem Africa SMS API')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Settings Form -->
        <div class="md:col-span-2 rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-6">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                <i data-lucide="building-2" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                <span>Taarifa za Kampuni & Mawasiliano</span>
            </h3>

            <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">Jina la Kampuni / Shirika <span class="text-rose-500">*</span></label>
                        <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Nambari ya Usajili</label>
                        <input type="text" name="registration_number" value="{{ old('registration_number', $setting->registration_number) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Nambari ya Simu ya Kampuni</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">Barua Pepe ya Kampuni</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">Anwani ya Makazi / Ofisi</label>
                        <input type="text" name="address" value="{{ old('address', $setting->address) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700">Simu ya Mpokeaji Taarifa za Msimamizi (Admin Alerts Phone)</label>
                        <input type="text" name="notification_receiver_phone" value="{{ old('notification_receiver_phone', $setting->notification_receiver_phone) }}"
                               placeholder="Mfano: 0621462229"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>Mipangilio ya Beem Africa SMS Gateway API</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700">Beem API Key</label>
                            <input type="text" name="beem_api_key" value="{{ old('beem_api_key', $setting->beem_api_key) }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 font-mono focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                        </div>

                        <div class="space-y-1.5" x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700">Beem Secret Key</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="beem_secret_key" value="{{ old('beem_secret_key', $setting->beem_secret_key) }}"
                                       class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 font-mono focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                                <button type="button" @click="show = !show" class="absolute right-3 top-2 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1">
                                    <i class="bi text-base leading-none" :class="show ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700">Beem Sender ID / Jina la Mfumo</label>
                            <input type="text" name="beem_sender_id" value="{{ old('beem_sender_id', $setting->beem_sender_id) }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>{{ __('Update') }} Mipangilio</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar: Test SMS Gateway -->
        <div class="space-y-6">
            <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="send" class="w-4 h-4 text-emerald-600"></i>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Jaribu SMS Gateway</h4>
                </div>

                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Tuma ujumbe wa majaribio kupitia API ya Beem Africa ili kuthibitisha kuwa funguo za SMS zinafanya kazi vizuri.
                </p>

                <form method="POST" action="{{ route('settings.test-sms') }}" class="space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">Namba ya Simu ya Jaribio</label>
                        <input type="text" name="phone" required placeholder="Mfano: 0621462229"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-500 font-medium">
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md transition-all flex items-center justify-center gap-1.5">
                        <i data-lucide="smartphone" class="w-4 h-4"></i>
                        <span>Tuma SMS ya Majaribio</span>
                    </button>
                </form>
            </div>

            <!-- Sheria ya Kikundi (Angalau Wanachama 5 kwa Mkopo) -->
            <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4 text-[rgb(0,102,254)]"></i>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Sheria ya Kikundi</h4>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $setting->require_min_group_members_for_loan ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        {{ $setting->require_min_group_members_for_loan ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>

                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Washa au zima sharti la kikundi kuwa na <strong>angalau wanachama 5</strong> kabla mwanachama hajapewa mkopo.
                </p>

                <form method="POST" action="{{ route('settings.toggle-group-min-members') }}">
                    @csrf
                    @if($setting->require_min_group_members_for_loan)
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <i data-lucide="toggle-right" class="w-4 h-4"></i>
                            <span>Zima Sheria (Disable)</span>
                        </button>
                    @else
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <i data-lucide="toggle-left" class="w-4 h-4"></i>
                            <span>Washa Sheria (Enable)</span>
                        </button>
                    @endif
                </form>
            </div>

            <!-- Sheria ya Kuzuia Mikopo Mingi (Mkopo Mmoja kwa Wakati) -->
            <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Sheria ya Mkopo Mwingine</h4>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $setting->prevent_multiple_active_loans ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        {{ $setting->prevent_multiple_active_loans ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>

                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Washa au zima sharti la kuzuia mkopaji ambaye <strong>bado ana mkopo</strong> kuchukua mkopo mwingine kabla hajamaliza deni lililopo.
                </p>

                <form method="POST" action="{{ route('settings.toggle-prevent-multiple-loans') }}">
                    @csrf
                    @if($setting->prevent_multiple_active_loans)
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <i data-lucide="toggle-right" class="w-4 h-4"></i>
                            <span>Zima Sheria (Disable)</span>
                        </button>
                    @else
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <i data-lucide="toggle-left" class="w-4 h-4"></i>
                            <span>Washa Sheria (Enable)</span>
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
