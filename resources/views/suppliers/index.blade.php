@extends('layouts.app')

@section('title', 'Orodha ya Wauzaji')
@section('header_title', 'Wauzaji & Wasambazaji (Suppliers)')
@section('header_subtitle', 'Usimamizi wa wauzaji wa vifaa na huduma, ankara zao, na salio la madeni')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-white">Orodha ya Wauzaji</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                {{ $suppliers->total() }} Wauzaji
            </span>
        </div>
        <a href="{{ route('suppliers.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Sajili Muuzaji Mpya</span>
        </a>
    </div>

    <!-- Search Bar -->
    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-500 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta muuzaji kwa jina la kampuni, namba ya simu, TIN..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500">
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Tafuta</button>
        </form>
    </div>

    <!-- Suppliers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($suppliers as $supplier)
            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4 flex flex-col justify-between hover:border-slate-700 transition-colors">
                <div class="space-y-3">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center font-bold text-cyan-400 text-base uppercase">
                                {{ substr($supplier->company, 0, 2) }}
                            </div>
                            <div>
                                <a href="{{ route('suppliers.show', $supplier) }}" class="font-bold text-white hover:text-cyan-400 text-sm block">
                                    {{ $supplier->company }}
                                </a>
                                <span class="text-xs text-slate-400">{{ $supplier->name }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $supplier->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }}">
                            {{ $supplier->status }}
                        </span>
                    </div>

                    <div class="p-3 rounded-2xl bg-slate-950/60 border border-slate-800/80 text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Simu:</span>
                            <span class="text-slate-200">{{ $supplier->phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Akaunti ya Benki:</span>
                            <span class="text-slate-200 truncate max-w-[150px]">{{ $supplier->account_number ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">TIN:</span>
                            <span class="text-slate-200">{{ $supplier->tin_number ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between pt-1 border-t border-slate-800">
                            <span class="text-slate-400">Salio la Deni Linalodaiwa:</span>
                            <span class="text-rose-400 font-extrabold">TZS {{ number_format($supplier->remaining_balance ?: 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs">
                    <a href="{{ route('supplier-debts.create', ['supplier_id' => $supplier->id]) }}" class="text-cyan-400 hover:underline flex items-center gap-1 font-medium">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Ongeza Ankara</span>
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="text-slate-400 hover:text-white p-1" title="Hariri">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-slate-400 hover:text-cyan-400 p-1" title="Tazama">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-500">
                Hakuna muuzaji aliyepatikana.
            </div>
        @endforelse
    </div>

    @if($suppliers->hasPages())
        <div class="p-4 border-t border-slate-800">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
