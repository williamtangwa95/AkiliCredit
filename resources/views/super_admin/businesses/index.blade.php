@extends('layouts.app')

@section('title', 'Biashara & Wamiliki')
@section('header_title', 'Biashara za Ukopeshaji & Wamiliki')
@section('header_subtitle', 'Sajili, hariri na simamia biashara zote za kukopesha fedha na wamiliki wake')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">Orodha ya Biashara</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $businesses->total() }} Biashara
            </span>
        </div>
        <a href="{{ route('super-admin.businesses.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Sajili Biashara & Mmiliki</span>
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('super-admin.businesses.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta biashara, mmiliki, simu, email..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>
            <div>
                <select name="status" class="w-full rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 px-3 py-2 font-medium">
                    <option value="">Hali Zote</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[rgb(0,102,254)] text-white text-xs font-bold hover:bg-[#0052cc] transition-colors">
                    Chuja
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('super-admin.businesses.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition-colors">
                        Safisha
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Jina la Biashara</th>
                        <th class="px-5 py-3.5">Mmiliki (Role: Owner)</th>
                        <th class="px-5 py-3.5">Simu & Email</th>
                        <th class="px-5 py-3.5 text-center">Vikundi</th>
                        <th class="px-5 py-3.5 text-center">Wakopaji</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">Hatua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($businesses as $business)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <a href="{{ route('super-admin.businesses.show', $business) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)]">
                                    {{ $business->name }}
                                </a>
                                <div class="text-[11px] text-slate-400">{{ $business->registration_number ?: 'Hakuna Reg #' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if($business->owner)
                                    <div class="font-bold text-slate-800">{{ $business->owner->name }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $business->owner->gender === 'female' ? 'Mwanamke' : 'Mwanaume' }} &bull; NIDA: {{ $business->owner->nida_number ?: 'Hakuna' }}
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
                                Hakuna biashara zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($businesses->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $businesses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
