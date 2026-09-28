@extends('layouts.app')

@section('title', __('Borrowers List'))
@section('header_title', __('Borrowers'))
@section('header_subtitle', 'Usimamizi wa taarifa za wakopaji, mawasiliano, na hali ya mikopo')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Borrowers List') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $borrowers->total() }} {{ __('Borrowers') }}
            </span>
        </div>
        <a href="{{ route('borrowers.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Sajili Mkopaji Mpya</span>
        </a>
    </div>

    <!-- Search Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('borrowers.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mkopaji kwa jina, simu, NIDA..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm">Tafuta</button>
        </form>
    </div>

    <!-- Borrowers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($borrowers as $borrower)
            <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition-all space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 flex items-center justify-center font-black text-[rgb(0,102,254)] text-base uppercase">
                                {{ substr($borrower->full_name, 0, 2) }}
                            </div>
                            <div>
                                <a href="{{ route('borrowers.show', $borrower) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)] text-sm block">
                                    {{ $borrower->full_name }}
                                </a>
                                <span class="text-xs text-slate-500 font-medium">{{ $borrower->phone_number }}</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $borrower->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $borrower->status }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1.5 font-medium">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Mikopo Hai:</span>
                            <span class="font-bold text-slate-800">{{ $borrower->loans->where('status', '!=', 'Completed')->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Baki Inayodaiwa:</span>
                            <span class="font-black text-amber-700">TZS {{ number_format($borrower->loans->where('status', '!=', 'Completed')->sum('remaining_balance')) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="{{ route('borrowers.show', $borrower) }}" class="font-bold text-[rgb(0,102,254)] hover:underline flex items-center gap-1">
                        <span>Tazama Rekodi</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                    <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] transition-colors">
                        + Sajili Mkopo
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-400 text-xs bg-white rounded-3xl border border-slate-200/80">
                Hakuna wakopaji waliosajiliwa bado.
            </div>
        @endforelse
    </div>

    @if($borrowers->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-slate-200/90">
            {{ $borrowers->links() }}
        </div>
    @endif
</div>
@endsection
