@extends('layouts.app')

@section('title', 'Usimamizi wa Watumiaji')
@section('header_title', 'Watumiaji & Majukumu (Staff Users)')
@section('header_subtitle', 'Usimamizi wa akaunti za wakurugenzi, wasimamizi, na maafisa mikopo')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-white">Watumiaji wa Mfumo</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                {{ $users->total() }} Watumiaji
            </span>
        </div>
        <a href="{{ route('users.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Ongeza Mtumiaji</span>
        </a>
    </div>

    <!-- Users Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                    <tr>
                        <th class="px-5 py-3.5">Mtumiaji</th>
                        <th class="px-5 py-3.5">Barua Pepe (Email)</th>
                        <th class="px-5 py-3.5">Namba ya Simu</th>
                        <th class="px-5 py-3.5">Cheo & Jukumu</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">Kitendo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-5 py-4 font-bold text-white flex items-center gap-3">
                                <div class="h-9 w-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-bold text-cyan-400 uppercase">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <span>{{ $user->name }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-300">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $user->phone ?: '-' }}</td>
                            <td class="px-5 py-4">
                                <span class="capitalize font-medium text-white">{{ $user->position ?: $user->role }}</span>
                                <div class="text-[10px] text-cyan-400 uppercase font-bold">{{ $user->role }}</div>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $user->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border border-rose-500/30' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('users.edit', $user) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs">
                                    Hariri
                                </a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline-block" onsubmit="return confirm('Futa mtumiaji huyu?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 text-xs">
                                            Futa
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
