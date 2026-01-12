<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Katalog Produk</h2>
                <p class="text-slate-400 mt-1">Temukan dan kelola semua produk Anda</p>
            </div>
            
            @if (Auth::user()->is_admin ?? true)
                <a href="{{ route('produk.create') }}" class="btn-primary flex items-center gap-2 group">
                    <i data-lucide="plus" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                    <span>Tambah Produk</span>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Filters & Search -->
            <div class="glass-panel rounded-2xl p-4 mb-8 sticky top-24 z-30 transition-all duration-300">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1 relative">
                        <form action="{{ route('produk.index') }}" method="get">
                            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                            <input type="text" name="kata_kunci" value="{{ request('kata_kunci') }}" 
                                   class="w-full pl-12 pr-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all"
                                   placeholder="Cari nama produk, SKU, atau deskripsi...">
                            @if(request('kategori'))
                                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                            @endif
                        </form>
                    </div>

                    <!-- Category Filter -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" 
                                class="w-full lg:w-48 flex items-center justify-between px-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white hover:border-violet-500/50 transition-colors">
                            <span class="truncate">{{ request('kategori') ?: 'Semua Kategori' }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 ml-2 text-slate-400 transition-transform" :class="{'rotate-180': open}"></i>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute right-0 mt-2 w-56 glass-panel rounded-xl shadow-xl z-50 overflow-hidden"
                             style="display: none;">
                            <div class="max-h-64 overflow-y-auto">
                                <a href="{{ route('produk.index') }}" class="block px-4 py-2.5 text-sm text-slate-300 hover:bg-violet-500/20 hover:text-white transition-colors {{ !request('kategori') ? 'bg-violet-500/10 text-violet-400' : '' }}">
                                    Semua Kategori
                                </a>
                                @foreach($categories as $kategori)
                                    <a href="{{ route('produk.index', array_merge(request()->query(), ['kategori' => $kategori])) }}" 
                                       class="block px-4 py-2.5 text-sm text-slate-300 hover:bg-violet-500/20 hover:text-white transition-colors {{ request('kategori') == $kategori ? 'bg-violet-500/10 text-violet-400' : '' }}">
                                        {{ $kategori }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Reset Filter -->
                    @if(request('kategori') || request('kata_kunci'))
                        <a href="{{ route('produk.index') }}" class="flex items-center justify-center px-4 py-3 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 transition-colors" title="Reset Filter">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @forelse ($produks as $data)
                    <div class="product-card group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <!-- Image & Overlay -->
                        <div class="product-image relative aspect-[4/3]">
                            <img data-src="{{ $data->foto ? asset('storage/' . $data->foto) : 'https://via.placeholder.com/300x300?text=No+Image' }}"
                                 src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 225'%3E%3Crect width='100%25' height='100%25' fill='%231e293b'/%3E%3C/svg%3E"
                                 alt="{{ $data->nama_produk }}"
                                 class="w-full h-full object-cover">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex flex-col gap-2">
                                @if($data->stok <= 0)
                                    <span class="badge badge-neutral bg-slate-900/80 backdrop-blur-md">Stok Habis</span>
                                @elseif($data->stok <= $data->low_stock_threshold)
                                    <span class="badge badge-danger shadow-lg shadow-rose-500/20">Stok Menipis</span>
                                @elseif($data->is_new)
                                    <span class="badge badge-info shadow-lg shadow-cyan-500/20">Baru</span>
                                @endif
                                
                                @if($data->promo_percent)
                                    <span class="badge badge-success shadow-lg shadow-emerald-500/20">-{{ intval($data->promo_percent) }}%</span>
                                @endif
                            </div>

                            <!-- Overlay Actions -->
                            <div class="product-overlay flex items-center justify-center gap-2">
                                <button type="button" 
                                        @click="window.quickView.show({{ json_encode(['id'=>$data->id, 'nama'=>$data->nama_produk, 'harga'=>$data->harga, 'foto'=> $data->foto ? asset('storage/'.$data->foto) : 'https://via.placeholder.com/300x300?text=No+Image', 'stok'=> $data->stok, 'desc'=> $data->deskripsi ?? '']) }})"
                                        class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center hover:scale-110 transition-transform shadow-xl"
                                        title="Quick View">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                                
                                @if(Auth::user()->is_admin)
                                <a href="{{ route('produk.edit', $data->id) }}" 
                                   class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center hover:scale-110 transition-transform shadow-xl"
                                   title="Edit Produk">
                                    <i data-lucide="edit-2" class="w-5 h-5"></i>
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <div class="mb-2">
                                <span class="text-xs font-medium text-slate-400">{{ $data->kategori }}</span>
                                <h3 class="font-semibold text-white truncate hover:text-violet-400 transition-colors">
                                    <a href="{{ route('produk.show', $data) }}">{{ $data->nama_produk }}</a>
                                </h3>
                            </div>
                            
                            <div class="flex items-end justify-between gap-2">
                                <div>
                                    <div class="text-lg font-bold text-white">Rp {{ number_format($data->harga, 0, ',', '.') }}</div>
                                    <div class="text-xs text-slate-500">Stok: {{ $data->stok }}</div>
                                </div>
                                
                                @if($data->stok > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $data->id }}">
                                    <button type="submit" 
                                            onclick="event.preventDefault(); this.closest('form').submit(); flyToCart(this.closest('.product-card').querySelector('img'));"
                                            class="w-8 h-8 rounded-lg bg-violet-500/20 text-violet-400 flex items-center justify-center hover:bg-violet-500 hover:text-white transition-all shadow-lg shadow-violet-500/10 hover:shadow-violet-500/30">
                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                @else
                                <button disabled class="w-8 h-8 rounded-lg bg-slate-800 text-slate-600 flex items-center justify-center cursor-not-allowed">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                </button>
                                @endif
                            </div>

                            <!-- Inline Threshold Editor (Admin Only) -->
                            @if(Auth::user()->is_admin)
                            <div class="mt-3 pt-3 border-t border-white/5 flex items-center justify-between text-xs" x-data="{ editing: false, value: {{ $data->low_stock_threshold ?? 5 }} }">
                                <span class="text-slate-500">Min. Stok:</span>
                                <template x-if="!editing">
                                    <button @click="editing = true" class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 hover:text-white transition-colors">
                                        {{ $data->low_stock_threshold ?? 5 }}
                                    </button>
                                </template>
                                <template x-if="editing">
                                    <div class="flex items-center gap-1">
                                        <input x-model="value" type="number" class="w-10 px-1 py-0.5 text-center bg-slate-900 border border-slate-700 rounded text-white" 
                                               @keydown.enter="editing=false; updateThreshold({{ $data->id }}, value)">
                                    </div>
                                </template>
                            </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="glass-panel rounded-2xl p-12 text-center">
                            <div class="w-20 h-20 mx-auto rounded-full bg-slate-800 flex items-center justify-center mb-6">
                                <i data-lucide="search-x" class="w-10 h-10 text-slate-500"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Tidak ada produk ditemukan</h3>
                            <p class="text-slate-400 max-w-md mx-auto mb-8">
                                Coba ubah kata kunci pencarian atau filter kategori Anda, atau tambahkan produk baru.
                            </p>
                            @if (Auth::user()->is_admin ?? true)
                            <a href="{{ route('produk.create') }}" class="btn-primary inline-flex items-center gap-2">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Tambah Produk Baru
                            </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $produks->links() }}
            </div>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div x-data x-show="$store.quickView?.open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[60] flex items-center justify-center p-4"
         x-cloak>
        
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="window.quickView.close()"></div>

        <!-- content -->
        <div class="relative w-full max-w-4xl glass-panel rounded-2xl overflow-hidden shadow-2xl transform transition-all"
             @click.away="window.quickView.close()">
            
            <button @click="window.quickView.close()" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-black/70 transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2">
                <!-- Image -->
                <div class="h-64 md:h-full bg-slate-900 relative">
                    <img :src="window.quickView.product?.foto" class="w-full h-full object-cover">
                </div>

                <!-- Details -->
                <div class="p-8 flex flex-col h-full bg-slate-900/50 backdrop-blur-xl">
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-white mb-2" x-text="window.quickView.product?.nama"></h3>
                        <div class="text-2xl font-bold text-violet-400 mb-6" x-text="'Rp ' + (window.quickView.product?.harga ? Number(window.quickView.product.harga).toLocaleString('id-ID') : '0')"></div>
                        
                        <div class="prose prose-invert prose-sm mb-6 max-w-none">
                            <p class="text-slate-300" x-text="window.quickView.product?.desc || 'Tidak ada deskripsi'"></p>
                        </div>
                        
                        <div class="flex items-center gap-4 mb-6 p-4 rounded-xl bg-white/5 border border-white/5">
                            <div class="flex-1">
                                <span class="text-sm text-slate-400 block">Stok Tersedia</span>
                                <span class="text-lg font-bold text-white" x-text="window.quickView.product?.stok"></span>
                            </div>
                            <div class="w-px h-8 bg-white/10"></div> 
                            <div class="flex-1">
                                <span class="text-sm text-slate-400 block">Ketersediaan</span>
                                <span class="text-emerald-400 font-medium flex items-center gap-1" x-show="window.quickView.product?.stok > 0">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i> Tersedia
                                </span>
                                <span class="text-rose-400 font-medium flex items-center gap-1" x-show="!window.quickView.product?.stok || window.quickView.product?.stok <= 0">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i> Stok Habis
                                </span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="produk_id" :value="window.quickView.product?.id">
                        <button type="submit" 
                                :disabled="!window.quickView.product?.stok || window.quickView.product?.stok <= 0"
                                class="w-full btn-primary flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            <span>Tambah ke Keranjang</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function updateThreshold(id, value) {
        fetch(`{{ url('/produk') }}/${id}/threshold`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ low_stock_threshold: value })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.showAlert({ type: 'success', message: 'Threshold berhasil diupdate' });
            } else {
                window.showAlert({ type: 'error', message: 'Gagal update threshold' });
            }
        })
        .catch(() => window.showAlert({ type: 'error', message: 'Terjadi kesalahan' }));
    }
</script>