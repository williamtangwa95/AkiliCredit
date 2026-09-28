@extends('layouts.app')

@section('title', "Ankara #{$debt->invoice_number}")
@section('header_title', "Ankara ya Muuzaji: {$debt->invoice_number}")
@section('header_subtitle', "Taarifa za mzigo, malipo, na viambatisho kwa ajili ya {$debt->supplier->company}")

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara za wauzaji</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('supplier-debts.edit', $debt) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">
                Hariri Ankara
            </a>
            @if($debt->remaining_amount > 0)
                <a href="{{ route('supplier-payments.create', ['debt_id' => $debt->id]) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Lipa Awamu</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Cards Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Supplier & Cargo -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3 text-xs">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="font-bold uppercase tracking-wider text-slate-400">Muuzaji & Usafirishaji</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $debt->urgency_badge_color }}">
                    {{ $debt->urgency_status }}
                </span>
            </div>
            <div><span class="text-slate-500 block">Kampuni ya Muuzaji:</span> <a href="{{ route('suppliers.show', $debt->supplier) }}" class="text-sm font-bold text-white hover:text-cyan-400">{{ $debt->supplier->company }}</a></div>
            <div><span class="text-slate-500 block">Mawasiliano:</span> <span class="text-slate-200">{{ $debt->supplier->phone }} ({{ $debt->supplier->name }})</span></div>
            <div><span class="text-slate-500 block">Msafirishaji wa Mzigo:</span> <span class="text-slate-200">{{ $debt->cargo_transporter ?: '-' }}</span></div>
            <div><span class="text-slate-500 block">Mpokeaji wa Mzigo:</span> <span class="text-slate-200">{{ $debt->cargo_receiver ?: '-' }}</span></div>
        </div>

        <!-- Financial Breakdown -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-3 text-xs">
            <div class="border-b border-slate-800 pb-3">
                <span class="font-bold uppercase tracking-wider text-slate-400">Mchanganuo wa Fedha</span>
            </div>
            <div class="flex justify-between"><span class="text-slate-400">Jumla ya Ankara:</span> <strong class="text-white text-sm">TZS {{ number_format($debt->total_amount) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Kiasi Kilicholipwa:</span> <strong class="text-emerald-400 text-sm">TZS {{ number_format($debt->paid_amount) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Salio Linalobakia:</span> <strong class="text-rose-400 text-base">TZS {{ number_format($debt->remaining_amount) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-400">Tarehe ya Ankara:</span> <span class="text-slate-200">{{ $debt->invoice_date->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Ukomo (Deadline):</span> <span class="text-cyan-400 font-semibold">{{ $debt->deadline_date->format('d M Y') }}</span></div>
        </div>

        <!-- Document Attachment & Notes -->
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-4 text-xs flex flex-col justify-between">
            <div class="space-y-3">
                <div class="border-b border-slate-800 pb-3">
                    <span class="font-bold uppercase tracking-wider text-slate-400">Kiambatisho & Maelezo</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Maelezo:</span>
                    <p class="text-slate-300 mt-1">{{ $debt->description ?: 'Bila maelezo ya ziada.' }}</p>
                </div>
            </div>

            <div>
                @if($debt->attachment_path)
                    <a href="{{ asset('storage/' . $debt->attachment_path) }}" target="_blank"
                       class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-cyan-400 font-semibold flex items-center justify-center gap-2 transition-colors">
                        <i data-lucide="paperclip" class="w-4 h-4"></i>
                        <span>Fungua Kiambatisho (PDF)</span>
                    </a>
                @else
                    <div class="p-3 rounded-xl bg-slate-950/60 border border-slate-800/80 text-slate-500 text-center">
                        Hakuna kiambatisho kilichowekwa
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment History -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i data-lucide="receipt-text" class="w-5 h-5 text-emerald-400"></i>
            <span>Malipo Yaliyofanyika kwa Ankara Hii</span>
        </h3>

        @if($debt->payments->isEmpty())
            <div class="py-8 text-center text-slate-500 text-xs">
                Hakuna malipo yaliyorekodiwa bado kwa ankara hii.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Mlipaji</th>
                            <th class="px-5 py-3">Tarehe ya Malipo</th>
                            <th class="px-5 py-3 text-right">Kiasi Kilicholipwa</th>
                            <th class="px-5 py-3 text-center">Aina ya Malipo</th>
                            <th class="px-5 py-3">Maelezo</th>
                            <th class="px-5 py-3 text-center">Kiambatisho</th>
                            <th class="px-5 py-3 text-right">Kitendo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($debt->payments as $payment)
                            <tr class="hover:bg-slate-800/30">
                                <td class="px-5 py-3.5 font-bold text-white">{{ $payment->payer_name }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-emerald-400">TZS {{ number_format($payment->amount) }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $payment->check_status === 'Full' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/10 text-blue-400 border border-blue-500/30' }}">
                                        {{ $payment->check_status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-400">{{ $payment->description ?: '-' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($payment->attachment_path)
                                        <a href="{{ asset('storage/' . $payment->attachment_path) }}" target="_blank" class="text-cyan-400 hover:underline">PDF</a>
                                    @else
                                        <span class="text-slate-600">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('supplier-payments.destroy', $payment) }}" onsubmit="return confirm('Una uhakika unataka kufuta malipo haya? Salio la deni litarudishwa.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs">Futa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
