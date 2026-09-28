@extends('layouts.app')

@section('title', __('Borrowers List'))
@section('header_title', __('Borrowers'))
@section('header_subtitle', 'Orodha kamili ya wakopaji, taarifa za mawasiliano, mikopo yao, na salio linalodaiwa')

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
        <div class="flex items-center gap-3">
            <a href="{{ route('borrowers.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Sajili Mkopaji Mpya</span>
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Total Borrowers Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jumla ya Wakopaji</span>
                <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($totalBorrowersCount) }}</span>
                <span class="text-xs text-slate-500 font-semibold">Wakopaji</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-[rgb(0,102,254)]">
                        <i data-lucide="filter" class="w-3 h-3"></i> Orodha Iliyochujwa
                    </span>
                    <span class="text-slate-400">Yote: {{ $overallBorrowersCount }}</span>
                @else
                    <span class="text-slate-500 font-medium">Wakopaji Waliosajiliwa</span>
                    <span class="font-bold text-emerald-600">Hai & Tayari</span>
                @endif
            </div>
        </div>

        <!-- 2. Total Active Loans Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mikopo Iliyokopwa</span>
                <div class="h-9 w-9 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
                    <i data-lucide="hand-coins" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-600 tracking-tight">TZS {{ number_format($borrowers->sum('total_borrowed')) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Kiasi Kilicholipwa</span>
                <span class="font-bold text-emerald-600">TZS {{ number_format($borrowers->sum('total_paid')) }}</span>
            </div>
        </div>

        <!-- 3. Outstanding Balance Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Salio Linalodaiwa</span>
                <div class="h-9 w-9 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-xs">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-amber-700 tracking-tight">TZS {{ number_format($borrowers->sum('total_balance')) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Baki Inayosubiriwa</span>
                <span class="font-bold text-amber-700">Madeni Yasiyolipwa</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('borrowers.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mkopaji kwa jina, simu, NIDA..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div>
                <select name="status" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="">{{ __('Status') }}: {{ __('All') ?? 'Zote' }}</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active (Inafanya kazi)</option>
                    <option value="Blacklisted" {{ request('status') == 'Blacklisted' ? 'selected' : '' }}>Blacklisted (Amezuiliwa)</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive (Haifanyi kazi)</option>
                </select>
            </div>

            <div>
                <select name="per_page" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>Onyesha 10 kwa ukurasa</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Onyesha 25 kwa ukurasa</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Onyesha 50 kwa ukurasa</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Onyesha 100 kwa ukurasa</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'status', 'per_page']))
                    <a href="{{ route('borrowers.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Borrowers Data Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mkopaji</th>
                        <th class="px-5 py-3.5">Mawasiliano</th>
                        <th class="px-5 py-3.5">Kitambulisho (NIDA)</th>
                        <th class="px-5 py-3.5 text-center">Mikopo</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Total Amount') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Amount Paid') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Remaining Balance') }}</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrowers as $borrower)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Borrower Name & Avatar -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center font-black text-[rgb(0,102,254)] text-xs uppercase shrink-0 shadow-xs">
                                        {{ substr($borrower->full_name, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('borrowers.show', $borrower) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)] text-sm block">
                                            {{ $borrower->full_name }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 font-medium">Alisajiliwa {{ $borrower->created_at ? $borrower->created_at->format('d/m/Y') : '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact Info -->
                            <td class="px-5 py-4">
                                <a href="tel:{{ $borrower->phone_number }}" class="font-semibold text-slate-800 hover:text-[rgb(0,102,254)] flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                    <span>{{ $borrower->phone_number }}</span>
                                </a>
                                @if($borrower->email)
                                    <div class="text-[11px] text-slate-500 truncate max-w-[160px]">{{ $borrower->email }}</div>
                                @endif
                                @if($borrower->physical_address)
                                    <div class="text-[10px] text-slate-400 truncate max-w-[160px]">{{ $borrower->physical_address }}</div>
                                @endif
                            </td>

                            <!-- NIDA / NIN -->
                            <td class="px-5 py-4">
                                @if($borrower->national_id_nin)
                                    <span class="font-mono text-xs font-bold text-slate-800 bg-slate-100 px-2 py-1 rounded-lg border border-slate-200/80">
                                        {{ $borrower->national_id_nin }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">Bila NIDA</span>
                                @endif
                            </td>

                            <!-- Loans Count -->
                            <td class="px-5 py-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($borrower->active_loans_count > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            {{ $borrower->active_loans_count }} Hai
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            0 Hai
                                        </span>
                                    @endif
                                    <span class="text-[11px] text-slate-400">({{ $borrower->total_loans_count }} Yote)</span>
                                </div>
                            </td>

                            <!-- Total Borrowed Amount -->
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($borrower->total_borrowed ?? 0) }}
                            </td>

                            <!-- Amount Paid -->
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($borrower->total_paid ?? 0) }}
                            </td>

                            <!-- Remaining Balance -->
                            <td class="px-5 py-4 text-right font-black {{ ($borrower->total_balance ?? 0) > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                                TZS {{ number_format($borrower->total_balance ?? 0) }}
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 text-center">
                                @if($borrower->status === 'Active')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Active
                                    </span>
                                @elseif($borrower->status === 'Blacklisted')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Blacklisted
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $borrower->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('borrowers.show', $borrower) }}" 
                                       title="Tazama Taarifa"
                                       class="p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-[rgb(0,102,254)] hover:text-white transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}" 
                                       title="Sajili Mkopo Mpya"
                                       class="p-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white transition-colors">
                                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('borrowers.edit', $borrower) }}" 
                                       title="Hariri Taarifa"
                                       class="p-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-400 text-xs">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                                        <i data-lucide="users" class="w-6 h-6"></i>
                                    </div>
                                    <p class="font-semibold text-slate-600">Hakuna wakopaji walioonekana.</p>
                                    <p class="text-[11px] text-slate-400">Jaribu kubadilisha vigezo vya utafutaji au sajili mkopaji mpya.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Pagination Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($borrowers->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $borrowers->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $borrowers->lastItem() }}</span> kati ya rekodi <span class="font-bold text-slate-800">{{ $borrowers->total() }}</span>
                @else
                    Hakuna rekodi zilizopatikana
                @endif
            </div>
            <div>
                {{ $borrowers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

