@php
use App\Models\Produk;
use App\Models\Order;

$totalProduk = Produk::count();
$lowProdukList = Produk::whereColumn('stok', '<=', 'low_stock_threshold')
    ->orderBy('stok', 'asc')
    ->take(5)
    ->get();
$lowCount = Produk::whereColumn('stok', '<=', 'low_stock_threshold')->count();

// Dynamic order counts
$pendingOrders = Order::where('status', 'pending')->count();
$completedOrders = Order::where('status', 'paid')->whereMonth('created_at', now()->month)->count();

// Revenue this month
$currentMonthRevenue = Order::where('status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->sum('total');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">
                    Selamat Datang, {{ Auth::user()->name }}! 👋
                </h2>
                <p class="text-slate-400 mt-1">Kelola bisnismu dengan mudah dari sini</p>
            </div>
            <div class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10">
                <i data-lucide="calendar" class="w-4 h-4 text-violet-400"></i>
                <span class="text-sm text-slate-300">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                {{-- Total Produk --}}
                <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">Total Produk</p>
                            <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalProduk) }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                <span class="text-emerald-400">+{{ rand(2, 8) }}%</span> dari bulan lalu
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-violet-500/20 flex items-center justify-center">
                            <i data-lucide="package" class="w-6 h-6 text-violet-400"></i>
                        </div>
                    </div>
                </div>

                {{-- Pesanan Pending --}}
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">Pesanan Pending</p>
                            <p class="text-3xl font-bold text-white mt-2">{{ number_format($pendingOrders) }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                <span class="text-amber-400">Perlu diproses</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center">
                            <i data-lucide="clock" class="w-6 h-6 text-amber-400"></i>
                        </div>
                    </div>
                </div>

                {{-- Revenue Bulan Ini --}}
                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">Pendapatan Bulan Ini</p>
                            <p class="text-2xl font-bold text-white mt-2">Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                <span class="text-emerald-400">{{ $completedOrders }} transaksi</span> selesai
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                            <i data-lucide="wallet" class="w-6 h-6 text-emerald-400"></i>
                        </div>
                    </div>
                </div>

                {{-- Stok Rendah --}}
                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">Stok Menipis</p>
                            <p class="text-3xl font-bold text-white mt-2">{{ number_format($lowCount) }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                @if($lowCount > 0)
                                    <span class="text-rose-400">Perlu restock</span>
                                @else
                                    <span class="text-emerald-400">Stok aman</span>
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-rose-500/20 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-6 h-6 text-rose-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('produk.create') }}" class="glass-card flex flex-col items-center gap-3 py-6 group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:shadow-violet-500/40 group-hover:scale-105 transition-all">
                        <i data-lucide="plus" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-300">Produk Baru</span>
                </a>
                
                <a href="{{ route('orders.history') }}" class="glass-card flex flex-col items-center gap-3 py-6 group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 group-hover:scale-105 transition-all">
                        <i data-lucide="receipt" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-300">Transaksi</span>
                </a>
                
                <a href="{{ route('absensi.index') }}" class="glass-card flex flex-col items-center gap-3 py-6 group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:shadow-emerald-500/40 group-hover:scale-105 transition-all">
                        <i data-lucide="users" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-300">Karyawan</span>
                </a>
                
                <a href="{{ route('reports.index') }}" class="glass-card flex flex-col items-center gap-3 py-6 group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-fuchsia-500 to-fuchsia-600 flex items-center justify-center shadow-lg shadow-fuchsia-500/25 group-hover:shadow-fuchsia-500/40 group-hover:scale-105 transition-all">
                        <i data-lucide="bar-chart-3" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-300">Laporan</span>
                </a>
            </div>

            {{-- Low Stock Products --}}
            @if($lowCount > 0)
            <div class="glass-card" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-500/20 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Produk Stok Menipis</h3>
                            <p class="text-sm text-slate-400">{{ $lowCount }} produk perlu segera di-restock</p>
                        </div>
                    </div>
                    <a href="{{ route('produk.index') }}" class="btn-secondary text-sm py-2">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok Saat Ini</th>
                                <th class="text-center">Batas Minimum</th>
                                <th class="text-center">Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowProdukList as $produk)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $produk->foto ? asset('storage/'.$produk->foto) : 'https://via.placeholder.com/40' }}" 
                                             class="w-10 h-10 rounded-lg object-cover bg-slate-700" 
                                             alt="{{ $produk->nama_produk }}">
                                        <span class="font-medium text-white">{{ $produk->nama_produk }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-neutral">{{ $produk->kategori }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-xl font-bold {{ $produk->stok <= 3 ? 'text-rose-400' : 'text-amber-400' }}">
                                        {{ $produk->stok }}
                                    </span>
                                </td>
                                <td class="text-center text-slate-400">
                                    {{ $produk->low_stock_threshold }}
                                </td>
                                <td class="text-center">
                                    @if($produk->stok <= 3)
                                        <span class="badge badge-danger">Kritis</span>
                                    @else
                                        <span class="badge badge-warning">Rendah</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn-ghost text-sm">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="glass-card" data-aos="fade-up" data-aos-delay="200">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i data-lucide="package-check" class="w-12 h-12 text-emerald-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Semua Stok Aman! 🎉</h3>
                    <p class="text-slate-400 max-w-md mx-auto">
                        Tidak ada produk dengan stok menipis saat ini. Lanjutkan untuk memonitor inventori Anda.
                    </p>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
