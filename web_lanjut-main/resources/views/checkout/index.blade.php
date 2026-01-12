<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white">Checkout Pengiriman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column: Form Details -->
                    <div class="lg:col-span-2 space-y-6">
                        
                        <!-- 1. Informasi Penerima -->
                        <div class="glass-panel p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-violet-500/20 text-violet-400 text-sm">1</span>
                                Informasi Penerima
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Penerima</label>
                                    <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name ?? '') }}" required
                                           class="w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Nomor Telepon</label>
                                    <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required
                                           class="w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Metode Pengiriman -->
                        <div class="glass-panel p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-violet-500/20 text-violet-400 text-sm">2</span>
                                Metode Pengiriman
                            </h3>

                            <div class="space-y-4">
                                <!-- Option: Pickup -->
                                <label class="relative flex items-center p-4 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:bg-white/10 hover:border-violet-500/50 transition-all group shipping-method-option" data-method="pickup">
                                    <input type="radio" name="shipping_method" value="pickup" checked class="peer sr-only">
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-500 peer-checked:border-violet-500 peer-checked:bg-violet-500 mr-4 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white group-hover:text-violet-300 transition-colors">Ambil Sendiri</div>
                                        <div class="text-sm text-slate-400">Jemput pesanan Anda langsung di toko kami</div>
                                    </div>
                                    <div class="text-emerald-400 font-bold">Gratis</div>
                                    <div class="absolute inset-0 rounded-xl border-2 border-violet-500 opacity-0 peer-checked:opacity-100 transition-all pointer-events-none"></div>
                                </label>

                                <!-- Option: Dalam Kota -->
                                <label class="relative flex items-center p-4 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:bg-white/10 hover:border-violet-500/50 transition-all group shipping-method-option" data-method="in_city">
                                    <input type="radio" name="shipping_method" value="in_city" class="peer sr-only">
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-500 peer-checked:border-violet-500 peer-checked:bg-violet-500 mr-4 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white group-hover:text-violet-300 transition-colors">Dikirim Dalam Kota</div>
                                        <div class="text-sm text-slate-400">Kami kirim langsung ke alamat Anda (Khusus area kota)</div>
                                    </div>
                                    <div class="text-violet-400 font-bold" id="in_city_price">-</div>
                                    <div class="absolute inset-0 rounded-xl border-2 border-violet-500 opacity-0 peer-checked:opacity-100 transition-all pointer-events-none"></div>
                                </label>

                                <!-- Option: Luar Kota -->
                                <label class="relative flex items-center p-4 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:bg-white/10 hover:border-violet-500/50 transition-all group shipping-method-option" data-method="out_city">
                                    <input type="radio" name="shipping_method" value="out_city" class="peer sr-only">
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-500 peer-checked:border-violet-500 peer-checked:bg-violet-500 mr-4 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white group-hover:text-violet-300 transition-colors">Dikirim Luar Kota</div>
                                        <div class="text-sm text-slate-400">Pengiriman via ekspedisi partner</div>
                                    </div>
                                    <div class="text-violet-400 font-bold" id="out_city_price">-</div>
                                    <div class="absolute inset-0 rounded-xl border-2 border-violet-500 opacity-0 peer-checked:opacity-100 transition-all pointer-events-none"></div>
                                </label>
                            </div>

                            <!-- Additional Detail Fields -->
                            <div id="distanceSection" class="mt-6 p-6 rounded-xl bg-slate-900/50 border border-white/5 hidden transition-all">
                                <div class="space-y-6">
                                    <!-- Jarak -->
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-2">Jarak Pengiriman (km)</label>
                                        <div class="relative">
                                            <input type="number" name="distance_km" id="distanceInput" min="1" step="0.5" 
                                                   class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/10 text-white focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all"
                                                   placeholder="Contoh: 5.5">
                                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500">km</div>
                                        </div>
                                        <div id="distancePriceInfo" class="mt-2 text-sm text-violet-400"></div>
                                    </div>

                                    <!-- Paket Size Option (Only for Out of City) -->
                                    <div id="packageSizeSection" class="hidden">
                                        <label class="block text-sm font-medium text-slate-300 mb-3">Ukuran Paket</label>
                                        <div class="grid grid-cols-3 gap-3">
                                            <label class="cursor-pointer">
                                                <input type="radio" name="package_size" value="small" class="peer sr-only">
                                                <div class="p-3 text-center rounded-xl bg-slate-800 border border-white/10 peer-checked:bg-violet-500/20 peer-checked:border-violet-500 peer-checked:text-violet-400 transition-all hover:bg-slate-700">
                                                    <div class="font-semibold">Kecil</div>
                                                    <div class="text-xs text-slate-400 mt-1" id="price_small">-</div>
                                                </div>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="package_size" value="medium" checked class="peer sr-only">
                                                <div class="p-3 text-center rounded-xl bg-slate-800 border border-white/10 peer-checked:bg-violet-500/20 peer-checked:border-violet-500 peer-checked:text-violet-400 transition-all hover:bg-slate-700">
                                                    <div class="font-semibold">Sedang</div>
                                                    <div class="text-xs text-slate-400 mt-1" id="price_medium">-</div>
                                                </div>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="package_size" value="large" class="peer sr-only">
                                                <div class="p-3 text-center rounded-xl bg-slate-800 border border-white/10 peer-checked:bg-violet-500/20 peer-checked:border-violet-500 peer-checked:text-violet-400 transition-all hover:bg-slate-700">
                                                    <div class="font-semibold">Besar</div>
                                                    <div class="text-xs text-slate-400 mt-1" id="price_large">-</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Alamat Lengkap -->
                                    <div id="addressSection" class="space-y-4">
                                        <label class="block text-sm font-medium text-slate-300">Detail Alamat Pengiriman</label>
                                        <textarea id="shippingAddress" name="shipping_address" rows="3" 
                                                  class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all"
                                                  placeholder="Nama jalan, nomor rumah, detail patokan..."></textarea>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <input type="text" id="city" name="city" placeholder="Kota/Kabupaten"
                                                   class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all">
                                            <input type="text" id="postalCode" name="postal_code" placeholder="Kode Pos"
                                                   class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/10 text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Metode Pembayaran -->
                        <div class="glass-panel p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-violet-500/20 text-violet-400 text-sm">3</span>
                                Metode Pembayaran
                            </h3>
                            
                            <div class="space-y-4">
                                <label class="payment-method-option relative flex items-center p-4 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:bg-white/10 hover:border-violet-500/50 transition-all group" data-method="bank">
                                    <input type="radio" name="payment_method" value="bank" checked class="peer sr-only">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center mr-4 border border-white/5">
                                        <i data-lucide="credit-card" class="w-5 h-5 text-slate-400 peer-checked:text-violet-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white">Transfer Bank</div>
                                        <div class="text-sm text-slate-400">BCA, Mandiri, BNI, BRI</div>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-500 peer-checked:border-violet-500 peer-checked:bg-violet-500 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                    <div class="absolute inset-0 rounded-xl border-2 border-violet-500 opacity-0 peer-checked:opacity-100 transition-all pointer-events-none"></div>
                                </label>
                                
                                <label class="payment-method-option relative flex items-center p-4 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:bg-white/10 hover:border-violet-500/50 transition-all group" data-method="cash">
                                    <input type="radio" name="payment_method" value="cash" class="peer sr-only">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center mr-4 border border-white/5">
                                        <i data-lucide="banknote" class="w-5 h-5 text-slate-400 peer-checked:text-violet-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white">Bayar di Tempat (COD)</div>
                                        <div class="text-sm text-slate-400">Bayar tunai saat barang sampai</div>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 border-slate-500 peer-checked:border-violet-500 peer-checked:bg-violet-500 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                                    </div>
                                    <div class="absolute inset-0 rounded-xl border-2 border-violet-500 opacity-0 peer-checked:opacity-100 transition-all pointer-events-none"></div>
                                </label>
                            </div>

                            <!-- Payment Details (Transfer) -->
                            <div id="bankSection" class="mt-6 p-4 rounded-xl bg-slate-900/50 border border-white/5">
                                <label class="block text-sm font-medium text-slate-300 mb-2">Pilih Bank</label>
                                <select id="bankSelect" name="bank_name" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/10 text-white focus:border-violet-500 focus:ring-1 focus:ring-violet-500 input-modern">
                                    <option value="">-- Pilih Bank --</option>
                                    <option value="bca">BCA (Bank Central Asia)</option>
                                    <option value="bni">BNI (Bank Negara Indonesia)</option>
                                    <option value="bri">BRI (Bank Rakyat Indonesia)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Summary -->
                    <div class="lg:col-span-1">
                        <div class="glass-panel p-6 rounded-2xl sticky top-24">
                            <h3 class="text-lg font-bold text-white mb-6">Ringkasan Pesanan</h3>
                            
                            <!-- Product List (Collapsed) -->
                            <div class="mb-6 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                @forelse($cartItems as $item)
                                <div class="flex gap-3 mb-4 last:mb-0">
                                    <div class="w-12 h-12 rounded-lg bg-slate-800 flex-shrink-0 overflow-hidden border border-white/5">
                                        <img src="{{ isset($item['foto']) ? asset('storage/' . $item['foto']) : 'https://via.placeholder.com/48' }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-white truncate">{{ $item['nama'] ?? 'Produk' }}</div>
                                        <div class="text-xs text-slate-400">{{ $item['qty'] }} x Rp{{ number_format($item['harga'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="text-sm font-semibold text-white">
                                        Rp{{ number_format(($item['harga'] * $item['qty']), 0, ',', '.') }}
                                    </div>
                                </div>
                                @empty
                                <div class="text-center text-slate-500 text-sm">Keranjang kosong</div>
                                @endforelse
                            </div>
                            
                            <div class="border-t border-white/10 my-4"></div>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-slate-400">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-slate-400">
                                    <span>Biaya Pengiriman</span>
                                    <span id="displayShippingCost" class="text-white font-medium">Gratis</span>
                                </div>
                                <div class="flex justify-between text-slate-400">
                                    <span>Biaya Layanan</span>
                                    <span>Rp 0</span>
                                </div>
                                <div class="border-t border-white/10 pt-3 flex justify-between items-center">
                                    <span class="font-bold text-white">Total Bayar</span>
                                    <span class="text-2xl font-bold text-violet-400" id="displayTotal">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <button type="submit" 
                                    class="w-full btn-primary flex items-center justify-center gap-2 group">
                                <span>Bayar Sekarang</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            
                            <p class="text-xs text-center text-slate-500 mt-4">
                                Dengan membayar, Anda menyetujui Syarat & Ketentuan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const shippingInputs = document.querySelectorAll('input[name="shipping_method"]');
        const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        const distanceSection = document.getElementById('distanceSection');
        const packageSizeSection = document.getElementById('packageSizeSection');
        const addressSection = document.getElementById('addressSection');
        const bankSection = document.getElementById('bankSection');
        const distanceInput = document.getElementById('distanceInput');
        const packageSizeInputs = document.querySelectorAll('input[name="package_size"]');
        
        const displayShipping = document.getElementById('displayShippingCost');
        const displayTotal = document.getElementById('displayTotal');
        const baseTotal = {{ $total }};

        // Pricing Rates from Controller (Injected)
        const SHIPPING_RATES = {
            in_city: {
                base_price: 15000,
                per_km: 2500
            },
            out_city: {
                base_price: 25000,
                per_km: 5000,
                size_multiplier: {
                    small: 1,
                    medium: 1.5,
                    large: 2.5
                }
            }
        };

        // Initialize UI State
        function updateUI() {
            const method = document.querySelector('input[name="shipping_method"]:checked').value;
            
            // Toggle Sections
            if (method === 'pickup') {
                distanceSection.classList.add('hidden');
            } else {
                distanceSection.classList.remove('hidden');
                
                // Toggle size section
                if (method === 'out_city') {
                    packageSizeSection.classList.remove('hidden');
                } else {
                    packageSizeSection.classList.add('hidden');
                }
            }

            calculateTotal();
        }

        // Calculate Cost
        function calculateTotal() {
            const method = document.querySelector('input[name="shipping_method"]:checked').value;
            let shippingCost = 0;
            let shippingText = 'Gratis';

            if (method !== 'pickup') {
                const distance = parseFloat(distanceInput.value) || 0;
                
                if (distance > 0) {
                    if (method === 'in_city') {
                        shippingCost = SHIPPING_RATES.in_city.base_price + (distance * SHIPPING_RATES.in_city.per_km);
                    } else if (method === 'out_city') {
                        const size = document.querySelector('input[name="package_size"]:checked').value;
                        const multiplier = SHIPPING_RATES.out_city.size_multiplier[size];
                        shippingCost = (SHIPPING_RATES.out_city.base_price + (distance * SHIPPING_RATES.out_city.per_km)) * multiplier;
                    }
                    shippingText = 'Rp ' + Math.ceil(shippingCost).toLocaleString('id-ID');
                } else {
                    shippingText = '-';
                }
            }

            // Update Displays
            displayShipping.textContent = shippingText;
            displayTotal.textContent = 'Rp ' + Math.ceil(baseTotal + shippingCost).toLocaleString('id-ID');
            
            // Update prices in labels
            // (Optional: update helper texts dynamically if needed)
        }

        // Payment Method Toggle
        function updatePayment() {
            const method = document.querySelector('input[name="payment_method"]:checked').value;
            if(method === 'bank') {
                bankSection.classList.remove('hidden');
            } else {
                bankSection.classList.add('hidden');
            }
        }

        // Listeners
        shippingInputs.forEach(input => input.addEventListener('change', updateUI));
        paymentInputs.forEach(input => input.addEventListener('change', updatePayment));
        distanceInput.addEventListener('input', calculateTotal);
        packageSizeInputs.forEach(input => input.addEventListener('change', calculateTotal));

        // Initial Run
        updateUI();
        updatePayment();

        // Validation
        window.validateCheckoutForm = function() {
            const recipientName = document.querySelector('input[name="recipient_name"]').value.trim();
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const shippingMethod = document.querySelector('input[name="shipping_method"]:checked').value;
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

            if (!recipientName) { window.showAlert({type:'warning', message:'Nama penerima wajib diisi'}); return false; }
            if (!phone) { window.showAlert({type:'warning', message:'Nomor telepon wajib diisi'}); return false; }

            if (shippingMethod !== 'pickup') {
                const distance = parseFloat(distanceInput.value);
                const sAddress = document.getElementById('shippingAddress').value.trim();
                const city = document.getElementById('city').value.trim();
                
                if (!distance || distance <= 0) { window.showAlert({type:'warning', message:'Jarak pengiriman wajib diisi'}); return false; }
                if (!sAddress) { window.showAlert({type:'warning', message:'Alamat lengkap wajib diisi'}); return false; }
                if (!city) { window.showAlert({type:'warning', message:'Kota/Kabupaten wajib diisi'}); return false; }
            }

            if (paymentMethod === 'bank' && !document.getElementById('bankSelect').value) {
                window.showAlert({type:'warning', message:'Silakan pilih bank tujuan'}); return false;
            }

            return true;
        }

        // Submit Handler (Global)
        window.submitCheckout = function() {
            alert('Tombol diklik! Memulai validasi...'); // DEBUG - hapus setelah testing
            try {
                console.log('Submitting checkout...');
                if (window.validateCheckoutForm()) {
                    console.log('Validation passed, submitting form...');
                    document.getElementById('checkoutForm').submit();
                } else {
                    console.log('Validation failed');
                }
            } catch (error) {
                console.error('Checkout error:', error);
                alert('Error: ' + error.message); // DEBUG
                window.showAlert({type:'error', message:'Terjadi kesalahan: ' + error.message});
            }
        }
    });
</script>
