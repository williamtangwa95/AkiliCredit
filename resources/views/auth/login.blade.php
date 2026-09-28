<!DOCTYPE html>
<html lang="sw" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingia - DebtTrack & Lending Control</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="h-full flex items-center justify-center p-6 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black font-sans text-slate-100 antialiased">
    <div class="w-full max-w-md space-y-8">
        <!-- Logo & Branding -->
        <div class="text-center space-y-3">
            <div class="inline-flex h-16 w-16 rounded-2xl bg-gradient-to-tr from-cyan-500 to-blue-600 items-center justify-center shadow-2xl shadow-cyan-500/30">
                <i data-lucide="wallet-cards" class="w-9 h-9 text-white"></i>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">DebtTrack & Lending System</h1>
            <p class="text-xs text-slate-400">Ingiza taarifa zako ili kuendelea kwenye dashbodi</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-3xl p-8 shadow-2xl shadow-black/60 space-y-6">
            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-medium space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('info'))
                <div class="p-3.5 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 text-xs font-medium">
                    {{ session('info') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <!-- Email Field -->
                <div class="space-y-2">
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Barua Pepe (Email)</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-5 h-5 text-slate-500 absolute left-3.5 top-3"></i>
                        <input type="email" id="email" name="email" value="{{ old('email', 'williamtangwa95@gmail.com') }}" required autofocus
                               class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                               placeholder="jina@kampuni.com">
                    </div>
                </div>

                <!-- Password Field -->
                <div class="space-y-2">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Nenosiri (Password)</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-5 h-5 text-slate-500 absolute left-3.5 top-3"></i>
                        <input type="password" id="password" name="password" required value="password123"
                               class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                               placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-slate-300">
                        <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-cyan-500 focus:ring-cyan-500 focus:ring-offset-slate-900">
                        <span>Nikumbuke</span>
                    </label>
                    <span class="text-slate-500">Nenosiri la awali: <code class="text-cyan-400">password123</code></span>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 font-semibold text-sm text-white shadow-lg shadow-cyan-500/25 transition-all flex items-center justify-center gap-2">
                    <span>Ingia kwenye Mfumo</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <div class="text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} DebtTrack & Lending Control System. Haki zote zimehifadhiwa.
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
