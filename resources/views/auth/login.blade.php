<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Log In') }} - DebtTrack & Lending Control</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            500: '#0066fe',
                            600: '#0052cc',
                        }
                    },
                    boxShadow: {
                        'brand': '0 10px 25px -5px rgba(0, 102, 254, 0.3), 0 8px 10px -6px rgba(0, 102, 254, 0.2)',
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex items-center justify-center p-4 sm:p-6 bg-gradient-to-br from-blue-50 via-white to-slate-100 font-sans text-slate-800 antialiased relative min-h-screen">
    
    <!-- Top Floating Language Switcher -->
    <div class="absolute top-4 sm:top-6 right-4 sm:right-6">
        <div class="inline-flex p-1 bg-white border border-slate-200/90 rounded-2xl shadow-sm">
            <a href="{{ route('lang.switch', 'sw') }}" 
               class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition-all {{ app()->getLocale() === 'sw' ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:text-[rgb(0,102,254)]' }}">
                <span>🇹🇿</span>
                <span>Swahili</span>
            </a>
            <a href="{{ route('lang.switch', 'en') }}" 
               class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition-all {{ app()->getLocale() === 'en' ? 'bg-[rgb(0,102,254)] text-white shadow-brand' : 'text-slate-600 hover:text-[rgb(0,102,254)]' }}">
                <span>🇺🇸</span>
                <span>English</span>
            </a>
        </div>
    </div>

    <div class="w-full max-w-md space-y-6">
        <!-- Logo & Branding -->
        <div class="text-center space-y-2.5">
            <div class="inline-flex h-20 w-20 rounded-3xl bg-white border border-blue-100 p-2 items-center justify-center shadow-brand overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="DebtTrack Logo" class="h-full w-full object-contain rounded-2xl">
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">{{ __('DebtTrack & Lending System') }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium">{{ __('Enter your credentials to access your dashboard') }}</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-8 shadow-xl shadow-blue-500/5 space-y-6">
            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('info'))
                <div class="p-3.5 rounded-2xl bg-blue-50 border border-blue-200 text-[rgb(0,102,254)] text-xs font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4 sm:space-y-5">
                @csrf

                <!-- Email Field -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">{{ __('Email Address') }}</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-5 h-5 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="email" id="email" name="email" value="{{ old('email', 'williamtangwa95@gmail.com') }}" required autofocus
                               class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] focus:ring-2 focus:ring-blue-100 transition-all font-medium"
                               placeholder="jina@kampuni.com">
                    </div>
                </div>

                <!-- Password Field with Eye Toggle -->
                <div class="space-y-1.5" x-data="{ showPass: false }">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">{{ __('Password') }}</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3.5 top-3"></i>
                        <input :type="showPass ? 'text' : 'password'" id="password" name="password" required value="password123"
                               class="w-full pl-11 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] focus:ring-2 focus:ring-blue-100 transition-all font-medium"
                               placeholder="••••••••">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-2.5 text-slate-400 hover:text-[rgb(0,102,254)] transition-colors p-1" title="Toggle password visibility">
                            <i class="bi text-base leading-none" :class="showPass ? 'bi-eye-slash text-[rgb(0,102,254)]' : 'bi-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600 hover:text-slate-900 font-medium">
                        <input type="checkbox" name="remember" class="rounded bg-slate-100 border-slate-300 text-[rgb(0,102,254)] focus:ring-[rgb(0,102,254)]">
                        <span>{{ __('Remember Me') }}</span>
                    </label>
                    <span class="text-slate-500">{{ __('Initial password') }}: <code class="text-[rgb(0,102,254)] font-bold">password123</code></span>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full py-3 sm:py-3.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] font-bold text-sm text-white shadow-brand transition-all flex items-center justify-center gap-2 mt-2">
                    <span>{{ __('Log In') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <div class="text-center text-xs text-slate-400 font-medium">
            &copy; {{ date('Y') }} DebtTrack & Lending Control System.
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
