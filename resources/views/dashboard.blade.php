@extends('layouts.app')

@section('title', __('Main Dashboard'))
@section('header_title', __('Dashboard'))
@section('header_subtitle', __('Overview & Financial Metrics'))

@section('content')
<div class="space-y-6 sm:space-y-8" x-data="{ tab: 'overview' }">

    <!-- 1. Top High-Level Dual Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Card 1: Madeni ya Wauzaji (Accounts Payable) -->
        <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600">{{ __('Accounts Payable') }}</span>
                <div class="h-11 w-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">TZS {{ number_format($totalSupplierRemain) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>{{ __('Amount Paid') }}:</span>
                    <span class="text-emerald-600 font-bold">TZS {{ number_format($totalSupplierPaid) }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                <span>{{ __('Total Amount') }}:</span>
                <span class="text-slate-700 font-bold">TZS {{ number_format($totalSupplierDebt) }}</span>
            </div>
        </div>

        <!-- Card 2: Madeni ya Mikopo (Accounts Receivable) -->
        <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">{{ __('Accounts Receivable') }}</span>
                <div class="h-11 w-11 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <i data-lucide="hand-coins" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">TZS {{ number_format($totalReceivableBalance) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>{{ __('Amount Paid') }}:</span>
                    <span class="text-emerald-600 font-bold">TZS {{ number_format($totalCollected) }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                <span>{{ __('Total Amount Given') }}:</span>
                <span class="text-slate-700 font-bold">TZS {{ number_format($totalLent) }}</span>
            </div>
        </div>

        <!-- Card 3: Wakopaji & Mikopo Hai -->
        <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[rgb(0,102,254)]">{{ __('Borrowers') }}</span>
                <div class="h-11 w-11 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)]">
                    <i data-lucide="users-round" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $activeLoansCount }} <span class="text-sm font-semibold text-slate-400">Loans</span></div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>{{ __('Borrowers List') }}:</span>
                    <span class="text-[rgb(0,102,254)] font-bold">{{ $totalBorrowers }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <a href="{{ route('custom-loans.create') }}" class="text-[rgb(0,102,254)] hover:underline inline-flex items-center gap-1">
                    <span>+ {{ __('Register Loan') }}</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Madeni Yaliyofika Hali ya Hatari (Critical Overdue) -->
        <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600">{{ __('Critical') }}</span>
                <div class="h-11 w-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
                    <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl sm:text-3xl font-black text-rose-600 tracking-tight">{{ $criticalCount }} <span class="text-sm font-semibold text-slate-400">Ankara</span></div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span>{{ __('Overdue') }}:</span>
                    <span class="text-amber-600 font-bold">{{ $overdueCount }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold">
                <a href="{{ route('supplier-debts.index', ['status' => 'unpaid']) }}" class="text-rose-600 hover:underline inline-flex items-center gap-1">
                    <span>{{ __('Invoices & Debts') }}</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Supplier Debt Aging Status Pills -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 space-y-4 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="timer" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                    <span>Madaraja ya Ukomo wa Madeni ya Wauzaji (Debt Aging Urgency)</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Uainishaji wa madeni kulingana na muda uliobaki kulipa ankara</p>
            </div>
            <a href="{{ route('supplier-debts.index') }}" class="text-xs font-bold text-[rgb(0,102,254)] hover:underline inline-flex items-center gap-1">
                <span>{{ __('Invoices & Debts') }}</span> &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            <!-- Normal (>= 50%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-emerald-50/70 hover:bg-emerald-100/70 border border-emerald-200/80 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">1. Kawaida (Normal)</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $normalCount }}</span>
                    <span class="text-[11px] text-emerald-600 font-medium">Muda &ge; 50%</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-200/60 flex items-center justify-center text-emerald-700 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-charging" class="w-5 h-5"></i>
                </div>
            </a>

            <!-- Coming (25% - 50%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-blue-50/70 hover:bg-blue-100/70 border border-blue-200/80 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-[11px] font-bold text-[rgb(0,102,254)] uppercase tracking-wider block">2. Inakaribia (Coming)</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $comingCount }}</span>
                    <span class="text-[11px] text-blue-600 font-medium">Muda 25% - 50%</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-blue-200/60 flex items-center justify-center text-[rgb(0,102,254)] group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-medium" class="w-5 h-5"></i>
                </div>
            </a>

            <!-- Overdue (0% - 25%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-amber-50/70 hover:bg-amber-100/70 border border-amber-200/80 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">3. Inachelewa (Overdue)</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $overdueCount }}</span>
                    <span class="text-[11px] text-amber-600 font-medium">Muda 0% - 25%</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-amber-200/60 flex items-center justify-center text-amber-700 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-low" class="w-5 h-5"></i>
                </div>
            </a>

            <!-- Critical (<= 0%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-rose-50/70 hover:bg-rose-100/70 border border-rose-200/80 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">4. Hatari (Critical)</span>
                    <span class="text-2xl font-black text-rose-600 mt-1 block">{{ $criticalCount }}</span>
                    <span class="text-[11px] text-rose-600 font-medium">Muda umepita &le; 0%</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-rose-200/60 flex items-center justify-center text-rose-700 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-warning" class="w-5 h-5"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- 3. Dual Section: Upcoming Loan Installments + Supplier Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Upcoming Customer Loan Installments (7 Days) -->
        <div class="lg:col-span-6 rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="calendar-clock" class="w-5 h-5 text-amber-600"></i>
                        <span>Awamu za Mikopo Zinazokaribia (Siku 7 Zijazo)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mkopaji, kiasi kinachotakiwa kulipwa, na tarehe ya mwisho</p>
                </div>
                <a href="{{ route('custom-loans.index') }}" class="text-xs font-bold text-[rgb(0,102,254)] hover:underline">Orodha &rarr;</a>
            </div>

            @if($upcomingInstallments->isEmpty())
                <div class="py-12 text-center text-slate-400 text-xs">
                    <i data-lucide="check-check" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                    Hakuna awamu inayotakiwa kulipwa ndani ya siku 7 zijazo.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($upcomingInstallments as $installment)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between hover:border-blue-200 transition-colors">
                            <div class="min-w-0 pr-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-slate-900 truncate">{{ $installment->loan->borrower->full_name }}</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Awamu #{{ $installment->installment_number }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500 mt-1 flex items-center gap-3">
                                    <span>Tarehe: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($installment->due_date)->format('d M Y') }}</strong></span>
                                    <span>Simu: <strong class="text-slate-800">{{ $installment->loan->borrower->phone_number }}</strong></span>
                                </div>
                            </div>

                            <div class="text-right shrink-0 flex items-center gap-3">
                                <div>
                                    <div class="text-sm font-black text-amber-700">TZS {{ number_format($installment->remaining_amount) }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium">Baki: TZS {{ number_format($installment->loan->remaining_balance) }}</div>
                                </div>
                                <form method="POST" action="{{ route('custom-loans.remind', $installment->loan) }}">
                                    @csrf
                                    <button type="submit" title="{{ __('Send Reminder') }}" class="p-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 border border-amber-300 transition-colors">
                                        <i data-lucide="bell-ring" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Top Supplier Debt Chart -->
        <div class="lg:col-span-6 rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
                        <span>Salio la Madeni kwa Kila Muuzaji (Top Suppliers)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Wauzaji wanaoongoza kwa kiasi cha madeni yanayodaiwa</p>
                </div>
            </div>

            <div id="supplierDebtChart" class="h-64 w-full"></div>
        </div>
    </div>

    <!-- 4. Comprehensive Periodic Statistics Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 shadow-sm space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="table-2" class="w-5 h-5 text-[rgb(0,102,254)]"></i>
            <span>Muhtasari wa Kipindi (Periodic Financial Breakdown)</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="text-xs font-bold uppercase bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Kipindi</th>
                        <th class="px-5 py-3.5">Ankara Mpya za Wauzaji</th>
                        <th class="px-5 py-3.5">Malipo kwa Wauzaji</th>
                        <th class="px-5 py-3.5">Makusanyo ya Mikopo (Wateja)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">Leo (Today)</td>
                        <td class="px-5 py-3.5 text-rose-600 font-semibold">TZS {{ number_format($timeStats['today']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-600 font-semibold">TZS {{ number_format($timeStats['today']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)] font-semibold">TZS {{ number_format($timeStats['today']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">Jana (Yesterday)</td>
                        <td class="px-5 py-3.5 text-rose-600 font-medium">TZS {{ number_format($timeStats['yesterday']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-600 font-medium">TZS {{ number_format($timeStats['yesterday']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)] font-medium">TZS {{ number_format($timeStats['yesterday']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">Siku 7 Zilizopita (Last 7 Days)</td>
                        <td class="px-5 py-3.5 text-rose-600 font-medium">TZS {{ number_format($timeStats['last7days']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-600 font-medium">TZS {{ number_format($timeStats['last7days']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)] font-medium">TZS {{ number_format($timeStats['last7days']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">Siku 30 Zilizopita (Last 30 Days)</td>
                        <td class="px-5 py-3.5 text-rose-600 font-medium">TZS {{ number_format($timeStats['last30days']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-600 font-medium">TZS {{ number_format($timeStats['last30days']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)] font-medium">TZS {{ number_format($timeStats['last30days']['loan_collections']) }}</td>
                    </tr>
                    <tr class="bg-blue-50/40 hover:bg-blue-50/70 font-bold transition-colors">
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)]">Mwaka Huu ({{ date('Y') }})</td>
                        <td class="px-5 py-3.5 text-rose-600">TZS {{ number_format($timeStats['year']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-600">TZS {{ number_format($timeStats['year']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-[rgb(0,102,254)]">TZS {{ number_format($timeStats['year']['loan_collections']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const topSuppliers = @json($topSupplierDebts);
        const categories = topSuppliers.map(s => s.name);
        const data = topSuppliers.map(s => s.amount);

        const options = {
            series: [{
                name: 'Salio la Deni (TZS)',
                data: data
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: { show: false },
                background: 'transparent'
            },
            theme: { mode: 'light' },
            colors: ['#0066fe'],
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '40%',
                    distributed: false
                }
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 3
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 },
                    rotate: -20
                },
                axisBorder: { color: '#e2e8f0' }
            },
            yaxis: {
                labels: {
                    style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 },
                    formatter: function (val) {
                        return (val / 1000).toLocaleString() + 'k';
                    }
                }
            },
            tooltip: {
                theme: 'light',
                y: {
                    formatter: function (val) {
                        return 'TZS ' + val.toLocaleString();
                    }
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#supplierDebtChart"), options);
        chart.render();
    });
</script>
@endpush
