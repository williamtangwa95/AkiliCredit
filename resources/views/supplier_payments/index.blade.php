@extends('layouts.app')

@section('title', 'Historia ya Malipo ya Wauzaji')
@section('header_title', 'Historia ya Malipo ya Wauzaji')
@section('header_subtitle', 'Orodha kamili ya malipo yote yaliyofanyika kwa ankara za wauzaji')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-white">Historia ya Malipo</h2>
            <div class="text-xs text-slate-400 mt-0.5">Jumla ya Malipo Yote: <strong class="text-emerald-400 font-bold">TZS {{ number_format($totalPayments) }}</strong></div>
        </div>
        <a href="{{ route('supplier-payments.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Fanya Malipo Mapya</span>
        </a>
    </div>

    <!-- Payments Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800 text-[11px]">
                    <tr>
                        <th class="px-5 py-3.5">Mlipaji</th>
                        <th class="px-5 py-3.5">Ankara & Muuzaji</th>
                        <th class="px-5 py-3.5">Tarehe ya Malipo</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-center">Hali ya Malipo</th>
                        <th class="px-5 py-3.5">Maelezo</th>
                        <th class="px-5 py-3.5 text-right">Kitendo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-5 py-4 font-bold text-white">{{ $payment->payer_name }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('supplier-debts.show', $payment->debt) }}" class="font-semibold text-cyan-400 hover:underline">
                                    {{ $payment->debt->invoice_number }}
                                </a>
                                <div class="text-[10px] text-slate-400">{{ $payment->debt->supplier->company }}</div>
                            </td>
                            <td class="px-5 py-4 text-slate-300">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="px-5 py-4 text-right font-extrabold text-emerald-400">TZS {{ number_format($payment->amount) }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $payment->check_status === 'Full' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/10 text-blue-400 border border-blue-500/30' }}">
                                    {{ $payment->check_status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-400">{{ $payment->description ?: '-' }}</td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('supplier-payments.destroy', $payment) }}" onsubmit="return confirm('Futa malipo haya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs">Futa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                Hakuna rekodi za malipo zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
