@extends('layouts.app')

@section('title', __('Payment History'))
@section('header_title', __('Payment History'))
@section('header_subtitle', 'Orodha kamili ya malipo yote yaliyofanyika kwa ankara za wauzaji')

@section('content')
<div class="space-y-6" x-data="supplierPaymentModalData()">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-900">{{ __('Payment History') }}</h2>
            <p class="text-xs text-slate-500 mt-0.5 font-medium">Muhtasari wa malipo na miamala iliyofanyika</p>
        </div>
        <button
            @click="paymentModalOpen = true"
            id="btn-open-supplier-payment-modal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Fanya Malipo Mapya</span>
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Total Paid Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Payments') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-600 tracking-tight">TZS {{ number_format($filteredTotalPayments) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <i data-lucide="filter" class="w-3 h-3"></i> Imelipwa (Chujio)
                    </span>
                    <span class="text-slate-400">Yote: TZS {{ number_format($overallTotalPayments) }}</span>
                @else
                    <span class="text-slate-500 font-medium">Jumla Kuu ya Malipo</span>
                    <span class="font-bold text-slate-700">{{ $payments->total() }} Miamala</span>
                @endif
            </div>
        </div>

        <!-- 2. Monthly Payments Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('This Month') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">TZS {{ number_format($thisMonthPayments) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Malipo ya {{ date('F Y') }}</span>
                <span class="font-bold text-[rgb(0,102,254)]">Mwezi Huu</span>
            </div>
        </div>

        <!-- 3. Transactions Count Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Transactions') }}</span>
                <div class="h-9 w-9 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-xs">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($payments->total()) }}</span>
                <span class="text-xs font-bold text-slate-400">Miamala</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Rekodi Zilizopatikana</span>
                <span class="font-bold text-indigo-600">{{ $payments->currentPage() }} / {{ $payments->lastPage() ?: 1 }} Kurasa</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('supplier-payments.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
            <div class="relative flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mlipaji, ankara, muuzaji..."
                    class="w-full h-10 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div class="flex items-center">
                <select name="per_page" class="no-search w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>Onyesha 10 kwa ukurasa</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Onyesha 25 kwa ukurasa</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Onyesha 50 kwa ukurasa</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Onyesha 100 kwa ukurasa</option>
                </select>
            </div>

            <div class="flex gap-2 h-10 items-center">
                <button type="submit" class="flex-1 h-10 px-4 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm flex items-center justify-center">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'per_page']))
                <a href="{{ route('supplier-payments.index') }}" class="h-10 px-3 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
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
                                <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold text-xs"><i data-lucide="trash" class="w-3.5 h-3.5"></i></button>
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

        @if($payments->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

    <!-- CREATE SUPPLIER PAYMENT MODAL -->
    <div
        x-show="paymentModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
        <!-- Modal Backdrop -->
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
            @click="paymentModalOpen = false"></div>

        <!-- Modal Dialog -->
        <div
            class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all my-8 z-10"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4">
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Rekodi Malipo ya Ankara</h3>
                        <p class="text-xs text-slate-500 font-medium">Lipa deni lote au awamu ya deni la muuzaji</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="paymentModalOpen = false"
                    class="h-8 w-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 hover:bg-slate-200 flex items-center justify-center transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Body: Form -->
            <div class="p-6 sm:p-8">
                <form
                    id="add-payment-form"
                    method="POST"
                    action="{{ route('supplier-payments.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf

                    <!-- Debt Select -->
                    <div class="space-y-1.5">
                        <label for="modal_debt_id" class="block text-xs font-bold text-slate-700">
                            Chagua Ankara Inayolipwa <span class="text-rose-500">*</span>
                        </label>
                        <select name="debt_id" id="modal_debt_id" x-model="selectedDebtId" required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('debt_id') ? 'border-rose-400' : '' }}">
                            <option value="">-- Tafuta Ankara (Namba, Muuzaji, Salio) --</option>
                            @foreach($unpaidDebts as $debt)
                            <option value="{{ $debt->id }}" {{ (old('debt_id', request('debt_id', $selectedDebt?->id ?? '')) == $debt->id) ? 'selected' : '' }}>
                                {{ $debt->invoice_number }} - {{ $debt->supplier->company }} (Salio: TZS {{ number_format($debt->remaining_amount) }})
                            </option>
                            @endforeach
                        </select>
                        @error('debt_id') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Debt Balance Details Box -->
                    <div x-show="currentDebt" x-cloak class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-xs space-y-1.5 transition-all">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Muuzaji:</span>
                            <strong class="text-slate-900 font-bold" x-text="currentDebt?.supplier?.company"></strong>
                        </div>
                        <div class="flex justify-between items-center pt-1 border-t border-blue-100">
                            <span class="text-slate-500 font-medium">Salio Linalodaiwa:</span>
                            <strong class="text-rose-600 text-sm font-black">TZS <span x-text="Number(currentDebt?.remaining_amount || 0).toLocaleString()"></span></strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Payment Amount -->
                        <div class="space-y-1.5">
                            <label for="modal_amount" class="block text-xs font-bold text-slate-700">
                                Kiasi Kinacholipwa (TZS) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="amount" id="modal_amount"
                                value="{{ old('amount') }}" required
                                class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold {{ $errors->has('amount') ? 'border-rose-400' : '' }}"
                                placeholder="Mfano: 500,000">
                            @error('amount') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Payment Date -->
                        <div class="space-y-1.5">
                            <label for="modal_payment_date" class="block text-xs font-bold text-slate-700">
                                Tarehe ya Malipo <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="payment_date" id="modal_payment_date"
                                value="{{ old('payment_date', date('Y-m-d')) }}" required
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('payment_date') ? 'border-rose-400' : '' }}">
                            @error('payment_date') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>

                        <!-- Payer Name -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_payer_name" class="block text-xs font-bold text-slate-700">
                                Jina la Mlipaji / Aliyetoa Malipo <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="payer_name" id="modal_payer_name"
                                value="{{ old('payer_name', auth()->user()->name) }}" required
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ $errors->has('payer_name') ? 'border-rose-400' : '' }}">
                            @error('payer_name') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label for="modal_description" class="block text-xs font-bold text-slate-700">
                            Maelezo ya Malipo
                        </label>
                        <textarea name="description" id="modal_description" rows="2"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                            placeholder="Mfano: Malipo ya awamu ya kwanza kupitia hundi/benki...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Attachment -->
                    <div class="space-y-1.5">
                        <label for="modal_attachment" class="block text-xs font-bold text-slate-700">
                            Kiambatisho cha Malipo (Risiti / Hundi / Scan)
                        </label>
                        <input type="file" name="attachment" id="modal_attachment" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[rgb(0,102,254)] hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400 font-medium">Inaruhusu PDF, PNG au JPG hadi 10MB</p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="paymentModalOpen = false"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                            Ghairi
                        </button>
                        <button
                            type="submit"
                            id="btn-submit-payment"
                            class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Hifadhi Malipo ya Muuzaji</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END MODAL -->

</div>

<script>
function supplierPaymentModalData() {
    return {
        paymentModalOpen: @json((bool) ($errors->any() || request('open_modal'))),
        selectedDebtId: @json((string) old('debt_id', request('debt_id', $selectedDebt?->id ?? ''))),
        debts: @json($unpaidDebts),
        get currentDebt() {
            return this.debts.find(d => d.id == this.selectedDebtId);
        }
    };
}
</script>
@endsection