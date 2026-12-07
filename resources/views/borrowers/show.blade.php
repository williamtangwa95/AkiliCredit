@extends('layouts.app')

@section('title', "Mkopaji: {$borrower->full_name}")
@section('header_title', "Wasifu wa Mkopaji: {$borrower->full_name}")
@section('header_subtitle', "Taarifa binafsi, kikundi, nyaraka za utambulisho (PDF) na historia ya mikopo")

@section('content')
@php
    $totalPayable = (float) $borrower->loans->sum('total_payable_amount');
    $totalPaid = (float) $borrower->loans->sum('total_paid_amount');
    $totalRemain = (float) $borrower->loans->sum('remaining_balance');
    $progressPct = $totalPayable > 0 ? min(100, max(0, ($totalPaid / $totalPayable) * 100)) : 0;
@endphp

<div class="space-y-6">
    <!-- Top Back & Quick Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('borrowers.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wakopaji</span>
        </a>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('borrowers.edit', $borrower) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-xs transition-colors">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                <span>Hariri Wasifu</span>
            </a>
            <a href="{{ route('custom-loans.create', ['borrower_id' => $borrower->id]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Sajili Mkopo Mpya</span>
            </a>
        </div>
    </div>

    <!-- Hero Summary Banner -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-5 sm:p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-[rgb(0,102,254)] to-blue-700 text-white flex items-center justify-center font-black text-lg uppercase shrink-0 shadow-brand">
                {{ substr($borrower->full_name, 0, 2) }}
            </div>
            <div class="min-w-0 space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-black text-slate-900 truncate">{{ $borrower->full_name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $borrower->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $borrower->status }}
                    </span>
                    @if($borrower->group)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $borrower->group_role === 'mwenyekiti' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                            {{ $borrower->group_role === 'mwenyekiti' ? 'Mwenyekiti' : 'Member' }}
                        </span>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 font-medium">
                    <span class="inline-flex items-center gap-1">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                        <strong class="text-slate-700">{{ $borrower->phone_number }}</strong>
                    </span>
                    @if($borrower->group)
                        <a href="{{ route('groups.show', $borrower->group) }}" class="inline-flex items-center gap-1 text-[rgb(0,102,254)] font-bold hover:underline">
                            <i data-lucide="users" class="w-3.5 h-3.5"></i>
                            <span>{{ $borrower->group->name }} ({{ $borrower->group->location }})</span>
                        </a>
                    @else
                        <span class="text-slate-400 italic">Hajaunganishwa na kikundi</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0 border-t md:border-t-0 pt-3 md:pt-0 border-slate-100">
            <div class="text-left md:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Alisajiliwa Tarehe</span>
                <span class="text-xs font-extrabold text-slate-800">{{ $borrower->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Profile Overview Cards (Balanced 3-Column Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
        <!-- Card 1: Personal KYC Details -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                            <i data-lucide="id-card" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Taarifa Binafsi</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">KYC</span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Jina Maarufu</span>
                        <span class="font-bold text-slate-800">{{ $borrower->nickname ?: '-' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Hali ya Ndoa</span>
                        <span class="font-bold text-slate-800 capitalize">{{ $borrower->marital_status ?: '-' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Hali ya Makazi</span>
                        <span class="font-bold text-slate-800 capitalize">{{ $borrower->housing_status ?: '-' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Barua Pepe</span>
                        <span class="font-semibold text-slate-700 truncate block" title="{{ $borrower->email }}">{{ $borrower->email ?: 'Hakuna' }}</span>
                    </div>
                    <div class="col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Kitambulisho (NIDA / Mpiga Kura)</span>
                        <span class="font-mono font-bold text-slate-900 break-all">{{ $borrower->national_id_nin ?: 'Hakuna' }}</span>
                    </div>
                    <div class="col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Anwani ya Makazi</span>
                        <span class="font-semibold text-slate-700">{{ $borrower->physical_address ?: 'Hakuna' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Permanent Identity PDFs -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                            <i data-lucide="folder-check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Nyaraka za Utambulisho</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">PDF</span>
                </div>

                @php
                    $docs = [
                        'id_document' => [
                            'label' => 'Copy ya Kitambulisho',
                            'sub' => 'NIDA / Mpiga Kura (PDF)',
                            'path' => $borrower->id_document_pdf,
                        ],
                        'local_gov_letter' => [
                            'label' => 'Barua ya Mwenyekiti wa Mtaa',
                            'sub' => 'Utambulisho wa makazi (PDF)',
                            'path' => $borrower->local_gov_letter_pdf,
                        ],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach($docs as $type => $doc)
                        @if($doc['path'])
                            <a href="{{ route('borrowers.attachment', [$borrower, $type]) }}" target="_blank"
                               class="group flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-blue-50/60 hover:bg-blue-50 border border-blue-200/80 transition-all">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-10 w-10 rounded-xl bg-white border border-blue-200 flex items-center justify-center text-rose-600 font-black text-[10px] shrink-0">PDF</div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 truncate">{{ $doc['label'] }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $doc['sub'] }}</div>
                                    </div>
                                </div>
                                <i data-lucide="external-link" class="w-4 h-4 text-[rgb(0,102,254)] shrink-0 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                        @else
                            <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-10 w-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 font-black text-[10px] shrink-0">PDF</div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-700 truncate">{{ $doc['label'] }}</div>
                                        <div class="text-[11px] text-slate-400 italic">Haijapakiwa</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 flex items-start gap-2">
                <i data-lucide="info" class="w-3.5 h-3.5 text-[rgb(0,102,254)] shrink-0 mt-0.5"></i>
                <span>Dhamana, fomu ya mkopo, na mdhamini hurekodiwa kwenye kila mkopo husika.</span>
            </div>
        </div>

        <!-- Card 3: Financial Stats -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between gap-4 md:col-span-2 xl:col-span-1">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Takwimu za Mikopo</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $borrower->loans->count() }} Mikopo
                    </span>
                </div>

                <div class="space-y-3 text-xs font-medium">
                    <div class="flex justify-between items-center p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-500">Jumla Alizokopa:</span>
                        <strong class="text-slate-900 font-extrabold">TZS {{ number_format($totalPayable) }}</strong>
                    </div>
                    <div class="flex justify-between items-center p-3 rounded-xl bg-emerald-50/50 border border-emerald-100">
                        <span class="text-emerald-700 font-semibold">Kiasi Kilicholipwa:</span>
                        <strong class="text-emerald-600 font-extrabold">TZS {{ number_format($totalPaid) }}</strong>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold mb-1.5">
                        <span class="text-slate-500">Maendeleo ya Marejesho</span>
                        <span class="text-[rgb(0,102,254)]">{{ number_format($progressPct, 1) }}%</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[rgb(0,102,254)] to-emerald-500 transition-all" style="width: {{ $progressPct }}%"></div>
                    </div>
                </div>

                <div class="flex justify-between items-center p-3.5 rounded-2xl bg-amber-50 border border-amber-200">
                    <span class="text-amber-800 font-bold text-xs">Salio Linalodaiwa:</span>
                    <strong class="text-amber-700 text-base font-black">TZS {{ number_format($totalRemain) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Loans History Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="hand-coins" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                <span>Historia ya Mikopo ya Mteja Huyu</span>
            </h3>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $borrower->loans->count() }} Mikopo
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Namba ya Mkopo</th>
                        <th class="px-5 py-3.5">Muda & Awamu</th>
                        <th class="px-5 py-3.5">Mdhamini</th>
                        <th class="px-5 py-3.5 text-right">Kiasi</th>
                        <th class="px-5 py-3.5 text-right">Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-right">Salio</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrower->loans as $loan)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="text-[rgb(0,102,254)] hover:underline">
                                    {{ $loan->loan_code }}
                                </a>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $loan->total_installments }} Awamu ({{ $loan->installment_frequency }})</td>
                            <td class="px-5 py-4 text-slate-600">{{ $loan->guarantor_name ?: '-' }}</td>
                            <td class="px-5 py-4 text-right font-bold text-slate-900">TZS {{ number_format($loan->total_payable_amount) }}</td>
                            <td class="px-5 py-4 text-right font-bold text-emerald-600">TZS {{ number_format($loan->total_paid_amount) }}</td>
                            <td class="px-5 py-4 text-right font-black text-amber-700">TZS {{ number_format($loan->remaining_balance) }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $loan->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                                    {{ $loan->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('custom-loans.show', $loan) }}" class="inline-flex p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 font-bold text-xs transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-400 font-medium">
                                Mkopaji huyu hajachukua mkopo wowote bado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
