@extends('layouts.app')

@section('title', 'Orodha ya Wakopaji')
@section('header_title', 'Orodha ya Wakopaji (Borrowers Directory)')
@section('header_subtitle', 'Usimamizi wa taarifa za wakopaji, mawasiliano, na hali ya mikopo')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-white">Orodha ya Wakopaji</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                {{ $borrowers->total() }} Wakopaji
            </span>
        </div>
        <a href="{{ route('borrowers.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Sajili Mkopaji Mpya</span>
        </a>
    </div>

    <!-- Search Bar -->
    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
        <form method="GET" action="{{ route('borrowers.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-500 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mkopaji kwa jina, nambari ya simu, NIDA..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Tafuta</button>
        </form>
    </div>

    <!-- Borrowers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($borrowers as $borrower)
            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4 flex flex-col justify-between hover:border-slate-700 transition-colors">
                <div class="space-y-3">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center font-bold text-amber-400 text-base uppercase">
                                {{ substr($borrower->full_name, 0, 2) }}
                            </div>
                            <div>
                                <a href="{{ route('borrowers.show', $borrower) }}" class="font-bold text-white hover:text-amber-400 text-sm block">
                                    {{ $borrower->full_name }}
                                </a>
                                <span class="text-xs text-slate-400">{{ $borrower->phone_number }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $borrower->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }}">
                            {{ $borrower->status }}
                        </span>
                    </div>

                    <div class="p-3 rounded-2xl bg-slate-950/60 border border-slate-800/80 text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Mikopo Hai:</span>
                            <span class="text-white font-semibold">{{ $borrower->active_loans_count }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Jumla Iliyokopwa:</span>
                            <span class="text-slate-200">TZS {{ number_format($borrower->total_borrowed ?: 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Salio Linalodaiwa:</span>
                            <span class="text-amber-300 font-bold">TZS {{ number_format($borrower->total_balance ?: 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs">
                    <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}" class="text-amber-400 hover:underline flex items-center gap-1 font-medium">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Toa Mkopo</span>
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('borrowers.edit', $borrower) }}" class="text-slate-400 hover:text-white p-1" title="Hariri">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('borrowers.show', $borrower) }}" class="text-slate-400 hover:text-cyan-400 p-1" title="Tazama">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-500">
                Hakuna mkopaji aliyepatikana.
            </div>
        @endforelse
    </div>

    @if($borrowers->hasPages())
        <div class="p-4 border-t border-slate-800">
            {{ $borrowers->links() }}
        </div>
    @endif
</div>
@endsection
