<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    @vite(['resources/css/app.css'])
    <style>
        /* Minimal print styles to ensure visibility */
        body { background: #fff; color: #111827; font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; padding: 20px; }
        #invoice { max-width: 800px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 6px; }
        thead th { border-bottom: 1px solid #e5e7eb; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div id="invoice">
        <div style="display:flex;justify-content:space-between;margin-bottom:16px;">
            <div>
                <h2 style="margin:0 0 6px 0;">INVOICE</h2>
                <div style="color:#6b7280;">{{ now()->format('d/m/Y') }}</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:12px;color:#6b7280;">No. Order:</div>
                <div style="font-weight:700;color:#4f46e5;">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;margin-bottom:18px;">
            <div style="width:48%;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:6px;">Info Penerima:</div>
                <div>
                    <div style="font-weight:600;">{{ $order->recipient_name }}</div>
                    <div style="margin-top:6px;color:#6b7280;">{!! nl2br(e($order->shipping_address)) !!}</div>
                    @if($order->phone)
                        <div style="margin-top:6px;">{{ $order->phone }}</div>
                    @endif
                </div>
            </div>
            <div style="width:48%;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:6px;">Detail Pengiriman & Pembayaran:</div>
                <div style="font-size:14px;line-height:1.6;">
                    <div>Metode: <strong>{{ 
                        $order->shipping_method === 'pickup' ? 'Ambil Sendiri' :
                        ($order->shipping_method === 'in_city' ? 'Dikirim Dalam Kota' : 'Dikirim Luar Kota')
                    }}</strong></div>
                    @if($order->shipping_method !== 'pickup')
                        <div style="margin-top:6px;">Jarak: <strong>{{ $order->distance_km }} km</strong></div>
                        <div style="margin-top:6px;">Ukuran: <strong>{{ 
                            $order->meta['package_size'] === 'small' ? 'Kecil' :
                            ($order->meta['package_size'] === 'medium' ? 'Sedang' : 'Besar')
                        }}</strong></div>
                    @endif
                    <div style="margin-top:6px;">Status: <strong>{{ ucfirst($order->status) }}</strong></div>
                    <div style="margin-top:6px;">Pembayaran: <strong>{{ 
                        $order->payment_method === 'cash' ? 'Bayar Tunai di Tempat' :
                        ($order->payment_method === 'card' ? 'Kartu ' . ucfirst($order->meta['card_type'] ?? 'Debit') : 'Transfer ' . strtoupper($order->meta['bank_name'] ?? 'BCA'))
                    }}</strong></div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">Rp{{ number_format($item->subtotal / max(1, $item->qty),0,',','.') }}</td>
                    <td class="text-right">Rp{{ number_format($item->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:18px;">
            <div style="display:flex;justify-content:space-between;padding:6px 0;">
                <div>Subtotal</div>
                <div>Rp{{ number_format($order->items->sum('subtotal'),0,',','.') }}</div>
            </div>
            <div style="display:flex;justify-content:space-between;padding:6px 0;">
                <div>Ongkos Kirim</div>
                <div>{{ $order->shipping_method === 'pickup' ? 'Gratis' : 'Rp' . number_format($order->shipping_cost, 0, ',', '.') }}</div>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;font-weight:700;font-size:18px;">
                <div>Total</div>
                <div>Rp{{ number_format($order->total,0,',','.') }}</div>
            </div>
        </div>

        <div style="margin-top:20px;color:#6b7280;">Terima kasih atas pesanan Anda.</div>
    </div>

    <script>
        // Trigger print after a short delay to allow styles to load
        window.addEventListener('load', function(){
            setTimeout(function(){ window.print(); }, 250);
        });
    </script>
</body>
</html>
