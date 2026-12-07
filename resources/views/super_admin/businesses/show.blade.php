@extends('layouts.app')

@section('title', $business->name)
@section('header_title', "Biashara: {$business->name}")
@section('header_subtitle', 'Taarifa za biashara, mmiliki wake, na vikundi vilivyosajiliwa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('super-admin.businesses.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya biashara</span>
        </a>
        <a href="{{ route('super-admin.businesses.edit', $business) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="pencil" class="w-4 h-4"></i>
            <span>Hariri Biashara & Mmiliki</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Business Details -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4 text-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Taarifa za Biashara</h3>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $business->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $business->status }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><span class="text-slate-400 block text-[11px]">Jina la Biashara</span><strong class="text-slate-900">{{ $business->name }}</strong></div>
                <div><span class="text-slate-400 block text-[11px]">Namba ya Usajili</span><strong class="text-slate-800">{{ $business->registration_number ?: 'Hakuna' }}</strong></div>
                <div><span class="text-slate-400 block text-[11px]">Simu</span><strong class="text-slate-800">{{ $business->phone ?: 'Hakuna' }}</strong></div>
                <div><span class="text-slate-400 block text-[11px]">Email</span><strong class="text-slate-800">{{ $business->email ?: 'Hakuna' }}</strong></div>
                <div class="col-span-2"><span class="text-slate-400 block text-[11px]">Anwani / Eneo</span><strong class="text-slate-800">{{ $business->address ?: 'Hakuna' }}</strong></div>
            </div>
        </div>

        <!-- Owner Details -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4 text-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900">Taarifa za Mmiliki</h3>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                    Role: {{ $business->owner?->role ?? 'owner' }}
                </span>
            </div>
            @if($business->owner)
                <div class="grid grid-cols-2 gap-3">
                    <div><span class="text-slate-400 block text-[11px]">Jina la Kwanza</span><strong class="text-slate-900">{{ $business->owner->first_name ?: $business->owner->name }}</strong></div>
                    <div><span class="text-slate-400 block text-[11px]">Jina la Mwisho</span><strong class="text-slate-900">{{ $business->owner->last_name ?: '-' }}</strong></div>
                    <div><span class="text-slate-400 block text-[11px]">Jinsia</span><strong class="text-slate-800">{{ $business->owner->gender === 'female' ? 'Mwanamke' : 'Mwanaume' }}</strong></div>
                    <div><span class="text-slate-400 block text-[11px]">Namba ya Simu</span><strong class="text-slate-800">{{ $business->owner->phone ?: '-' }}</strong></div>
                    <div><span class="text-slate-400 block text-[11px]">Namba ya NIDA</span><strong class="text-slate-800">{{ $business->owner->nida_number ?: 'Hakuna' }}</strong></div>
                    <div><span class="text-slate-400 block text-[11px]">Barua Pepe (Email)</span><strong class="text-slate-800">{{ $business->owner->email }}</strong></div>
                </div>
            @else
                <p class="text-slate-400">Hakuna mmiliki aliyeunganishwa.</p>
            @endif
        </div>
    </div>

    <!-- Groups under this business -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-900">Vikundi Vilivyosajiliwa Chini ya Biashara Hii ({{ $business->groups->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Jina la Kikundi</th>
                        <th class="px-5 py-3.5">Eneo</th>
                        <th class="px-5 py-3.5">Tarehe ya Usajili</th>
                        <th class="px-5 py-3.5 text-center">Wanachama (Min)</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($business->groups as $group)
                        <tr>
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $group->name }}</td>
                            <td class="px-5 py-4">{{ $group->location }}</td>
                            <td class="px-5 py-4">{{ $group->registered_date->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-center font-bold">{{ $group->borrowers_count }} / {{ $group->min_members }}</td>
                            <td class="px-5 py-4 text-center uppercase text-[10px] font-bold">{{ $group->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">Biashara hii haijasajili kikundi chochote bado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
