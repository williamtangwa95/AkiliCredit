@extends('layouts.app')

@section('title', "Ankara #{$debt->invoice_number}")
@section('header_title', "Ankara ya Muuzaji: {$debt->invoice_number}")
@section('header_subtitle', "Taarifa za mzigo, malipo, na viambatisho kwa ajili ya {$debt->supplier->company}")

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('supplier-debts.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye ankara za wauzaji</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('supplier-debts.edit', $debt) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Hariri Ankara
            </a>
            @if($debt->remaining_amount > 0)
            <a href="{{ route('supplier-payments.create', ['debt_id' => $debt->id]) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Lipa Awamu</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Cards Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Supplier & Cargo -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-3 text-xs shadow-sm font-medium">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="font-bold uppercase tracking-wider text-slate-400">Muuzaji & Usafirishaji</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $debt->urgency_badge_color }}">
                    {{ $debt->urgency_status }}
                </span>
            </div>
            <div><span class="text-slate-400 block text-[11px]">Kampuni ya Muuzaji:</span> <a href="{{ route('suppliers.show', $debt->supplier) }}" class="text-sm font-bold text-slate-900 hover:text-[rgb(0,102,254)]">{{ $debt->supplier->company }}</a></div>
            <div><span class="text-slate-400 block text-[11px]">Mawasiliano:</span> <span class="text-slate-800 font-bold">{{ $debt->supplier->phone }} ({{ $debt->supplier->name }})</span></div>
            <div><span class="text-slate-400 block text-[11px]">Msafirishaji wa Mzigo:</span> <span class="text-slate-700">{{ $debt->cargo_transporter ?: '-' }}</span></div>
            <div><span class="text-slate-400 block text-[11px]">Mpokeaji wa Mzigo:</span> <span class="text-slate-700">{{ $debt->cargo_receiver ?: '-' }}</span></div>
        </div>

        <!-- Financial Breakdown -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-3 text-xs shadow-sm font-medium">
            <div class="border-b border-slate-100 pb-3">
                <span class="font-bold uppercase tracking-wider text-slate-400">Mchanganuo wa Fedha</span>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Jumla ya Ankara:</span> <strong class="text-slate-900 text-sm font-bold">TZS {{ number_format($debt->total_amount) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Kiasi Kilicholipwa:</span> <strong class="text-emerald-600 text-sm font-black">TZS {{ number_format($debt->paid_amount) }}</strong></div>
            <div class="flex justify-between p-3 rounded-2xl bg-rose-50 border border-rose-200"><span class="text-rose-800 font-bold">Salio Linalobakia:</span> <strong class="text-rose-700 text-base font-black">TZS {{ number_format($debt->remaining_amount) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Tarehe ya Ankara:</span> <span class="text-slate-800 font-bold">{{ $debt->invoice_date->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Ukomo (Deadline):</span> <span class="text-[rgb(0,102,254)] font-bold">{{ $debt->deadline_date->format('d M Y') }}</span></div>
        </div>

        <!-- Document Attachment & Notes -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 text-xs shadow-sm font-medium flex flex-col justify-between">
            <div class="space-y-3">
                <div class="border-b border-slate-100 pb-3">
                    <span class="font-bold uppercase tracking-wider text-slate-400">Kiambatisho & Maelezo</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Maelezo:</span>
                    <p class="text-slate-700 mt-1">{{ $debt->description ?: 'Bila maelezo ya ziada.' }}</p>
                </div>
            </div>

            <div>
                @if($debt->attachment_path)
                <a href="{{ asset('storage/' . $debt->attachment_path) }}" target="_blank"
                    class="w-full py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-[rgb(0,102,254)] font-bold text-xs flex items-center justify-center gap-2 transition-colors border border-blue-200">
                    <i data-lucide="paperclip" class="w-4 h-4"></i>
                    <span>Fungua Ankara / PDF Document</span>
                </a>
                @else
                <span class="text-slate-400 text-xs block text-center py-2 bg-slate-50 rounded-xl">Hakuna kiambatisho</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm space-y-4 p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="receipt" class="w-5 h-5 text-emerald-600"></i>
                <span>Malipo Yaliyofanyika kwa Ankara Hii</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mlipaji</th>
                        <th class="px-5 py-3.5">Tarehe</th>
                        <th class="px-5 py-3.5 text-right">Kiasi</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5">Maelezo</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($debt->payments as $payment)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-4 font-bold text-slate-900">{{ $payment->payer_name }}</td>
                        <td class="px-5 py-4 font-medium text-slate-800">{{ $payment->payment_date->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 text-right font-black text-emerald-600 text-sm">TZS {{ number_format($payment->amount) }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $payment->check_status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 font-medium">{{ $payment->description ?: '-' }}</td>
                        <td class="px-5 py-4 text-right">
                            <form method="POST" action="{{ route('supplier-payments.destroy', $payment) }}" onsubmit="return confirm('Je, una uhakika unataka kufuta malipo haya ya TZS {{ number_format($payment->amount) }}? Salio la deni litarejeshwa.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors border border-rose-200 cursor-pointer" title="Futa Malipo">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                            Bado hakuna malipo yaliyorekodiwa kwa ankara hii.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection