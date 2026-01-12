<!DOCTYPE html>
<html>
<head>
    <title>Thermal Print - Order #{{ $order->id }}</title>
    <meta charset="UTF-8">
    <style>
        @media print {
            @page {
                size: 58mm auto;
                margin: 0;
                padding: 2mm;
            }
            body {
                width: 58mm;
                margin: 0;
                padding: 2mm;
                font-family: 'Courier New', monospace;
                font-size: 12px;
                line-height: 1.2;
            }
            .no-print { display: none !important; }
            .break-after { page-break-after: always; }
        }
        body {
            width: 58mm;
            margin: 0;
            padding: 2mm;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        .divider {
            border-bottom: 1px dashed #000;
            margin: 3px 0;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .item-name {
            flex: 2;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .item-qty {
            flex: 1;
            text-align: center;
        }
        .item-price {
            flex: 2;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="text-center bold">TOKO ANDA</div>
    <div class="text-center">Jl. Alamat Toko No. 123</div>
    <div class="text-center">Telp: 08123456789</div>
    <div class="divider"></div>
    
    <div class="bold">INVOICE: #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
    <div>TANGGAL: {{ $order->created_at->format('d/m/Y H:i') }}</div>
    <div>KASIR: {{ $order->user->name ?? 'Customer' }}</div>
    <div class="divider"></div>
    
    <div class="bold">PENERIMA:</div>
    <div>{{ $order->recipient_name }}</div>
    <div style="font-size: 10px;">{{ $order->shipping_address }}</div>
    @if($order->phone)<div>Telp: {{ $order->phone }}</div>@endif
    <div class="divider"></div>
    
    <!-- Items Header -->
    <div class="item-row bold">
        <div class="item-name">PRODUK</div>
        <div class="item-qty">QTY</div>
        <div class="item-price">HARGA</div>
    </div>
    <div class="divider"></div>
    
    <!-- Items -->
    @foreach($order->items as $item)
    <div class="item-row">
        <div class="item-name" style="font-size: 10px;">{{ substr($item->nama, 0, 15) }}{{ strlen($item->nama) > 15 ? '...' : '' }}</div>
        <div class="item-qty" style="font-size: 10px;">{{ $item->qty }}</div>
        <div class="item-price" style="font-size: 10px;">{{ number_format($item->subtotal/$item->qty,0,',','.') }}</div>
    </div>
    <div class="item-row" style="font-size: 10px;">
        <div class="item-name">Subtotal:</div>
        <div class="item-qty"></div>
        <div class="item-price">{{ number_format($item->subtotal,0,',','.') }}</div>
    </div>
    @endforeach
    
    <div class="divider"></div>
    
    <!-- Totals -->
    <div class="item-row">
        <div class="item-name">Subtotal:</div>
        <div class="item-qty"></div>
        <div class="item-price">{{ number_format($order->items->sum('subtotal'),0,',','.') }}</div>
    </div>
    <div class="item-row">
        <div class="item-name">Ongkir:</div>
        <div class="item-qty"></div>
        <div class="item-price">
            @if($order->shipping_method == 'pickup')
                GRATIS
            @elseif($order->shipping_method == 'express')
                {{ number_format(50000,0,',','.') }}
            @else
                {{ number_format(20000,0,',','.') }}
            @endif
        </div>
    </div>
    <div class="item-row bold">
        <div class="item-name">TOTAL:</div>
        <div class="item-qty"></div>
        <div class="item-price">{{ number_format($order->total,0,',','.') }}</div>
    </div>
    
    <div class="divider"></div>
    
    <div class="bold">PEMBAYARAN: 
        @if($order->payment_method == 'cash')
            TUNAI
        @elseif($order->payment_method == 'mock_card')
            KARTU
        @else
            TRANSFER
        @endif
    </div>
    
    <div class="text-center bold" style="margin-top: 10px;">TERIMA KASIH</div>
    <div class="text-center" style="font-size: 10px;">Barang sudah dibeli</div>
    <div class="text-center" style="font-size: 10px;">tidak dapat ditukar</div>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px; margin: 5px;">Print Thermal</button>
        <button onclick="window.close()" style="padding: 10px; margin: 5px;">Tutup</button>
    </div>

    <script>
        // Auto print ketika halaman loaded
        window.onload = function() {
            // setTimeout(function() {
            //     window.print();
            // }, 500);
        };
    </script>
</body>
</html>