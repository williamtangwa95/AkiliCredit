@extends('layouts.app')

@section('title', 'Dashbodi Kuu')
@section('header_title', 'Dashbodi ya Madeni & Mikopo')
@section('header_subtitle', 'Tathmini ya Madeni ya Wauzaji na Mikopo ya Wateja')

@section('content')
<div class="space-y-8" x-data="{ tab: 'overview' }">

    <!-- 1. Top High-Level Dual Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Madeni ya Wauzaji Tunayodaiwa -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-slate-900 to-slate-900/90 border border-slate-800 p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-400">Madeni ya Wauzaji</span>
                <div class="h-10 w-10 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-white tracking-tight">TZS {{ number_format($totalSupplierRemain) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                    <span>Jumla Iliyolipwa:</span>
                    <span class="text-emerald-400 font-semibold">TZS {{ number_format($totalSupplierPaid) }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Jumla ya Ankara Zote:</span>
                <span class="text-slate-200 font-medium">TZS {{ number_format($totalSupplierDebt) }}</span>
            </div>
        </div>

        <!-- Card 2: Madeni ya Mikopo Tunayodai (Custom Loans) -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-slate-900 to-slate-900/90 border border-slate-800 p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Mikopo ya Wateja</span>
                <div class="h-10 w-10 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <i data-lucide="hand-coins" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-white tracking-tight">TZS {{ number_format($totalReceivableBalance) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                    <span>Zilizokusanywa:</span>
                    <span class="text-emerald-400 font-semibold">TZS {{ number_format($totalCollected) }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Jumla ya Mikopo:</span>
                <span class="text-slate-200 font-medium">TZS {{ number_format($totalLent) }}</span>
            </div>
        </div>

        <!-- Card 3: Wakopaji & Mikopo Hai -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-slate-900 to-slate-900/90 border border-slate-800 p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Wakopaji & Mikopo</span>
                <div class="h-10 w-10 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400">
                    <i data-lucide="users-round" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-white tracking-tight">{{ $activeLoansCount }} <span class="text-sm font-normal text-slate-400">Mikopo Hai</span></div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                    <span>Jumla ya Wakopaji:</span>
                    <span class="text-cyan-400 font-semibold">{{ $totalBorrowers }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <a href="{{ route('custom-loans.create') }}" class="text-cyan-400 hover:underline inline-flex items-center gap-1">
                    <span>Sajili mkopo mpya</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Madeni Yaliyofika Hali ya Hatari (Critical Overdue) -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-slate-900 to-slate-900/90 border border-slate-800 p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-500">Muda Umepita (Critical)</span>
                <div class="h-10 w-10 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-500">
                    <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-black text-rose-400 tracking-tight">{{ $criticalCount }} <span class="text-sm font-normal text-slate-400">Ankara</span></div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                    <span>Zinazokaribia kuchelewa:</span>
                    <span class="text-amber-400 font-semibold">{{ $overdueCount }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <a href="{{ route('supplier-debts.index', ['status' => 'unpaid']) }}" class="text-rose-400 hover:underline inline-flex items-center gap-1">
                    <span>Kagua ankara zote</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Supplier Debt Aging Status Pills -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="timer" class="w-5 h-5 text-cyan-400"></i>
                    <span>Madaraja ya Ukomo wa Madeni ya Wauzaji (Debt Aging Urgency)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Uainishaji wa madeni kulingana na muda uliobaki kulipa ankara</p>
            </div>
            <a href="{{ route('supplier-debts.index') }}" class="text-xs text-cyan-400 hover:underline">Tazama Madeni Yote &rarr;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Normal (>= 50%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider block">1. Kawaida (Normal)</span>
                    <span class="text-2xl font-extrabold text-white mt-1 block">{{ $normalCount }}</span>
                    <span class="text-[11px] text-slate-400">Muda $\ge 50\%$</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-charging" class="w-6 h-6"></i>
                </div>
            </a>

            <!-- Coming (25% - 50%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-blue-500/10 hover:bg-blue-500/20 border border-blue-500/30 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider block">2. Inakaribia (Coming)</span>
                    <span class="text-2xl font-extrabold text-white mt-1 block">{{ $comingCount }}</span>
                    <span class="text-[11px] text-slate-400">Muda $25\% - 50\%$</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-300 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-medium" class="w-6 h-6"></i>
                </div>
            </a>

            <!-- Overdue (0% - 25%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-xs font-semibold text-amber-400 uppercase tracking-wider block">3. Inachelewa (Overdue)</span>
                    <span class="text-2xl font-extrabold text-white mt-1 block">{{ $overdueCount }}</span>
                    <span class="text-[11px] text-slate-400">Muda $0\% - 25\%$</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-300 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-low" class="w-6 h-6"></i>
                </div>
            </a>

            <!-- Critical (<= 0%) -->
            <a href="{{ route('supplier-debts.index') }}" 
               class="p-4 rounded-2xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 transition-all flex items-center justify-between group">
                <div>
                    <span class="text-xs font-semibold text-rose-400 uppercase tracking-wider block">4. Hatari (Critical)</span>
                    <span class="text-2xl font-extrabold text-white mt-1 block">{{ $criticalCount }}</span>
                    <span class="text-[11px] text-slate-400">Muda umepita $\le 0\%$</span>
                </div>
                <div class="h-10 w-10 rounded-xl bg-rose-500/20 flex items-center justify-center text-rose-300 group-hover:scale-110 transition-transform">
                    <i data-lucide="battery-warning" class="w-6 h-6"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- 3. Dual Section: Upcoming Loan Installments + Supplier Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Upcoming Customer Loan Installments (7 Days) -->
        <div class="lg:col-span-6 rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i data-lucide="calendar-clock" class="w-5 h-5 text-amber-400"></i>
                        <span>Awamu za Mikopo Zinazokaribia (Siku 7 Zijazo)</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Mkopaji, kiasi kinachotakiwa kulipwa, na tarehe ya mwisho</p>
                </div>
                <a href="{{ route('custom-loans.index') }}" class="text-xs text-amber-400 hover:underline">Orodha &rarr;</a>
            </div>

            @if($upcomingInstallments->isEmpty())
                <div class="py-10 text-center text-slate-500 text-xs">
                    <i data-lucide="check-check" class="w-8 h-8 text-slate-600 mx-auto mb-2"></i>
                    Hakuna awamu inayotakiwa kulipwa ndani ya siku 7 zijazo.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($upcomingInstallments as $installment)
                        <div class="p-3.5 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center justify-between hover:border-slate-700 transition-colors">
                            <div class="min-w-0 pr-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-white truncate">{{ $installment->loan->borrower->full_name }}</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Awamu #{{ $installment->installment_number }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-400 mt-1 flex items-center gap-3">
                                    <span>Tarehe: <strong class="text-slate-200">{{ \Carbon\Carbon::parse($installment->due_date)->format('d M Y') }}</strong></span>
                                    <span>Simu: <strong class="text-slate-300">{{ $installment->loan->borrower->phone_number }}</strong></span>
                                </div>
                            </div>

                            <div class="text-right shrink-0 flex items-center gap-3">
                                <div>
                                    <div class="text-sm font-extrabold text-amber-300">TZS {{ number_format($installment->remaining_amount) }}</div>
                                    <div class="text-[10px] text-slate-400">Salio Lote: TZS {{ number_format($installment->loan->remaining_balance) }}</div>
                                </div>
                                <form method="POST" action="{{ route('custom-loans.remind', $installment->loan) }}">
                                    @csrf
                                    <button type="submit" title="Tuma SMS ya Ukumbusho" class="p-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 transition-colors">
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
        <div class="lg:col-span-6 rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-cyan-400"></i>
                        <span>Salio la Madeni kwa Kila Muuzaji (Top Suppliers)</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Wauzaji wanaoongoza kwa kiasi cha madeni yanayodaiwa</p>
                </div>
            </div>

            <div id="supplierDebtChart" class="h-64 w-full"></div>
        </div>
    </div>

    <!-- 4. Comprehensive Periodic Statistics Table -->
    <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i data-lucide="table-2" class="w-5 h-5 text-cyan-400"></i>
            <span>Muhtasari wa Kipindi (Periodic Financial Breakdown)</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="text-xs uppercase bg-slate-950/60 text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Kipindi</th>
                        <th class="px-5 py-3.5">Ankara Mpya za Wauzaji</th>
                        <th class="px-5 py-3.5">Malipo kwa Wauzaji</th>
                        <th class="px-5 py-3.5">Makusanyo ya Mikopo (Wateja)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    <tr class="hover:bg-slate-800/30">
                        <td class="px-5 py-3.5 font-semibold text-white">Leo (Today)</td>
                        <td class="px-5 py-3.5 text-rose-300 font-medium">TZS {{ number_format($timeStats['today']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-400 font-medium">TZS {{ number_format($timeStats['today']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-cyan-400 font-medium">TZS {{ number_format($timeStats['today']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-800/30">
                        <td class="px-5 py-3.5 font-semibold text-white">Jana (Yesterday)</td>
                        <td class="px-5 py-3.5 text-rose-300">TZS {{ number_format($timeStats['yesterday']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-400">TZS {{ number_format($timeStats['yesterday']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-cyan-400">TZS {{ number_format($timeStats['yesterday']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-800/30">
                        <td class="px-5 py-3.5 font-semibold text-white">Siku 7 Zilizopita (Last 7 Days)</td>
                        <td class="px-5 py-3.5 text-rose-300">TZS {{ number_format($timeStats['last7days']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-400">TZS {{ number_format($timeStats['last7days']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-cyan-400">TZS {{ number_format($timeStats['last7days']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-800/30">
                        <td class="px-5 py-3.5 font-semibold text-white">Siku 30 Zilizopita (Last 30 Days)</td>
                        <td class="px-5 py-3.5 text-rose-300">TZS {{ number_format($timeStats['last30days']['debts']) }}</td>
                        <td class="px-5 py-3.5 text-emerald-400">TZS {{ number_format($timeStats['last30days']['payments']) }}</td>
                        <td class="px-5 py-3.5 text-cyan-400">TZS {{ number_format($timeStats['last30days']['loan_collections']) }}</td>
                    </tr>
                    <tr class="hover:bg-slate-800/30 bg-slate-950/40">
                        <td class="px-5 py-3.5 font-bold text-cyan-300">Mwaka Huu ({{ date('Y') }})</td>
                        <td class="px-5 py-3.5 font-bold text-rose-400">TZS {{ number_format($timeStats['year']['debts']) }}</td>
                        <td class="px-5 py-3.5 font-bold text-emerald-400">TZS {{ number_format($timeStats['year']['payments']) }}</td>
                        <td class="px-5 py-3.5 font-bold text-cyan-400">TZS {{ number_format($timeStats['year']['loan_collections']) }}</td>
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
            theme: { mode: 'dark' },
            colors: ['#06b6d4'],
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '45%',
                    distributed: false
                }
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#1e293b',
                strokeDashArray: 3
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: { colors: '#94a3b8', fontSize: '11px' },
                    rotate: -20
                },
                axisBorder: { color: '#334155' }
            },
            yaxis: {
                labels: {
                    style: { colors: '#94a3b8', fontSize: '11px' },
                    formatter: function (val) {
                        return (val / 1000).toLocaleString() + 'k';
                    }
                }
            },
            tooltip: {
                theme: 'dark',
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
