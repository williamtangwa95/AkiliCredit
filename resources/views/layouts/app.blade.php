<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full overflow-hidden bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'DebtTrack') }} - @yield('title', __('Lending & Debts'))</title>

    <!-- Google Fonts Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Compiled Tailwind CSS + App JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Bootstrap Icons + Lucide Icons + ApexCharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <!-- Tom Select (Fast Searchable & Filterable Selects) -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Native Select Styling with Chevron */
        select.no-search,
        select:not(.ts-hidden-accessible):not(.searchable-select) {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.85rem center;
            background-size: 1rem 1rem;
            padding-right: 2.25rem !important;
            cursor: pointer;
            height: 40px !important;
            font-size: 0.75rem !important;
            box-sizing: border-box !important;
        }

        /* Searchable Select (TomSelect) with Bootstrap Icons Search */
        /* Ensure TomSelect's original hidden select is never visible */
        select.ts-hidden-accessible {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            width: 0 !important;
            position: absolute !important;
            overflow: hidden !important;
        }

        .ts-wrapper {
            position: relative;
            width: 100%;
            height: 40px !important;
        }

        .ts-wrapper .ts-control {
            border-radius: 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            padding: 0 1rem !important;
            padding-left: 2.25rem !important;
            padding-right: 2.25rem !important;
            font-size: 0.75rem !important;
            color: #0f172a !important;
            font-weight: 500 !important;
            height: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            box-shadow: none !important;
            display: flex !important;
            align-items: center !important;
            transition: all 0.2s ease-in-out !important;
            cursor: text;
            box-sizing: border-box !important;
            /* Left: Bootstrap bi-search SVG icon | Right: Brand Blue Chevron */
            background-image:
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%2364748b' viewBox='0 0 16 16'%3e%3cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0'/%3e%3c/svg%3e"),
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230066fe' stroke-width='2'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat, no-repeat !important;
            background-position: left 0.85rem center, right 0.85rem center !important;
            background-size: 0.9rem 0.9rem, 1rem 1rem !important;
        }

        .ts-wrapper.dropdown-active .ts-control {
            background-image:
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%230066fe' viewBox='0 0 16 16'%3e%3cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0'/%3e%3c/svg%3e"),
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230066fe' stroke-width='2'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' d='M5 15l7-7 7 7'/%3e%3c/svg%3e") !important;
        }

        .ts-wrapper.focus .ts-control {
            border-color: rgb(0, 102, 254) !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(0, 102, 254, 0.15) !important;
            background-image:
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%230066fe' viewBox='0 0 16 16'%3e%3cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0'/%3e%3c/svg%3e"),
                url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230066fe' stroke-width='2'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3e%3c/svg%3e") !important;
        }

        .ts-wrapper .ts-control .item {
            font-size: 0.75rem !important;
            font-weight: 500 !important;
            color: #0f172a !important;
            line-height: 1 !important;
            display: inline-block !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .ts-wrapper .ts-control input {
            font-size: 0.75rem !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .ts-wrapper.has-items .ts-control input {
            display: none !important;
        }

        .ts-wrapper.focus.has-items .ts-control input {
            display: inline-block !important;
        }

        .ts-dropdown {
            border-radius: 0.875rem !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.06) !important;
            background: #ffffff !important;
            margin-top: 6px !important;
            padding: 6px !important;
            z-index: 9999 !important;
        }

        .ts-dropdown .ts-dropdown-content {
            max-height: 240px !important;
            overflow-y: auto !important;
        }

        .ts-dropdown .option {
            border-radius: 0.5rem !important;
            padding: 0.625rem 0.875rem !important;
            font-size: 0.875rem !important;
            color: #334155 !important;
            transition: all 0.15s ease !important;
        }

        .ts-dropdown .option:hover,
        .ts-dropdown .option.active {
            background-color: #eff6ff !important;
            color: rgb(0, 102, 254) !important;
            font-weight: 600 !important;
        }

        .ts-dropdown .option.selected {
            background-color: #dbeafe !important;
            color: rgb(0, 102, 254) !important;
            font-weight: 700 !important;
        }

        .ts-wrapper .ts-control input {
            font-size: 0.875rem !important;
            color: #0f172a !important;
        }

        .ts-wrapper .ts-control input::placeholder {
            color: #64748b !important;
            font-weight: 500 !important;
        }

        .ts-wrapper .clear-button {
            color: #94a3b8 !important;
            margin-right: 0.5rem !important;
            opacity: 0.8;
            transition: opacity 0.15s ease, color 0.15s ease;
        }

        .ts-wrapper .clear-button:hover {
            opacity: 1;
            color: #ef4444 !important;
        }
    </style>
</head>

<body class="h-full w-full overflow-hidden bg-[#f8fafd] text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="h-screen w-full flex overflow-hidden">

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div x-show="sidebarOpen" x-cloak
            @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden">
        </div>

        <!-- Sidebar Navigation (Fixed Static Desktop & Slide-Over Mobile) -->
        <aside class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-white border-r border-slate-200/90 shadow-2xl lg:shadow-none transition-transform duration-300 lg:static lg:translate-x-0 h-screen shrink-0 select-none"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

            <!-- App Logo / Header (Static Top) -->
            <div class="flex h-20 items-center justify-between px-6 border-b border-slate-100 bg-white shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="h-11 w-11 rounded-2xl bg-white border border-blue-100 p-1 flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-200 overflow-hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="DebtTrack Logo" class="h-full w-full object-contain rounded-xl">
                    </div>
                    <div>
                        <span class="text-xl font-black tracking-tight text-slate-900 group-hover:text-[rgb(0,102,254)] transition-colors">DebtTrack</span>
                        <span class="block text-[11px] font-bold text-[rgb(0,102,254)] tracking-wider uppercase">{{ __('Lending & Debts') }}</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links (Internal Scroll if needed) -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                <!-- Main Section -->
                <div>
                    <div class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">{{ __('Dashboard') }}</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Main Dashboard') }}</span>
                        </a>
                    </div>
                </div>

                <!-- 1. Custom Lending / Customer Debts Section -->
                <div>
                    <div class="flex items-center justify-between px-3 text-[11px] font-extrabold uppercase tracking-wider text-amber-600">
                        <span>{{ __('Accounts Receivable') }}</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Custom</span>
                    </div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('borrowers.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('borrowers.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="users-round" class="w-5 h-5 {{ request()->routeIs('borrowers.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Borrowers List') }}</span>
                        </a>

                        <a href="{{ route('custom-loans.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('custom-loans.index') || request()->routeIs('custom-loans.show') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="hand-coins" class="w-5 h-5 {{ (request()->routeIs('custom-loans.index') || request()->routeIs('custom-loans.show')) ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Loan Debts') }}</span>
                        </a>
                        <!-- <a href="{{ route('custom-loans.create') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('custom-loans.create') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="plus-circle" class="w-5 h-5 {{ request()->routeIs('custom-loans.create') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Register Loan / Installments') }}</span>
                        </a> -->

                        <!-- <a href="{{ route('loan-payments.create') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('loan-payments.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="badge-check" class="w-5 h-5 {{ request()->routeIs('loan-payments.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Receive Installment Payment') }}</span>
                        </a> -->
                    </div>
                </div>

                <!-- 2. Supplier Debts Section -->
                <div>
                    <div class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">{{ __('Accounts Payable') }}</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('suppliers.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('suppliers.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="store" class="w-5 h-5 {{ request()->routeIs('suppliers.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Suppliers List') }}</span>
                        </a>
                        <a href="{{ route('supplier-debts.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('supplier-debts.index') || request()->routeIs('supplier-debts.show') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="receipt" class="w-5 h-5 {{ (request()->routeIs('supplier-debts.index') || request()->routeIs('supplier-debts.show')) ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Invoices & Debts') }}</span>
                        </a>
                        <!-- <a href="{{ route('supplier-debts.create') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('supplier-debts.create') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="file-plus" class="w-5 h-5 {{ request()->routeIs('supplier-debts.create') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Add New Invoice') }}</span>
                        </a> -->
                        <a href="{{ route('supplier-payments.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('supplier-payments.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="credit-card" class="w-5 h-5 {{ request()->routeIs('supplier-payments.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Payment History') }}</span>
                        </a>

                    </div>
                </div>

                <!-- 3. Reports & Management -->
                <div>
                    <div class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">{{ __('Reports & Settings') }}</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('reports.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('reports.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="file-text" class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('PDF Reports') }}</span>
                        </a>
                        @if(auth()->user()->isDirector())
                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('users.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="shield-check" class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Users & Roles') }}</span>
                        </a>
                        <a href="{{ route('settings.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('settings.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="settings" class="w-5 h-5 {{ request()->routeIs('settings.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Company & SMS Settings') }}</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- User Footer Pill (Static Bottom) -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/80 shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-[rgb(0,102,254)] flex items-center justify-center font-bold text-white uppercase text-sm shrink-0 shadow-sm">
                            {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                        </div>
                        <div class="truncate">
                            <div class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-[rgb(0,102,254)] font-medium capitalize">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="{{ __('Logout') }}" class="text-slate-400 hover:text-rose-600 p-2 rounded-xl hover:bg-white hover:shadow-sm transition-all">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace (Static Header + Smooth Scrollable Body) -->
        <div class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden">
            <!-- Static Top Navbar (Locked at top of screen) -->
            <header class="h-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 flex items-center justify-between px-4 sm:px-6 lg:px-10 shrink-0 z-30 shadow-sm">
                <div class="flex items-center gap-3 sm:gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden text-slate-600 hover:text-[rgb(0,102,254)] p-2 rounded-xl bg-slate-100 hover:bg-blue-50 border border-slate-200 transition-colors">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">@yield('header_title', __('DebtTrack & Lending System'))</h1>
                        <p class="hidden sm:block text-xs text-slate-500 font-medium">@yield('header_subtitle', __('Supplier & Customer Debt Management System'))</p>
                    </div>
                </div>

                <!-- Right Action Icons & Language Switcher -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Language Selector Dropdown -->
                    <div class="relative" x-data="{ openLang: false }">
                        <button @click="openLang = !openLang" @click.outside="openLang = false"
                            type="button"
                            class="flex items-center gap-1.5 sm:gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-300 text-xs font-bold text-slate-700 transition-all shadow-sm">
                            <span class="text-base leading-none">{{ app()->getLocale() === 'sw' ? '🇹🇿' : '🇺🇸' }}</span>
                            <span class="uppercase font-mono text-[11px] tracking-wider">{{ app()->getLocale() }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="openLang ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="openLang" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute right-0 mt-2 w-44 rounded-2xl bg-white border border-slate-200 shadow-xl py-2 z-50">
                            <div class="px-3 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1">
                                {{ __('Language') }} / Lugha
                            </div>
                            <a href="{{ route('lang.switch', 'sw') }}"
                                class="flex items-center justify-between px-3 py-2 text-xs font-semibold hover:bg-blue-50 transition-colors {{ app()->getLocale() === 'sw' ? 'text-[rgb(0,102,254)] bg-blue-50/70' : 'text-slate-700' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="text-base">🇹🇿</span>
                                    <span>Kiswahili</span>
                                </span>
                                @if(app()->getLocale() === 'sw')
                                <i data-lucide="check" class="w-4 h-4 text-[rgb(0,102,254)]"></i>
                                @endif
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}"
                                class="flex items-center justify-between px-3 py-2 text-xs font-semibold hover:bg-blue-50 transition-colors {{ app()->getLocale() === 'en' ? 'text-[rgb(0,102,254)] bg-blue-50/70' : 'text-slate-700' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="text-base">🇺🇸</span>
                                    <span>English</span>
                                </span>
                                @if(app()->getLocale() === 'en')
                                <i data-lucide="check" class="w-4 h-4 text-[rgb(0,102,254)]"></i>
                                @endif
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('custom-loans.create') }}"
                        class="hidden md:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold shadow-sm transition-all">
                        <i data-lucide="plus" class="w-4 h-4 text-amber-600"></i>
                        <span>{{ __('Register Loan') }}</span>
                    </a>
                    <a href="{{ route('supplier-debts.create') }}"
                        class="inline-flex items-center gap-1.5 sm:gap-2 px-3.5 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">{{ __('Add New Invoice') }}</span>
                        <span class="sm:hidden">+</span>
                    </a>
                    <a href="{{ route('profile') }}" class="p-2 text-slate-500 hover:text-[rgb(0,102,254)] rounded-xl hover:bg-blue-50 transition-colors" title="{{ __('Profile') }}">
                        <i data-lucide="user-cog" class="w-5 h-5"></i>
                    </a>
                </div>
            </header>

            <!-- Scrollable Page Content (Only this container scrolls) -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-10 space-y-6">
                <!-- Flash Alerts -->
                @if (session('success'))
                <div class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm" role="alert">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                </div>
                @endif

                @if (session('error'))
                <div class="flex items-center justify-between p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm" role="alert">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 space-y-2 text-sm shadow-sm">
                    <div class="font-bold flex items-center gap-2 text-rose-900">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i>
                        {{ __('Please check the following errors') }}:
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-700 pl-2">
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

    <!-- Initialize Lucide Icons & Searchable Selects & Money Inputs -->
    <script>
        window.formatMoney = function(val) {
            if (val === null || val === undefined || val === '') return '';
            let str = val.toString().replace(/[^\d.]/g, '');
            let parts = str.split('.');
            let intPart = parts[0];
            let decPart = parts.length > 1 ? '.' + parts.slice(1).join('') : '';
            intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return intPart + decPart;
        };

        window.unformatMoney = function(val) {
            if (val === null || val === undefined) return 0;
            let clean = val.toString().replace(/,/g, '').trim();
            return parseFloat(clean) || 0;
        };

        window.initMoneyInputs = function() {
            document.querySelectorAll('input.money-input').forEach(input => {
                if (input.dataset.moneyInit) return;
                input.dataset.moneyInit = 'true';

                if (input.value) {
                    input.value = window.formatMoney(input.value);
                }

                input.addEventListener('input', function(e) {
                    const rawVal = this.value;
                    const oldCursor = this.selectionStart;
                    const rawBeforeCursor = rawVal.slice(0, oldCursor).replace(/,/g, '');

                    const formatted = window.formatMoney(rawVal);
                    this.value = formatted;

                    let newCursor = 0;
                    let nonCommaCount = 0;
                    for (let i = 0; i < formatted.length; i++) {
                        if (formatted[i] !== ',') {
                            nonCommaCount++;
                        }
                        if (nonCommaCount === rawBeforeCursor.length) {
                            newCursor = i + 1;
                            break;
                        }
                    }
                    if (rawBeforeCursor.length === 0) newCursor = 0;
                    if (newCursor > formatted.length) newCursor = formatted.length;

                    try {
                        this.setSelectionRange(newCursor, newCursor);
                    } catch (err) {}
                });
            });
        };

        window.initTomSelects = function() {
            if (typeof TomSelect === 'undefined') return;

            // Target elements explicitly marked as searchable
            document.querySelectorAll('select.searchable-select').forEach(el => {
                if (el.tomselect) return;

                let placeholder = el.getAttribute('placeholder') || "{{ __('Search or select...') }}";
                const firstOpt = el.options[0];
                const hasEmptyFirstOpt = firstOpt && (!firstOpt.value || firstOpt.value === "");

                if (hasEmptyFirstOpt && firstOpt.text) {
                    const cleanText = firstOpt.text.replace(/^--\s*|\s*--$/g, '').trim();
                    if (cleanText) placeholder = cleanText;
                }

                const hasExplicitValue = el.value && el.value !== "";

                try {
                    const ts = new TomSelect(el, {
                        create: false,
                        allowEmptyOption: false,
                        maxOptions: 1000,
                        placeholder: placeholder,
                        hidePlaceholder: true,
                        plugins: ['clear_button'],
                        controlInput: '<input aria-autocomplete="both" autocomplete="off">',
                        onChange: function(value) {
                            el.value = value || '';
                            el.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                            el.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                        }
                    });

                    if (!hasExplicitValue) {
                        ts.clear(true);
                    }
                } catch (e) {
                    console.warn('TomSelect init warning:', e);
                }
            });
        };

        // Global form submit cleaner for money inputs
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form && form.querySelectorAll) {
                form.querySelectorAll('.money-input').forEach(input => {
                    input.value = input.value.replace(/,/g, '');
                });
            }
        }, true);

        let isRefreshingIcons = false;

        window.refreshIcons = function() {
            if (isRefreshingIcons) return;
            if (typeof lucide !== 'undefined' && lucide.createIcons) {
                isRefreshingIcons = true;
                try {
                    lucide.createIcons();
                } catch (e) {
                    console.warn('Lucide icon refresh error:', e);
                } finally {
                    setTimeout(() => {
                        isRefreshingIcons = false;
                    }, 50);
                }
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.refreshIcons();
            window.initTomSelects();
            window.initMoneyInputs();
        });

        document.addEventListener('alpine:initialized', () => {
            window.refreshIcons();
        });

        // Re-run icons creation safely on dynamic content additions containing unrendered lucide icons
        const iconObserver = new MutationObserver((mutations) => {
            if (isRefreshingIcons) return;

            let hasNewIcons = false;
            for (const mutation of mutations) {
                for (const node of mutation.addedNodes) {
                    if (node.nodeType === 1) { // Element node
                        if (node.hasAttribute && node.hasAttribute('data-lucide')) {
                            hasNewIcons = true;
                            break;
                        }
                        if (node.querySelector && node.querySelector('[data-lucide]')) {
                            hasNewIcons = true;
                            break;
                        }
                    }
                }
                if (hasNewIcons) break;
            }

            if (hasNewIcons) {
                window.refreshIcons();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            iconObserver.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
    @stack('scripts')
</body>

</html>