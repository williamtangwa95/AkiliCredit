<!DOCTYPE html>
<html lang="sw" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'DebtTrack') }} - @yield('title', 'Mfumo wa Madeni na Mikopo')</title>

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN + Alpine.js + ApexCharts + Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="h-full bg-slate-950 text-slate-100 font-sans antialiased" x-data="{ sidebarOpen: false, profileDropdown: false }">
    <div class="min-h-full flex">
        <!-- Sidebar Navigation -->
        <aside class="fixed inset-y-0 z-50 flex w-72 flex-col bg-slate-900/95 backdrop-blur border-r border-slate-800/80 transition-transform duration-300 lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            
            <!-- App Logo / Header -->
            <div class="flex h-20 items-center justify-between px-6 border-b border-slate-800/80 bg-slate-950/40">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="h-11 w-11 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition-transform">
                        <i data-lucide="wallet-cards" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-cyan-300 bg-clip-text text-transparent">DebtTrack</span>
                        <span class="block text-[11px] font-semibold text-cyan-400/90 tracking-wider uppercase">Lending & Debts</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-7">
                <!-- Main Section -->
                <div>
                    <div class="px-3 text-xs font-bold uppercase tracking-wider text-slate-400">Dashbodi</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30 shadow-sm' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Dashbodi Kuu</span>
                        </a>
                    </div>
                </div>

                <!-- 1. Custom Lending / Customer Debts Section -->
                <div>
                    <div class="flex items-center justify-between px-3 text-xs font-bold uppercase tracking-wider text-amber-400">
                        <span>Kukopesha (Receivables)</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-amber-500/10 text-amber-300 border border-amber-500/20">Custom</span>
                    </div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('custom-loans.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('custom-loans.*') ? 'bg-amber-500/10 text-amber-400 border border-amber-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="hand-coins" class="w-5 h-5 {{ request()->routeIs('custom-loans.*') ? 'text-amber-400' : 'text-slate-400' }}"></i>
                            <span>Madeni ya Mikopo</span>
                        </a>
                        <a href="{{ route('custom-loans.create') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm text-slate-300 hover:bg-slate-800/60 hover:text-white transition-all">
                            <i data-lucide="plus-circle" class="w-5 h-5 text-slate-400"></i>
                            <span>Sajili Deni / Awamu</span>
                        </a>
                        <a href="{{ route('borrowers.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('borrowers.*') ? 'bg-amber-500/10 text-amber-400 border border-amber-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="users-round" class="w-5 h-5 {{ request()->routeIs('borrowers.*') ? 'text-amber-400' : 'text-slate-400' }}"></i>
                            <span>Orodha ya Wakopaji</span>
                        </a>
                        <a href="{{ route('loan-payments.create') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all text-slate-300 hover:bg-slate-800/60 hover:text-white">
                            <i data-lucide="badge-check" class="w-5 h-5 text-slate-400"></i>
                            <span>Pokea Malipo ya Awamu</span>
                        </a>
                    </div>
                </div>

                <!-- 2. Supplier Debts Section -->
                <div>
                    <div class="px-3 text-xs font-bold uppercase tracking-wider text-cyan-400">Madeni ya Wauzaji (Payables)</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('supplier-debts.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('supplier-debts.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="receipt" class="w-5 h-5 {{ request()->routeIs('supplier-debts.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Ankara & Madeni</span>
                        </a>
                        <a href="{{ route('supplier-debts.create') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm text-slate-300 hover:bg-slate-800/60 hover:text-white transition-all">
                            <i data-lucide="file-plus" class="w-5 h-5 text-slate-400"></i>
                            <span>Ongeza Ankara Mpya</span>
                        </a>
                        <a href="{{ route('supplier-payments.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('supplier-payments.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="credit-card" class="w-5 h-5 {{ request()->routeIs('supplier-payments.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Historia ya Malipo</span>
                        </a>
                        <a href="{{ route('suppliers.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('suppliers.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="store" class="w-5 h-5 {{ request()->routeIs('suppliers.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Orodha ya Wauzaji</span>
                        </a>
                    </div>
                </div>

                <!-- 3. Reports & Management -->
                <div>
                    <div class="px-3 text-xs font-bold uppercase tracking-wider text-slate-400">Ripoti & Mipangilio</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('reports.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('reports.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="file-text" class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Ripoti za PDF</span>
                        </a>
                        @if(auth()->user()->isDirector())
                        <a href="{{ route('users.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('users.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="shield-check" class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Watumiaji & Majukumu</span>
                        </a>
                        <a href="{{ route('settings.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('settings.*') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                            <i data-lucide="settings" class="w-5 h-5 {{ request()->routeIs('settings.*') ? 'text-cyan-400' : 'text-slate-400' }}"></i>
                            <span>Mipangilio ya Kampuni & SMS</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- User Footer Pill -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-cyan-600 to-indigo-600 flex items-center justify-center font-bold text-white uppercase text-sm shrink-0">
                            {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                        </div>
                        <div class="truncate">
                            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-cyan-400 capitalize font-medium">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Toka" class="text-slate-400 hover:text-rose-400 p-2 rounded-lg hover:bg-slate-800/80 transition-colors">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="h-20 bg-slate-900/60 backdrop-blur border-b border-slate-800/80 flex items-center justify-between px-6 lg:px-10 shrink-0 sticky top-0 z-40">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden text-slate-400 hover:text-white p-2 rounded-xl bg-slate-800/60 border border-slate-700">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <div class="hidden sm:block">
                        <h1 class="text-xl font-bold text-white tracking-tight">@yield('header_title', 'DebtTrack Mfumo')</h1>
                        <p class="text-xs text-slate-400">@yield('header_subtitle', 'Usimamizi wa Madeni ya Wauzaji & Mikopo ya Wateja')</p>
                    </div>
                </div>

                <!-- Right Action Icons -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('custom-loans.create') }}" 
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs font-semibold shadow-sm transition-all">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Sajili Mkopo</span>
                    </a>
                    <a href="{{ route('supplier-debts.create') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-xs font-semibold shadow-lg shadow-cyan-500/20 transition-all">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        <span>Ankara Mpya</span>
                    </a>
                    <a href="{{ route('profile') }}" class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition-colors" title="Wasifu">
                        <i data-lucide="user-cog" class="w-5 h-5"></i>
                    </a>
                </div>
            </header>

            <!-- Main Page Container -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-6">
                <!-- Flash Alerts -->
                @if (session('success'))
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 shadow-sm" role="alert">
                        <div class="flex items-center gap-3">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 shadow-sm" role="alert">
                        <div class="flex items-center gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 space-y-1 text-sm">
                        <div class="font-semibold flex items-center gap-2">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                            Tafadhali kagua makosa yafuatayo:
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-300/90 pl-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
