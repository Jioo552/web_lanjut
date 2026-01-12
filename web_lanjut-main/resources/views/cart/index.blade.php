<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white">Keranjang Belanja</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-panel rounded-2xl p-6">
                <!-- Shopping Cart Title -->
                <div class="flex items-center justify-between mb-8 pb-6 border-b border-white/10">
                    <div>
                        <h3 class="text-xl font-bold text-white">Items Keranjang</h3>
                        <p class="text-slate-400 mt-1">Kelola item belanja Anda sebelum checkout</p>
                    </div>
                    <span class="text-sm px-3 py-1 rounded-full bg-violet-500/20 text-violet-400 font-medium">
                        {{ count($cartItems) }} Item
                    </span>
                </div>

                @php
                    $cart = is_array($cartItems) ? $cartItems : [];
                    $total = collect($cart)->sum(fn($item) => ($item['harga'] ?? 0) * ($item['qty'] ?? 0));
                @endphp

                @if(count($cart) > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items List -->
                    <div class="flex-1 overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-sm font-medium text-slate-400 border-b border-white/5">
                                    <th class="pb-4 w-1/2">Produk</th>
                                    <th class="pb-4 text-center">Qty</th>
                                    <th class="pb-4 text-right">Total</th>
                                    <th class="pb-4 w-10"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach($cart as $id => $item)
                                <tr class="group hover:bg-white/5 transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 rounded-xl bg-slate-800 overflow-hidden flex-shrink-0 border border-white/5">
                                                <img src="{{ isset($item['foto']) ? asset('storage/' . $item['foto']) : 'https://via.placeholder.com/64x64?text=Item' }}" 
                                                     alt="{{ $item['nama'] ?? 'Produk' }}"
                                                     class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <h4 class="font-medium text-white mb-1 group-hover:text-violet-400 transition-colors">
                                                    {{ $item['nama'] ?? 'Produk Tidak Valid' }}
                                                </h4>
                                                <div class="text-sm text-slate-400">
                                                    Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }} / item
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="decrement">
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 flex items-center justify-center transition-colors">
                                                    <i data-lucide="minus" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                            
                                            <span class="w-8 text-center font-medium text-white">{{ $item['qty'] ?? 1 }}</span>

                                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="increment">
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 flex items-center justify-center transition-colors">
                                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    
                                    <td class="py-4 text-right">
                                        <span class="font-bold text-white">
                                            Rp {{ number_format(($item['harga'] ?? 0) * ($item['qty'] ?? 0), 0, ',', '.') }}
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 pl-4 text-right">
                                        <form action="{{ route('cart.destroy', $id) }}" method="POST" 
                                              onsubmit="event.preventDefault(); window.showAlert({
                                                  type:'warning', 
                                                  title:'Hapus Item?', 
                                                  message:'Item ini akan dihapus dari keranjang', 
                                                  autoClose: false,
                                                  onConfirm: () => this.submit()
                                              })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-500 hover:text-rose-400 transition-colors">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Card -->
                    <div class="w-full lg:w-80">
                        <div class="glass-card sticky top-24">
                            <h4 class="text-lg font-bold text-white mb-4">Ringkasan</h4>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-slate-400">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-slate-400">
                                    <span>Pajak (0%)</span>
                                    <span>Rp 0</span>
                                </div>
                                <div class="border-t border-white/10 pt-3 flex justify-between items-center">
                                    <span class="font-medium text-white">Total</span>
                                    <span class="text-xl font-bold text-violet-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="btn-primary w-full flex items-center justify-center gap-2 mb-3">
                                <span>Checkout</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                            
                            <a href="{{ route('produk.index') }}" class="btn-secondary w-full flex items-center justify-center gap-2">
                                <span>Lanjut Belanja</span>
                            </a>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Keranjang Kosong</h3>
                    <p class="text-slate-400 mb-8">Wah, keranjang belanja Anda masih kosong nih!</p>
                    <a href="{{ route('produk.index') }}" class="btn-primary inline-flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        <span>Mulai Belanja</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>