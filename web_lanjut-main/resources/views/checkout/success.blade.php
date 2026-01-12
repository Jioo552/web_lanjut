<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Pembayaran Berhasil</h2>
            <div class="text-sm text-gray-500">Order #{{ $order->id }}</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Print-friendly invoice -->
            <div class="glass-card p-6" id="invoice">
                <!-- Header with Logo and Invoice Info -->
                <div class="flex items-start justify-between mb-8 print:border-b print:pb-4">
                    <div>
                        <div class="text-2xl font-bold text-gray-900">INVOICE</div>
                        <div class="text-sm text-gray-600 mt-1">{{ now()->format('d/m/Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium">No. Order:</div>
                        <div class="text-lg font-bold text-indigo-600">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>

                <!-- Billing & Shipping Info -->
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-2">Info Penerima:</div>
                        <div class="text-sm">
                            <div class="font-medium">{{ $order->recipient_name }}</div>
                            <div class="mt-1 text-gray-600">{!! nl2br(e($order->shipping_address)) !!}</div>
                            @if($order->phone)
                                <div class="mt-1">{{ $order->phone }}</div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-2">Detail Pengiriman & Pembayaran:</div>
                        <div class="text-sm space-y-1">
                            <!-- Shipping Method -->
                            <div>Metode: <span class="font-medium">{{ 
                                $order->shipping_method === 'pickup' ? 'Ambil Sendiri' :
                                ($order->shipping_method === 'in_city' ? 'Dikirim Dalam Kota' : 'Dikirim Luar Kota')
                            }}</span></div>
                            
                            <!-- Distance & Package Size -->
                            @if($order->shipping_method !== 'pickup')
                                <div>Jarak: <span class="font-medium">{{ $order->distance_km }} km</span></div>
                                <div>Ukuran Barang: <span class="font-medium">{{ 
                                    $order->meta['package_size'] === 'small' ? 'Kecil' :
                                    ($order->meta['package_size'] === 'medium' ? 'Sedang' : 'Besar')
                                }}</span></div>
                            @endif
                            
                            <div>Status: <span class="font-medium capitalize">{{ $order->status }}</span></div>
                            
                            <!-- Payment Method -->
                            <div>Pembayaran: <span class="font-medium">{{ 
                                $order->payment_method === 'cash' ? 'Bayar Tunai di Tempat' :
                                ($order->payment_method === 'card' ? 'Kartu ' . ucfirst($order->meta['card_type'] ?? 'Debit') : 'Transfer ' . strtoupper($order->meta['bank_name'] ?? 'BCA'))
                            }}</span></div>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <table class="w-full mb-8">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Produk</th>
                            <th class="text-center py-2">Qty</th>
                            <th class="text-right py-2">Harga</th>
                            <th class="text-right py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($order->items as $item)
                            <tr class="border-b">
                                <td class="py-3">{{ $item->nama }}</td>
                                <td class="py-3 text-center">{{ $item->qty }}</td>
                                <td class="py-3 text-right">Rp{{ number_format($item->subtotal / $item->qty,0,',','.') }}</td>
                                <td class="py-3 text-right font-medium">Rp{{ number_format($item->subtotal,0,',','.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Totals -->
                <div class="mb-8">
                    <div class="flex justify-between py-2 text-sm">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($order->items->sum('subtotal'),0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm">
                        <span>Ongkos Kirim</span>
                        <span>{{ $order->shipping_method === 'pickup' ? 'Gratis' : 'Rp' . number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-lg font-bold">
                        <span>Total</span>
                        <span>Rp{{ number_format($order->total,0,',','.') }}</span>
                    </div>
                </div>

                <!-- Note -->
                <div class="text-sm text-gray-600 mb-8">
                    <p>Terima kasih atas pesanan Anda. {{ $order->payment_method === 'cash' ? 'Silahkan ambil pesanan Anda di toko kami dengan membawa bukti pesanan ini.' : 'Kami akan memproses pesanan Anda secepatnya.' }}</p>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 print:hidden">
                    <a href="{{ route('produk.index') }}" class="glass-button">Kembali Belanja</a>
                    <a href="{{ route('checkout.print-nota', ['order' => $order->id]) }}" target="_blank" class="glass-button">Print Nota</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            /* Hide non-invoice elements when printing */
            body * {
                visibility: hidden;
            }
            #invoice, #invoice * {
                visibility: visible;
            }
            #invoice {
                position: absolute;
                left: 0;
                top: 0;
                display: block !important;
                width: 100%;
            }
            .glass-card {
                box-shadow: none !important;
                border: none !important;
            }
            .print\\:border-b {
                border-bottom-width: 1px !important;
            }
            .print\\:pb-4 {
                padding-bottom: 1rem !important;
            }
            .print\\:hidden {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
