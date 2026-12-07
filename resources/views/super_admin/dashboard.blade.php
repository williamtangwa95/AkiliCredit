@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('header_title', 'Dashboard ya Muendeshaji (Super Admin)')
@section('header_subtitle', 'Usimamizi wa biashara za ukopeshaji, wamiliki wa biashara, na takwimu za mfumo')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200/90 p-4 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[rgb(0,102,254)]">Biashara Zote</span>
                <div class="h-8 w-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-xl font-black text-slate-900 tracking-tight">{{ number_format($totalBusinesses) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>Biashara Hai:</span>
                    <span class="text-emerald-600 font-bold">{{ number_format($activeBusinesses) }}</span>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <span class="text-slate-400">Zilizosimamishwa / Inactive:</span>
                <span class="text-amber-600 font-bold">{{ number_format($inactiveBusinesses) }}</span>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200/90 p-4 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Wamiliki (Owners)</span>
                <div class="h-8 w-8 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-xl font-black text-slate-900 tracking-tight">{{ number_format($totalOwners) }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Wamiliki waliosajiliwa</div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <a href="{{ route('super-admin.businesses.create') }}" class="text-[rgb(0,102,254)] hover:underline inline-flex items-center gap-1">
                    <span>+ Sajili Biashara & Mmiliki</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200/90 p-4 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Vikundi Vyote</span>
                <div class="h-8 w-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-xl font-black text-slate-900 tracking-tight">{{ number_format($totalGroups) }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Vikundi katika biashara zote</div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <span class="text-slate-400">Mfumo wa Vikundi</span>
                <span class="text-emerald-600 font-bold">Phase 1</span>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200/90 p-4 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Wakopaji Wote</span>
                <div class="h-8 w-8 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                    <i data-lucide="users-round" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-xl font-black text-slate-900 tracking-tight">{{ number_format($totalBorrowers) }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Wanachama kwenye vikundi</div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <a href="{{ route('super-admin.businesses.index') }}" class="text-[rgb(0,102,254)] hover:underline inline-flex items-center gap-1">
                    <span>Orodha ya Biashara</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Businesses Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="building-2" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                    <span>Biashara Zilizosajiliwa Hivi Karibuni</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Orodha ya biashara za kukopesha fedha na wamiliki wake</p>
            </div>
            <a href="{{ route('super-admin.businesses.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Sajili Biashara & Mmiliki</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Biashara</th>
                        <th class="px-5 py-3.5">Mmiliki (Owner)</th>
                        <th class="px-5 py-3.5">Mawasiliano</th>
                        <th class="px-5 py-3.5 text-center">Vikundi</th>
                        <th class="px-5 py-3.5 text-center">Wakopaji</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">Hatua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBusinesses as $business)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <a href="{{ route('super-admin.businesses.show', $business) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)]">
                                    {{ $business->name }}
                                </a>
                                <div class="text-[11px] text-slate-400">{{ $business->address ?: 'Anwani haijawekwa' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if($business->owner)
                                    <div class="font-bold text-slate-800">{{ $business->owner->name }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        NIDA: {{ $business->owner->nida_number ?: 'Hakuna' }}
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $business->owner?->phone ?: $business->phone ?: '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $business->owner?->email ?: $business->email ?: '-' }}</div>
                            </td>
                            <td class="px-5 py-4 text-center font-bold text-slate-900">{{ $business->groups_count }}</td>
                            <td class="px-5 py-4 text-center font-bold text-[rgb(0,102,254)]">{{ $business->borrowers_count }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $business->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $business->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-1">
                                <a href="{{ route('super-admin.businesses.show', $business) }}" class="inline-flex px-2.5 py-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold transition-colors">
                                    Angalia
                                </a>
                                <a href="{{ route('super-admin.businesses.edit', $business) }}" class="inline-flex px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold transition-colors">
                                    Hariri
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400 font-medium">
                                Hakuna biashara iliyosajiliwa bado. Bofya "Sajili Biashara & Mmiliki" kuanza.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
