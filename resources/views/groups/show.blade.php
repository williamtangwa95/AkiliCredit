@extends('layouts.app')

@section('title', "Kikundi: {$group->name}")
@section('header_title', "Kikundi: {$group->name}")
@section('header_subtitle', "Eneo: {$group->location} &bull; Tarehe ya Usajili: " . $group->registered_date->format('d M Y'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('groups.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya vikundi</span>
        </a>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('groups.edit', $group) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                <span>Hariri Kikundi</span>
            </a>
            <form method="POST" action="{{ route('groups.destroy', $group) }}" class="inline-block" onsubmit="return confirm('Una uhakika unataka kufuta kikundi hiki?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold transition-colors cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Futa Kikundi</span>
                </button>
            </form>
            <a href="{{ route('borrowers.create', ['group_id' => $group->id]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Assign Mwanachama Kwenye Kikundi</span>
            </a>
        </div>
    </div>

    <!-- Group Info Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="rounded-3xl bg-white border border-slate-200/90 p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase">Eneo</span>
            <div class="mt-2 text-sm font-extrabold text-slate-900">{{ $group->location }}</div>
        </div>
        <div class="rounded-3xl bg-white border border-slate-200/90 p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase">Tarehe ya Kusajiliwa</span>
            <div class="mt-2 text-sm font-extrabold text-slate-900">{{ $group->registered_date->format('d M Y') }}</div>
        </div>
        <div class="rounded-3xl bg-white border border-slate-200/90 p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase">Wanachama / Kuanzia (Min)</span>
            <div class="mt-2 text-lg font-black {{ $group->borrowers->count() >= $group->min_members ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ $group->borrowers->count() }} / {{ $group->min_members }}
            </div>
        </div>
        <div class="rounded-3xl bg-white border border-slate-200/90 p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase">Hali ya Kikundi</span>
            <div class="mt-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $group->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $group->status }}
                </span>
            </div>
        </div>
    </div>

    <!-- Group Members Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900">Wanachama wa Kikundi ({{ $group->borrowers->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Majina Kamili</th>
                        <th class="px-5 py-3.5">Jina Maarufu</th>
                        <th class="px-5 py-3.5">Simu</th>
                        <th class="px-5 py-3.5">Hali ya Ndoa & Makazi</th>
                        <th class="px-5 py-3.5">Mdhamini</th>
                        <th class="px-5 py-3.5 text-right">Hatua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($group->borrowers as $member)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('borrowers.show', $member) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $member->full_name }}
                                </a>
                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $member->group_role === 'mwenyekiti' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $member->group_role === 'mwenyekiti' ? 'Mwenyekiti' : 'Member' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $member->nickname ?: '-' }}</td>
                            <td class="px-5 py-4 font-medium">{{ $member->phone_number }}</td>
                            <td class="px-5 py-4">
                                <span class="capitalize">{{ $member->marital_status ?: '-' }}</span> &bull;
                                <span class="capitalize">{{ $member->housing_status ?: '-' }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">{{ $member->guarantor_name ?: '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $member->guarantor_phone ?: '' }}</div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('borrowers.show', $member) }}" class="inline-flex px-2.5 py-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold transition-colors">
                                    Angalia
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400 font-medium">
                                Hakuna mwanachama aliyeunganishwa na kikundi hiki bado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
