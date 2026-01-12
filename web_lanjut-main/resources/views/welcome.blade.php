<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-950 text-white min-h-screen flex flex-col relative overflow-x-hidden">
    
    <!-- Animated Background -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] bg-violet-600/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-[40%] -right-[10%] w-[40%] h-[40%] bg-cyan-500/15 rounded-full blur-[100px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[30%] h-[30%] bg-indigo-500/15 rounded-full blur-[80px]" style="animation-delay: 4s"></div>
    </div>

    <!-- Navigation -->
    <nav class="w-full z-50 py-6">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-violet-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                    {{ config('app.name') }}
                </span>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-white transition-colors">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-secondary text-sm">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="flex-1 flex items-center justify-center relative">
        <div class="max-w-7xl mx-auto px-6 py-16 text-center z-10">
            
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-violet-300 mb-8 animate-fade-in-up">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-violet-500"></span>
                </span>
                New 3.0 Update Available
            </div>

            <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-8 bg-clip-text text-transparent bg-gradient-to-b from-white via-white to-slate-500 animate-fade-in-up" style="animation-delay: 0.1s">
                The Future of <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-cyan-400">Digital Commerce</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto mb-10 animate-fade-in-up" style="animation-delay: 0.2s">
                Experience a seamless, powerful, and beautiful platform designed to elevate your business operations. Built with modern technology for maximum performance.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up" style="animation-delay: 0.3s">
                <a href="{{ route('login') }}" class="btn-primary flex items-center gap-2 px-8 py-4 text-lg">
                    <span>Get Started</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#features" class="btn-secondary px-8 py-4 text-lg">Learn More</a>
            </div>

            <!-- UI Preview floating -->
            <div class="mt-20 relative mx-auto max-w-5xl animate-fade-in-up" style="animation-delay: 0.5s">
                <div class="absolute -inset-1 bg-gradient-to-r from-violet-500 to-cyan-500 rounded-2xl blur opacity-20"></div>
                <div class="glass-panel p-2 rounded-2xl overflow-hidden shadow-2xl">
                    <div class="bg-slate-900 rounded-xl overflow-hidden border border-white/5 aspect-[16/9] relative">
                        <!-- Mockup Content -->
                        <div class="absolute inset-0 flex items-center justify-center bg-slate-900">
                             <div class="text-center">
                                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-violet-500/20 to-cyan-500/20 flex items-center justify-center border border-white/10">
                                    <svg class="w-8 h-8 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                </div>
                                <p class="text-slate-500 text-sm">Apps Dashboard Preview</p>
                             </div>
                        </div>
                         <!-- Add actual image if available, else CSS shapes -->
                         <div class="absolute top-0 left-0 w-full h-12 border-b border-white/5 flex items-center px-4 gap-2">
                             <div class="w-3 h-3 rounded-full bg-rose-500/50"></div>
                             <div class="w-3 h-3 rounded-full bg-amber-500/50"></div>
                             <div class="w-3 h-3 rounded-full bg-emerald-500/50"></div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-white/5 py-12 bg-slate-950 relative z-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-slate-500 text-sm">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. 
            </p>
        </div>
    </footer>

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>
