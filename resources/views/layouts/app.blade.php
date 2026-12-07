<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full overflow-hidden bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AkiliCredit System') }} - @yield('title', __('Lending & Debts'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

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

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            position: relative !important;
            width: 100% !important;
            height: auto !important;
            min-height: 40px !important;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .ts-wrapper .clear-button {
            position: absolute !important;
            right: 2.15rem !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            color: #94a3b8 !important;
            font-size: 1rem !important;
            line-height: 1 !important;
            cursor: pointer !important;
            padding: 2px 4px !important;
            z-index: 10 !important;
        }

        .ts-wrapper .clear-button:hover {
            color: #ef4444 !important;
        }

        .ts-wrapper .ts-control {
            border-radius: 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            padding: 0 1rem !important;
            padding-left: 2.35rem !important;
            padding-right: 3.5rem !important;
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
                        <img src="{{ asset('images/logo.png') }}" alt="AkiliCredit System Logo" class="h-full w-full object-contain rounded-xl">
                    </div>
                    <div>
                        <span class="text-lg font-black tracking-tight text-slate-900 group-hover:text-[rgb(0,102,254)] transition-colors">AkiliCredit System</span>
                        <span class="block text-[11px] font-bold text-[rgb(0,102,254)] tracking-wider uppercase">{{ __('Lending & Debts') }}</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links (Internal Scroll if needed) -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                @if(auth()->user()->isSuperAdmin())
                <!-- Super Admin Section -->
                <div>
                    <div class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">Super Admin</div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('super-admin.dashboard') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('super-admin.dashboard') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('super-admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('System Dashboard') }}</span>
                        </a>
                        <a href="{{ route('super-admin.businesses.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('super-admin.businesses.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="building-2" class="w-5 h-5 {{ request()->routeIs('super-admin.businesses.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Businesses & Owners') }}</span>
                        </a>
                        <a href="{{ route('super-admin.businesses.create') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('super-admin.businesses.create') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="plus-circle" class="w-5 h-5 {{ request()->routeIs('super-admin.businesses.create') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Register New Business') }}</span>
                        </a>
                    </div>
                </div>
                @else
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

                <!-- 1. Custom Lending / Groups & Borrowers Section -->
                <div>
                    <div class="flex items-center justify-between px-3 text-[11px] font-extrabold uppercase tracking-wider text-amber-600">
                        <span>{{ __('Accounts Receivable') }}</span>
                    </div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('groups.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('groups.*') ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:bg-blue-50/60 hover:text-[rgb(0,102,254)]' }}">
                            <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('groups.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>{{ __('Groups') }}</span>
                        </a>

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
                        @if(auth()->user()->isDirector() || auth()->user()->isOwner())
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
                @endif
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

                <!-- Right Action Icons -->
                <div class="flex items-center gap-2 sm:gap-3">
                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('super-admin.businesses.create') }}"
                        class="inline-flex items-center gap-1.5 sm:gap-2 px-3.5 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">{{ __('Register Business & Owner') }}</span>
                        <span class="sm:hidden">+</span>
                    </a>
                    @endif
                    <!-- Profile Dropdown Menu -->
                    <div class="relative" x-data="{ openProfileMenu: false }" @click.outside="openProfileMenu = false">
                        <button type="button" @click="openProfileMenu = !openProfileMenu"
                            class="inline-flex items-center gap-2 px-3 py-2 text-slate-700 hover:text-[rgb(0,102,254)] rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200/80 hover:border-blue-200 transition-all cursor-pointer"
                            title="{{ __('Profile') }}">
                            <i data-lucide="user-cog" class="w-4 h-4 text-slate-500 shrink-0"></i>
                            <span class="hidden sm:inline text-xs font-bold max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="openProfileMenu ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="openProfileMenu" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-slate-200 shadow-xl py-2 z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70">
                                <p class="text-xs font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile') }}" @click="openProfileMenu = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-[rgb(0,102,254)] transition-colors">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                                    <span>Angalia Wasifu</span>
                                </a>
                                <a href="{{ route('profile') }}#change-password" @click="openProfileMenu = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-[rgb(0,102,254)] transition-colors">
                                    <i data-lucide="key-round" class="w-4 h-4 text-slate-400"></i>
                                    <span>Badilisha Nenosiri</span>
                                </a>
                            </div>
                            <div class="border-t border-slate-100 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        <span>Toka (Sign Out)</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Page Content (Only this container scrolls) -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-10 space-y-6">
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    @if(auth()->check() && !auth()->user()->isSuperAdmin())
        @include('components.global-register-loan-modal')
    @endif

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

        // Sheria ya Mkopo Mwingine: zuia kuchagua mkopaji mwenye deni ambalo halijaisha
        window.guardBorrowerDebt = function(debtMap, enabled, borrowerId, selectEl) {
            if (!enabled || !borrowerId || !debtMap) return true;
            const info = debtMap[borrowerId] || debtMap[String(borrowerId)];
            if (!info || Number(info.debt) <= 0) return true;

            const amount = Number(info.debt).toLocaleString('en-US');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Mkopaji Ana Deni!',
                    html: '<div style="font-size:14px;line-height:1.6;">Mkopaji <strong>' + info.name + '</strong> anadaiwa deni la kiasi cha <strong style="color:#e11d48;">TZS ' + amount + '</strong>.<br>Atatakiwa kulimaliza (clear) deni hilo kwanza ili kupata mkopo mpya.</div>',
                    confirmButtonColor: '#0066fe',
                    confirmButtonText: 'Sawa, Nimeelewa',
                    customClass: { popup: 'rounded-3xl' }
                });
            } else {
                alert('Mkopaji ' + info.name + ' anadaiwa deni la TZS ' + amount + '. Atatakiwa kulimaliza ili kupata mkopo mpya.');
            }

            if (selectEl) {
                if (selectEl.tomselect) {
                    selectEl.tomselect.clear(true);
                }
                selectEl.value = '';
            }
            return false;
        };

        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swal === 'undefined') return;

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Imefanikiwa!',
                    text: {{ Js::from(session('success')) }},
                    confirmButtonColor: '#0066fe',
                    confirmButtonText: 'Sawa',
                    timer: 4500,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-3xl' }
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Hitilafu!',
                    text: {{ Js::from(session('error')) }},
                    confirmButtonColor: '#e11d48',
                    confirmButtonText: 'Funga',
                    customClass: { popup: 'rounded-3xl' }
                });
            @elseif (session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Tahadhari!',
                    text: {{ Js::from(session('warning')) }},
                    confirmButtonColor: '#d97706',
                    confirmButtonText: 'Sawa',
                    customClass: { popup: 'rounded-3xl' }
                });
            @elseif ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: {{ Js::from(__('Please check the following errors')) }},
                    html: '<ul style="text-align:left;font-size:13px;margin:0;padding-left:18px;line-height:1.6;">' +
                        @foreach ($errors->all() as $error)
                            '<li>' + {{ Js::from(e($error)) }} + '</li>' +
                        @endforeach
                        '</ul>',
                    confirmButtonColor: '#e11d48',
                    confirmButtonText: 'Sawa',
                    customClass: { popup: 'rounded-3xl' }
                });
            @endif
        });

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

        window.initDataTables = function() {
            document.querySelectorAll('table.w-full.text-left.text-xs:not([data-no-datatable])').forEach(table => {
                if (table.dataset.dtInitialized === '1') return;
                const theadRow = table.querySelector('thead tr');
                const tbody = table.querySelector('tbody');
                if (!theadRow || !tbody) return;

                table.dataset.dtInitialized = '1';

                // 1. Ensure SN column exists (1, 2, 3, 4, 5...)
                const firstTh = theadRow.querySelector('th');
                const firstThText = (firstTh?.textContent || '').trim().toUpperCase();
                const hasExistingSn = ['SN', 'S/N', '#'].includes(firstThText);

                if (hasExistingSn && firstTh) {
                    firstTh.textContent = 'SN';
                    firstTh.classList.add('text-center', 'w-12');
                } else {
                    const snTh = document.createElement('th');
                    snTh.className = 'px-4 py-3.5 text-center w-12';
                    snTh.textContent = 'SN';
                    theadRow.insertBefore(snTh, theadRow.firstChild);
                }

                const allRows = Array.from(tbody.querySelectorAll('tr'));
                const dataRows = [];

                allRows.forEach(row => {
                    const colspanCell = row.querySelector('td[colspan]');
                    if (colspanCell) {
                        if (!hasExistingSn) {
                            colspanCell.colSpan = (parseInt(colspanCell.getAttribute('colspan') || '1', 10) + 1);
                        }
                        return;
                    }
                    if (!hasExistingSn) {
                        const snTd = document.createElement('td');
                        snTd.className = 'px-4 py-4 text-center font-bold text-slate-400 dt-sn-cell';
                        row.insertBefore(snTd, row.firstChild);
                    } else if (row.firstElementChild) {
                        row.firstElementChild.classList.add('dt-sn-cell', 'text-center', 'font-bold', 'text-slate-400');
                    }
                    dataRows.push(row);
                });

                // 2. Locate container card & wrap/scroll container
                const scrollWrap = table.closest('.overflow-x-auto') || table.parentElement;
                const card = scrollWrap.closest('.rounded-3xl, .rounded-2xl') || scrollWrap.parentElement;

                // Hide redundant server-side pagination footer inside the same card if present
                if (card) {
                    card.querySelectorAll(':scope > div').forEach(child => {
                        if (child !== scrollWrap && (child.querySelector('nav[aria-label]') || child.textContent.includes('Inaonyesha'))) {
                            child.classList.add('hidden');
                        }
                    });
                }

                // 3. Build Top Controls (Top Left: Rows per page | Top Right: Search)
                const topBar = document.createElement('div');
                topBar.className = 'px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3 w-full';
                topBar.innerHTML = `
                    <div class="flex items-center gap-2 text-xs text-slate-600 font-semibold shrink-0">
                        <span>Onyesha</span>
                        <select class="no-search dt-per-page rounded-xl bg-white border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:outline-none focus:border-[rgb(0,102,254)]" style="height:34px !important;width:auto !important;min-width:72px;">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="-1">Zote</option>
                        </select>
                        <span>safu</span>
                    </div>
                    <div class="relative shrink-0" style="width:260px;max-width:100%;margin-left:auto;">
                        <svg style="position:absolute;left:11px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#94a3b8;pointer-events:none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" placeholder="Tafuta kwenye jedwali..."
                               class="dt-search w-full rounded-xl bg-white border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[rgb(0,102,254)] font-medium"
                               style="height:34px;padding-left:34px;padding-right:12px;">
                    </div>
                `;

                // 4. Build Bottom Pagination Bar
                const bottomBar = document.createElement('div');
                bottomBar.className = 'px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500';
                bottomBar.innerHTML = `
                    <div class="dt-info font-medium"></div>
                    <div class="dt-pagination flex flex-wrap items-center gap-1"></div>
                `;

                scrollWrap.parentNode.insertBefore(topBar, scrollWrap);
                scrollWrap.parentNode.insertBefore(bottomBar, scrollWrap.nextSibling);

                // Empty filter row
                const noMatchRow = document.createElement('tr');
                noMatchRow.className = 'hidden dt-no-match';
                noMatchRow.innerHTML = `<td colspan="${theadRow.children.length}" class="px-5 py-8 text-center text-slate-400 font-medium">Hakuna taarifa zinazolingana na utafutaji wako.</td>`;
                tbody.appendChild(noMatchRow);

                const perPageSelect = topBar.querySelector('.dt-per-page');
                const searchInput = topBar.querySelector('.dt-search');
                const infoEl = bottomBar.querySelector('.dt-info');
                const paginationEl = bottomBar.querySelector('.dt-pagination');

                let currentPage = 1;

                function renderTable() {
                    const query = searchInput.value.trim().toLowerCase();
                    const perPage = parseInt(perPageSelect.value, 10);

                    const filtered = dataRows.filter(row => {
                        if (!query) return true;
                        return row.textContent.toLowerCase().includes(query);
                    });

                    const total = filtered.length;
                    const totalPages = perPage === -1 ? 1 : Math.max(1, Math.ceil(total / perPage));
                    if (currentPage > totalPages) currentPage = totalPages;

                    const startIdx = perPage === -1 ? 0 : (currentPage - 1) * perPage;
                    const endIdx = perPage === -1 ? total : Math.min(startIdx + perPage, total);

                    dataRows.forEach(r => r.classList.add('hidden'));

                    filtered.forEach((row, idx) => {
                        if (idx >= startIdx && idx < endIdx) {
                            row.classList.remove('hidden');
                            const snCell = row.querySelector('.dt-sn-cell');
                            if (snCell) snCell.textContent = idx + 1;
                        }
                    });

                    if (dataRows.length > 0) {
                        noMatchRow.classList.toggle('hidden', total > 0);
                    }

                    if (total === 0) {
                        infoEl.textContent = 'Hakuna taarifa za kuonyesha';
                    } else {
                        infoEl.innerHTML = `Inaonyesha <strong class="text-slate-800">${startIdx + 1}</strong> hadi <strong class="text-slate-800">${endIdx}</strong> kati ya <strong class="text-slate-800">${total}</strong>`;
                    }

                    // Render pagination buttons
                    paginationEl.innerHTML = '';
                    if (total > 0 && totalPages > 1) {
                        const makeBtn = (label, page, disabled, active) => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = label;
                            btn.disabled = disabled;
                            btn.className = active
                                ? 'px-2.5 py-1 rounded-lg bg-[rgb(0,102,254)] text-white font-bold text-xs shadow-xs'
                                : disabled
                                    ? 'px-2.5 py-1 rounded-lg bg-slate-100 text-slate-300 font-bold text-xs cursor-not-allowed'
                                    : 'px-2.5 py-1 rounded-lg bg-white hover:bg-blue-50 text-slate-700 hover:text-[rgb(0,102,254)] border border-slate-200 font-bold text-xs transition-colors cursor-pointer';
                            if (!disabled && !active) {
                                btn.addEventListener('click', () => {
                                    currentPage = page;
                                    renderTable();
                                });
                            }
                            return btn;
                        };

                        paginationEl.appendChild(makeBtn('‹ Nyuma', currentPage - 1, currentPage === 1, false));

                        const maxBtns = 5;
                        let pStart = Math.max(1, currentPage - Math.floor(maxBtns / 2));
                        let pEnd = Math.min(totalPages, pStart + maxBtns - 1);
                        if (pEnd - pStart + 1 < maxBtns) pStart = Math.max(1, pEnd - maxBtns + 1);

                        for (let p = pStart; p <= pEnd; p++) {
                            paginationEl.appendChild(makeBtn(String(p), p, false, p === currentPage));
                        }

                        paginationEl.appendChild(makeBtn('Mbele ›', currentPage + 1, currentPage === totalPages, false));
                    }
                }

                perPageSelect.addEventListener('change', () => {
                    currentPage = 1;
                    renderTable();
                });

                searchInput.addEventListener('input', () => {
                    currentPage = 1;
                    renderTable();
                });

                renderTable();
            });
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.refreshIcons();
            window.initTomSelects();
            window.initMoneyInputs();
            window.initDataTables();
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