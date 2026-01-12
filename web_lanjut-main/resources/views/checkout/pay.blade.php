<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Pembayaran</h2>
            <div class="text-sm text-gray-500">Order #{{ $order->id }}</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-card p-6">
                    <h3 class="text-lg font-semibold mb-4">Pilih Metode Pembayaran</h3>
                    <form id="paymentForm" action="{{ route('checkout.callback', ['order' => $order->id]) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                <input type="radio" name="action" value="pay" checked class="mt-1">
                                <div>
                                    <div class="font-semibold">Bayar Sekarang (Mock)</div>
                                    <div class="text-sm text-gray-500">Gunakan kartu atau metode online lainnya.</div>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                <input type="radio" name="action" value="cancel" class="mt-1">
                                <div>
                                    <div class="font-semibold">Batalkan Pembayaran</div>
                                    <div class="text-sm text-gray-500">Kembali ke halaman pesanan atau pilih metode lain.</div>
                                </div>
                            </label>
                        </div>

                        <div class="mt-6">
                            <button type="submit" id="payNowBtn" class="glass-button w-full">Bayar Sekarang</button>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-6">
                    <h3 class="text-lg font-semibold mb-4">Ringkasan Order</h3>
                    <div class="text-sm text-gray-600 mb-2">Total yang harus dibayar</div>
                    <div class="text-2xl font-extrabold text-indigo-600 mb-4">Rp{{ number_format($order->total,0,',','.') }}</div>

                    <div class="text-sm text-gray-500 mb-2">Status: <span class="font-semibold capitalize">{{ $order->status }}</span></div>
                    <p class="text-sm text-gray-500">Anda akan diarahkan ke halaman konfirmasi setelah pembayaran.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function(){
        const form = document.getElementById('paymentForm');
        const btn = document.getElementById('payNowBtn');
        form.addEventListener('submit', function(e){
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });
    });
    </script>
</x-app-layout>
