<x-app-layout>
    {{-- 1. HEADER HALAMAN --}}
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Riwayat Transaksi') }}
            </h2>
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    {{-- 2. KONTEN UTAMA --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Filter Section --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                <form method="GET" action="{{ route('orders.history') }}" class="space-y-4">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Filter Transaksi</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        {{-- Filter Tahun --}}
                        <div>
                            <label for="year" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Tahun</label>
                            <select name="year" id="year" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Semua Tahun --</option>
                                @foreach($availableYears as $year)
                                    <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Bulan --}}
                        <div>
                            <label for="month" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Bulan</label>
                            <select name="month" id="month" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Semua Bulan --</option>
                                <option value="1" @selected(request('month') == '1')>Januari</option>
                                <option value="2" @selected(request('month') == '2')>Februari</option>
                                <option value="3" @selected(request('month') == '3')>Maret</option>
                                <option value="4" @selected(request('month') == '4')>April</option>
                                <option value="5" @selected(request('month') == '5')>Mei</option>
                                <option value="6" @selected(request('month') == '6')>Juni</option>
                                <option value="7" @selected(request('month') == '7')>Juli</option>
                                <option value="8" @selected(request('month') == '8')>Agustus</option>
                                <option value="9" @selected(request('month') == '9')>September</option>
                                <option value="10" @selected(request('month') == '10')>Oktober</option>
                                <option value="11" @selected(request('month') == '11')>November</option>
                                <option value="12" @selected(request('month') == '12')>Desember</option>
                            </select>
                        </div>

                        {{-- Filter Status --}}
                        <div>
                            <label for="filter_status" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-1">Status</label>
                            <select name="filter_status" id="filter_status" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Semua Status --</option>
                                <option value="paid" @selected(request('filter_status') == 'paid')>Pembayaran Lunas</option>
                                <option value="pending" @selected(request('filter_status') == 'pending')>Pembayaran Pending</option>
                                <option value="cancelled" @selected(request('filter_status') == 'cancelled')>Pembayaran Batal</option>
                                <option value="delivery_pending" @selected(request('filter_status') == 'delivery_pending')>Belum Dikirim</option>
                                <option value="delivery_selesai" @selected(request('filter_status') == 'delivery_selesai')>Sudah Dikirim</option>
                                <option value="delivery_returned" @selected(request('filter_status') == 'delivery_returned')>Retur</option>
                            </select>
                        </div>

                        {{-- Tombol Filter & Reset --}}
                        <div class="flex items-end gap-2">
                            <button type="submit" class="w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('orders.history') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Statistik Ringkas (Opsional) --}}
            <div class="flex items-center justify-between px-2">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Total Transaksi: <span class="font-bold text-gray-900 dark:text-white">{{ $orders->count() }}</span>
                </div>
            </div>

            {{-- LIST TRANSAKSI --}}
            <div class="space-y-6">
                @forelse($orders as $order)
                    {{-- KARTU ORDER (Menggunakan Alpine.js untuk Expand/Collapse) --}}
                    <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700 transition hover:shadow-md">
                        
                        {{-- Header Kartu (Selalu Terlihat) --}}
                        <div class="p-6 flex flex-wrap items-center justify-between gap-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition" @click="open = !open">
                            
                            {{-- Info Utama Kiri --}}
                            <div class="flex items-center gap-6">
                                {{-- Ikon --}}
                                <div class="hidden sm:flex h-12 w-12 rounded-full bg-indigo-50 dark:bg-indigo-900/30 items-center justify-center text-indigo-600 dark:text-indigo-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </div>

                                <div>
                                    <div class="flex items-center gap-3 mb-1">
                                        <span class="text-lg font-bold text-gray-900 dark:text-white">
                                            Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                        {{-- Badge Status Pembayaran --}}
                                        @php
                                            $badgeColor = match($order->status) {
                                                'paid' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                            };
                                            $statusLabel = match($order->status) {
                                                'paid' => 'Lunas',
                                                'pending' => 'Menunggu',
                                                'cancelled' => 'Batal',
                                                default => $order->status,
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeColor }}">
                                            {{ $statusLabel }}
                                        </span>

                                        {{-- Badge Status Pengiriman (Hanya jika tidak "Ambil Sendiri") --}}
                                        @if($order->shipping_method !== 'pickup' && $order->status === 'paid')
                                            @php
                                                $deliveryColor = match($order->delivery_status) {
                                                    'pending' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                                    'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                                    'returned' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
                                                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                                };
                                                $deliveryLabel = match($order->delivery_status) {
                                                    'pending' => 'Pending Pengiriman',
                                                    'selesai' => 'Selesai Dikirim',
                                                    'returned' => 'Dikembalikan',
                                                    default => $order->delivery_status,
                                                };
                                            @endphp
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $deliveryColor }}">
                                                {{ $deliveryLabel }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y, H:i') }}
                                    </div>
                                </div>
                            </div>

                            {{-- Info Utama Kanan --}}
                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <div class="text-xs text-gray-500 dark:text-gray-400 uppercase">Total Bayar</div>
                                    <div class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                {{-- Tombol Panah (Berputar saat diklik) --}}
                                <button class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition text-gray-500 dark:text-gray-400">
                                    <svg class="w-5 h-5 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Area Detail (Collapsible dengan Alpine.js) --}}
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/30 px-6 py-6">
                            
                            {{-- Tabel Item --}}
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 mb-4">Rincian Barang</h4>
                            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                                <table class="w-full text-sm text-left">
                                    <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-100 dark:bg-gray-700 border-b dark:border-gray-600">
                                        <tr>
                                            <th class="px-4 py-3">Produk</th>
                                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                                            <th class="px-4 py-3 text-center">Qty</th>
                                            <th class="px-4 py-3 text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                        @foreach($order->items as $item)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100">
                                                {{ $item->nama }}
                                            </td>
                                            <td class="px-4 py-3 text-right text-gray-600 dark:text-gray-400">
                                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-400">
                                                {{ $item->qty }}
                                            </td>
                                            <td class="px-4 py-3 text-right font-medium text-gray-900 dark:text-gray-100">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Informasi Tambahan (Alamat & Pembayaran) --}}
                            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">Alamat Pengiriman</span>
                                    <div class="p-3 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300">
                                        {{ $order->shipping_address ?? 'Alamat tidak tersedia' }}
                                    </div>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">Metode Pembayaran</span>
                                    <div class="p-3 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 uppercase">
                                        {{ $order->payment_method ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Status Pengiriman (Hanya untuk delivery orders) --}}
                            @if($order->shipping_method !== 'pickup' && $order->status === 'paid')
                                <div class="mt-6 p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 mb-2">Status Pengiriman Barang</h4>
                                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                                Ubah status pengiriman barang anda di bawah ini setelah barang diterima
                                            </p>
                                        </div>
                                        <select id="delivery-status-{{ $order->id }}" 
                                                class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm font-medium transition-colors hover:border-blue-400 dark:hover:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                onchange="updateDeliveryStatus({{ $order->id }}, this.value)">
                                            <option value="pending" @selected($order->delivery_status === 'pending')>Pending Pengiriman</option>
                                            <option value="selesai" @selected($order->delivery_status === 'selesai')>Selesai Dikirim</option>
                                            <option value="returned" @selected($order->delivery_status === 'returned')>Dikembalikan</option>
                                        </select>
                                    </div>
                                </div>
                            @endif

                            {{-- Detail Pengiriman & Pembayaran (Nota Lengkap) --}}
                            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 mb-4">Detail Pengiriman & Pembayaran</h4>
                                
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 text-sm">
                                    {{-- Metode Pengiriman --}}
                                    @php
                                        $shippingLabel = match($order->shipping_method) {
                                            'pickup' => 'Ambil Sendiri',
                                            'in_city' => 'Dikirim Dalam Kota',
                                            'out_city' => 'Dikirim Luar Kota',
                                            default => ucfirst($order->shipping_method),
                                        };
                                    @endphp
                                    <div class="bg-white dark:bg-gray-800 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-1">Metode</span>
                                        <span class="block text-gray-900 dark:text-gray-100">{{ $shippingLabel }}</span>
                                    </div>

                                    {{-- Jarak Pengiriman --}}
                                    @if($order->distance_km)
                                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-1">Jarak</span>
                                            <span class="block text-gray-900 dark:text-gray-100">{{ $order->distance_km }} km</span>
                                        </div>
                                    @endif

                                    {{-- Ukuran Barang --}}
                                    @if($order->meta['package_size'] ?? null)
                                        @php
                                            $sizeLabel = match($order->meta['package_size']) {
                                                'small' => 'Kecil (1.0x)',
                                                'medium' => 'Sedang (1.2x)',
                                                'large' => 'Besar (1.5x)',
                                                default => ucfirst($order->meta['package_size']),
                                            };
                                        @endphp
                                        <div class="bg-white dark:bg-gray-800 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-1">Ukuran</span>
                                            <span class="block text-gray-900 dark:text-gray-100">{{ $sizeLabel }}</span>
                                        </div>
                                    @endif

                                    {{-- Pembayaran --}}
                                    @php
                                        $paymentLabel = 'Bayar di Tempat';
                                        if ($order->payment_method === 'card') {
                                            $paymentLabel = 'Kartu ' . ucfirst($order->meta['card_type'] ?? 'Kredit');
                                        } elseif ($order->payment_method === 'bank') {
                                            $paymentLabel = 'Transfer ' . strtoupper($order->meta['bank_name'] ?? 'Bank');
                                        }
                                    @endphp
                                    <div class="bg-white dark:bg-gray-800 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-1">Pembayaran</span>
                                        <span class="block text-gray-900 dark:text-gray-100 text-xs">{{ $paymentLabel }}</span>
                                    </div>
                                </div>

                                {{-- Summary Biaya --}}
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                                    @php
                                        $subtotal = $order->total - $order->shipping_cost;
                                    @endphp
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                            <span>Subtotal Produk:</span>
                                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                            <span>Ongkos Kirim:</span>
                                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="border-t border-gray-300 dark:border-gray-600 pt-2 mt-2 flex justify-between font-bold text-base text-gray-900 dark:text-white">
                                            <span>Total Bayar:</span>
                                            <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Aksi (Print Nota) --}}
                            <div class="mt-6 flex flex-wrap gap-3 justify-end">
                                <a href="{{ route('checkout.print-nota', ['order' => $order->id]) }}" 
                                   target="_blank"
                                   class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4H9a2 2 0 00-2 2v2a2 2 0 002 2h4a2 2 0 002-2v-2a2 2 0 00-2-2zm0 0H7m4 0v2m0-6V9a2 2 0 012-2h2a2 2 0 012 2v2"></path>
                                    </svg>
                                    Print Nota
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    {{-- Empty State (Jika Kosong) --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center border border-gray-100 dark:border-gray-700">
                        <div class="mx-auto h-24 w-24 bg-indigo-50 dark:bg-indigo-900/20 rounded-full flex items-center justify-center mb-4">
                            <svg class="h-12 w-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Belum ada transaksi</h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto">
                            Anda belum pernah melakukan pembelian. Yuk mulai belanja produk-produk menarik kami!
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('produk.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Mulai Belanja Sekarang
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination (Jika ada) --}}
            {{-- <div class="mt-6">
                {{ $orders->links() }}
            </div> --}}
            
        </div>
    </div>

    {{-- Script untuk Update Delivery Status --}}
    <script>
        function updateDeliveryStatus(orderId, newStatus) {
            fetch(`/api/orders/${orderId}/delivery-status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    delivery_status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message using Sweet Alert
                    window.showAlert({
                        type: 'success',
                        title: 'Berhasil!',
                        message: 'Status pengiriman berhasil diperbarui!'
                    });
                    // Reload page after a short delay
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    window.showAlert({
                        type: 'error',
                        title: 'Gagal',
                        message: 'Gagal mengubah status: ' + (data.message || 'Terjadi kesalahan')
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                window.showAlert({
                    type: 'error',
                    title: 'Error',
                    message: 'Terjadi kesalahan saat mengubah status'
                });
            });
        }
    </script>
</x-app-layout>