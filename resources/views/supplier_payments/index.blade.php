@extends('layouts.app')

@section('title', __('Payment History'))
@section('header_title', __('Payment History'))
@section('header_subtitle', 'Orodha kamili ya malipo yote yaliyofanyika kwa ankara za wauzaji')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-900">{{ __('Payment History') }}</h2>
            <div class="text-xs text-slate-500 mt-0.5 font-medium">Jumla ya Malipo Yote: <strong class="text-emerald-600 font-bold">TZS {{ number_format($totalPayments) }}</strong></div>
        </div>
        <a href="{{ route('supplier-payments.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Fanya Malipo Mapya</span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('supplier-payments.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mlipaji, ankara, muuzaji..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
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
                @if(request()->hasAny(['search', 'per_page']))
                    <a href="{{ route('supplier-payments.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Payments Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mlipaji</th>
                        <th class="px-5 py-3.5">Ankara & Muuzaji</th>
                        <th class="px-5 py-3.5">Tarehe ya Malipo</th>
                        <th class="px-5 py-3.5 text-right">Kiasi Kilicholipwa</th>
                        <th class="px-5 py-3.5 text-center">Hali ya Malipo</th>
                        <th class="px-5 py-3.5">Maelezo</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $payment->payer_name }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('supplier-debts.show', $payment->debt) }}" class="font-bold text-[rgb(0,102,254)] hover:underline">
                                    {{ $payment->debt->invoice_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">{{ $payment->debt->supplier->company }}</div>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="px-5 py-4 text-right font-black text-emerald-600 text-sm">TZS {{ number_format($payment->amount) }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $payment->check_status === 'Full' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-[rgb(0,102,254)] border border-blue-200' }}">
                                    {{ $payment->check_status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 font-medium">{{ $payment->description ?: '-' }}</td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('supplier-payments.destroy', $payment) }}" onsubmit="return confirm('Futa malipo haya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold text-xs">Futa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                                Hakuna rekodi za malipo zilizopatikana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Pagination Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($payments->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $payments->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $payments->lastItem() }}</span> kati ya malipo <span class="font-bold text-slate-800">{{ $payments->total() }}</span>
                @else
                    Hakuna rekodi za malipo
                @endif
            </div>
            <div>
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
