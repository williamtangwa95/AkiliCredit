@extends('layouts.app')

@section('title', __('Users & Roles'))
@section('header_title', __('Users & Roles'))
@section('header_subtitle', 'Usimamizi wa akaunti za wakurugenzi, wasimamizi, na maafisa mikopo')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Users & Roles') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $users->total() }} Watumiaji
            </span>
        </div>
        <a href="{{ route('users.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Ongeza Mtumiaji</span>
        </a>
    </div>

    <!-- Users Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mtumiaji</th>
                        <th class="px-5 py-3.5">Barua Pepe (Email)</th>
                        <th class="px-5 py-3.5">Namba ya Simu</th>
                        <th class="px-5 py-3.5">Cheo & Jukumu</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900 flex items-center gap-3">
                                <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-xs font-black text-[rgb(0,102,254)] uppercase shadow-sm">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <span>{{ $user->name }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600 font-medium">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-slate-600 font-medium">{{ $user->phone ?: '-' }}</td>
                            <td class="px-5 py-4">
                                <span class="capitalize font-bold text-slate-800">{{ $user->position ?: $user->role }}</span>
                                <div class="text-[10px] text-[rgb(0,102,254)] uppercase font-extrabold">{{ $user->role }}</div>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $user->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('users.edit', $user) }}" class="px-3 py-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold text-xs transition-colors">
                                    {{ __('Edit') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
