<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('Welcome') }} - {{ config('app.name', 'ZCC Dashboard') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts

    <!-- Tailwind CSS Script for reliable utility building -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="antialiased bg-slate-900 text-slate-100 min-h-full flex flex-col font-sans selection:bg-emerald-500 selection:text-slate-900">

    <!-- Top Glow Effects -->
    <div
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[500px] pointer-events-none opacity-20 bg-[radial-gradient(ellipse_at_top,var(--color-emerald-500),transparent_60%)] z-0">
    </div>

    <!-- Navigation Header -->
    <header class="relative z-10 border-b border-slate-800 bg-slate-900/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <!-- Abstract Professional Logo Container -->
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <svg class="w-5 h-5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <span
                    class="font-bold text-lg tracking-tight text-white bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
                    {{ config('app.name', 'ZCC Dashboard') }}
                </span>
            </div>

            <nav class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="text-sm font-medium text-emerald-400 hover:text-emerald-300 transition-colors">
                            {{ __('Dashboard') }} &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-slate-400 hover:text-white transition-colors py-2 px-3">
                            {{ __('Log in') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="text-sm font-medium bg-emerald-600 hover:bg-emerald-500 text-white transition-all px-4 py-2 rounded-lg shadow-sm shadow-emerald-900/50 hover:scale-[1.02] active:scale-[0.98]">
                                {{ __('Register') }}
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Main Content Area -->
    <main
        class="relative z-10 flex-1 flex flex-col justify-center max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">

        <!-- Hero Section -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-6 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                {{ __('Welcome') }}
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white mb-6 leading-[1.1]">
                {{ __('Zion Christian Church') }} <br class="hidden sm:inline" />
                <span class="bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400 bg-clip-text text-transparent">
                    {{ __('Transport Monitoring Dashboard') }}
                </span>
            </h1>

            <p class="text-base sm:text-lg text-slate-400 leading-relaxed max-w-2xl mx-auto">
                {{ __('Update iyi inoratidza maBuses akauya kubva nezuro BIG CHITATU,  kusvika nhasi 2 April BIG THURSDAY (Sunday School Conference)  as at (6:30a.m)') }}
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="group inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-semibold text-sm px-6 py-3 rounded-xl shadow-lg shadow-emerald-950/50 transition-all hover:scale-[1.02]">
                    {{ __('Get Started') }}
                    <svg class="w-4 h-4 text-emerald-200 group-hover:translate-x-0.5 transition-transform"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
                <a href="#features"
                    class="inline-flex items-center bg-slate-800/80 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-700/60 font-semibold text-sm px-6 py-3 rounded-xl transition-all">
                    {{ __('Learn More') }}
                </a>
            </div>
        </div>

        <!-- Professional Value Cards Section -->
        <div id="features" class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mt-4">

            <!-- Card 1 -->
            <div
                class="relative group rounded-2xl bg-slate-800/40 border border-slate-800 p-6 lg:p-8 hover:bg-slate-800/60 hover:border-slate-700/80 transition-all duration-300">
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500/0 via-emerald-500/40 to-emerald-500/0 opacity-0 group-hover:opacity-100 transition-opacity rounded-t-2xl">
                </div>
                <div
                    class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-5 border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">{{ __('Real-time Analytics') }}</h3>
                <p class="text-sm text-slate-400 leading-relaxed">
                    {{ __('Monitor your data in real-time with sub-millisecond propagation delays.') }}
                </p>
            </div>

            <!-- Card 2 -->
            <div
                class="relative group rounded-2xl bg-slate-800/40 border border-slate-800 p-6 lg:p-8 hover:bg-slate-800/60 hover:border-slate-700/80 transition-all duration-300">
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500/0 via-emerald-500/40 to-emerald-500/0 opacity-0 group-hover:opacity-100 transition-opacity rounded-t-2xl">
                </div>
                <div
                    class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-5 border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">{{ __('Hardened Security') }}</h3>
                <p class="text-sm text-slate-400 leading-relaxed">
                    {{ __('Protect your data with enterprise-grade security measures.') }}
                </p>
            </div>

            <!-- Card 3 -->
            <div
                class="relative group rounded-2xl bg-slate-800/40 border border-slate-800 p-6 lg:p-8 hover:bg-slate-800/60 hover:border-slate-700/80 transition-all duration-300">
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500/0 via-emerald-500/40 to-emerald-500/0 opacity-0 group-hover:opacity-100 transition-opacity rounded-t-2xl">
                </div>
                <div
                    class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-5 border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">{{ __('Modular Workspace') }}</h3>
                <p class="text-sm text-slate-400 leading-relaxed">
                    {{ __('Adapt to your unique workflow with our flexible, modular design.') }}
                </p>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-slate-800/60 bg-slate-950/40 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            &copy; {{ date('Y') }} {{ config('app.name', 'ZCC Dashboard') }}. All rights reserved. Built by OPTech
            Solutions.

        </div>
    </footer>

</body>

</html>
