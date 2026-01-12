<nav x-data="{ open: false }" class="glass-panel fixed top-0 left-0 right-0 w-full z-50 border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Side: Logo + Navigation -->
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:shadow-violet-500/40 transition-shadow">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="hidden sm:block font-bold text-lg text-white">{{ config('app.name', 'Store') }}</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            Dashboard
                        </span>
                    </a>
                    
                    <a href="{{ route('produk.index') }}" class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="package" class="w-4 h-4"></i>
                            Produk
                        </span>
                    </a>
                    
                    <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            Karyawan
                        </span>
                    </a>
                    
                    <a href="{{ route('orders.history') }}" class="nav-link {{ request()->routeIs('orders.history') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="receipt" class="w-4 h-4"></i>
                            Transaksi
                        </span>
                    </a>
                    
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            Laporan
                        </span>
                    </a>
                    
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="info" class="w-4 h-4"></i>
                            Tentang
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right Side: Cart + User Menu -->
            <div class="flex items-center gap-4">
                <!-- Cart Button -->
                <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors group">
                    <i data-lucide="shopping-cart" class="w-5 h-5 text-slate-300 group-hover:text-white transition-colors"></i>
                    @php $cart_count = \App\Models\Cart::where('user_id', Auth::id())->sum('qty'); @endphp
                    @if ($cart_count > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 flex items-center justify-center text-xs font-bold text-white bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-full shadow-lg">
                        {{ $cart_count > 9 ? '9+' : $cart_count }}
                    </span>
                    @endif
                </a>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-3 px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-400 to-cyan-400 flex items-center justify-center text-sm font-bold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-white">{{ Auth::user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="flex items-center gap-2 text-rose-400 hover:text-rose-300">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <!-- Mobile Menu Button -->
                <button @click="open = !open" class="lg:hidden p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden lg:hidden glass-panel border-t border-white/5">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Dashboard
            </a>
            
            <a href="{{ route('produk.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('produk.*') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="package" class="w-5 h-5"></i>
                Produk
            </a>
            
            <a href="{{ route('absensi.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('absensi.*') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="users" class="w-5 h-5"></i>
                Karyawan
            </a>
            
            <a href="{{ route('orders.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('orders.history') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="receipt" class="w-5 h-5"></i>
                Transaksi
            </a>
            
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('reports.*') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                Laporan
            </a>
            
            <a href="{{ route('about') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('about') ? 'bg-violet-500/20 text-white' : 'text-slate-300 hover:bg-white/5' }} transition-colors">
                <i data-lucide="info" class="w-5 h-5"></i>
                Tentang
            </a>
        </div>

        <!-- Mobile User Info -->
        <div class="px-4 py-4 border-t border-white/5">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-400 to-cyan-400 flex items-center justify-center text-lg font-bold text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-medium text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-slate-400">{{ Auth::user()->email }}</div>
                </div>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-300 hover:bg-white/5 transition-colors">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    Profil Saya
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-xl text-rose-400 hover:bg-rose-500/10 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>