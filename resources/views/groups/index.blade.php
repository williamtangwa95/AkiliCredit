@extends('layouts.app')

@section('title', 'Vikundi (Groups)')
@section('header_title', 'Vikundi vya Wakopaji')
@section('header_subtitle', 'Sajili vikundi, simamia maeneo yao, idadi ya wanachama (min: 5), na hali ya kikundi')

@section('content')
<div class="space-y-6" x-data="{ showCreateGroupModal: {{ $errors->any() ? 'true' : 'false' }} }">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">Orodha ya Vikundi</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $groups->total() }} Vikundi
            </span>
        </div>
        <button type="button" @click="showCreateGroupModal = true; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Sajili Kikundi Kipya</span>
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200/90 p-3.5 shadow-sm">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jumla ya Vikundi</span>
            <div class="mt-2 text-lg font-black text-slate-900">{{ number_format($totalGroups) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/90 p-3.5 shadow-sm">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Vikundi Hai (Active)</span>
            <div class="mt-2 text-lg font-black text-emerald-600">{{ number_format($activeGroups) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/90 p-3.5 shadow-sm">
            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Paused / Inactive</span>
            <div class="mt-2 text-lg font-black text-amber-600">{{ number_format($pausedOrInactiveGroups) }}</div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('groups.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta jina la kikundi au eneo..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>
            <div>
                <select name="status" class="w-full rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 px-3 py-2 font-medium">
                    <option value="">Hali Zote</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[rgb(0,102,254)] text-white text-xs font-bold hover:bg-[#0052cc] transition-colors">
                    Chuja
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('groups.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition-colors">
                        Safisha
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Groups Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Jina la Kikundi</th>
                        <th class="px-5 py-3.5">Eneo (Location)</th>
                        <th class="px-5 py-3.5">Tarehe ya Kusajiliwa</th>
                        <th class="px-5 py-3.5 text-center">Wanachama / Kuanzia (Min)</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">Hatua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($groups as $group)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('groups.show', $group) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $group->name }}
                                </a>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-700">{{ $group->location }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $group->registered_date->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $group->meetsMinimumMembers() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $group->borrowers_count }} / {{ $group->min_members }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                @php
                                    $badgeClass = match($group->status) {
                                        'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'paused' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-rose-50 text-rose-700 border-rose-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border {{ $badgeClass }}">
                                    {{ $group->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('groups.show', $group) }}" title="Angalia Kikundi" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold transition-colors">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Angalia</span>
                                    </a>
                                    <a href="{{ route('groups.edit', $group) }}" title="Hariri Kikundi" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold transition-colors">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Hariri</span>
                                    </a>
                                    <form method="POST" action="{{ route('groups.destroy', $group) }}" class="inline-block" onsubmit="return confirm('Una uhakika unataka kufuta kikundi hiki?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Futa Kikundi" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold transition-colors cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            <span>Futa</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400 font-medium">
                                Hakuna vikundi vilivyosajiliwa bado. Bofya "Sajili Kikundi Kipya" kuanza.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($groups->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $groups->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE GROUP POPUP MODAL -->
    <div x-show="showCreateGroupModal" x-cloak @keydown.escape.window="showCreateGroupModal = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
        <div @click="showCreateGroupModal = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-2xl max-h-[90vh] flex flex-col rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Sajili Kikundi Kipya</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Jaza taarifa za kikundi cha wakopaji (wanachama wa kuanzia angalau 5)</p>
                    </div>
                </div>
                <button type="button" @click="showCreateGroupModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('groups.store') }}" class="p-6 space-y-5 overflow-y-auto">
                @csrf

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                        <p class="font-bold">Kuna hitilafu:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kikundi *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Mfano: Kikundi cha Amani"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Eneo Wanalotokea / Kupatikana *</label>
                        <input type="text" name="location" value="{{ old('location') }}" required
                               placeholder="Mfano: Msamvu, Morogoro"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tarehe ya Kusajiliwa *</label>
                        <input type="date" name="registered_date" value="{{ old('registered_date', now()->format('Y-m-d')) }}" required
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Idadi ya Wanachama wa Kuanzia (Min: 5) *</label>
                        <input type="number" name="min_members" value="{{ old('min_members', 5) }}" min="5" required
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Kikundi *</label>
                        <select name="status" required class="no-search w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="paused" {{ old('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Maelezo ya Ziada (Hiari)</label>
                        <textarea name="notes" rows="3" placeholder="Maelezo yoyote muhimu kuhusu kikundi..."
                                  class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)]">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showCreateGroupModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        Ghairi
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all cursor-pointer">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Sajili Kikundi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
