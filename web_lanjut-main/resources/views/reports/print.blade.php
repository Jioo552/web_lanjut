<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
        }

        .container {
            width: 210mm;
            height: 297mm;
            background: white;
            margin: 10mm auto;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .header p {
            font-size: 14px;
            color: #7f8c8d;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .summary-card.green {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .summary-card.blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .summary-card.orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .summary-card p {
            font-size: 12px;
            margin-bottom: 5px;
            opacity: 0.9;
        }

        .summary-card .value {
            font-size: 16px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: left;
            border: 1px solid #333;
        }

        td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 11px;
            color: #7f8c8d;
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }

        @media print {
            body {
                background: white;
            }

            .container {
                margin: 0;
                padding: 20mm;
                width: 100%;
                height: auto;
                box-shadow: none;
            }

            .page-break {
                page-break-after: always;
            }
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }

        .order-item {
            margin-bottom: 10px;
            padding: 8px;
            background: #f9f9f9;
            border-left: 3px solid #667eea;
        }

        .order-item-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .order-item-detail {
            font-size: 11px;
            color: #666;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- HEADER --}}
        <div class="header">
            <h1>📊 {{ $title }}</h1>
            <p>Laporan Transaksi Penjualan</p>
            <p>Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="summary-cards">
            <div class="summary-card">
                <p>Total Pesanan</p>
                <div class="value">{{ $summary['total_orders'] }}</div>
            </div>
            <div class="summary-card blue">
                <p>Total Pendapatan</p>
                <div class="value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card green">
                <p>Rata-rata Order</p>
                <div class="value">Rp {{ number_format($summary['avg_order_value'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card orange">
                <p>Ongkos Kirim</p>
                <div class="value">Rp {{ number_format($summary['total_shipping'], 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- DETAIL ORDERS --}}
        <div class="section-title">📋 Detail Transaksi</div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Ongkir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $key => $order)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d/m/Y') }}</td>
                        <td>
                            @foreach($order->items as $item)
                                <span>{{ $item->nama }} ({{ $item->qty }})</span><br>
                            @endforeach
                        </td>
                        <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- FOOTER --}}
        <div class="footer">
            <p>Laporan ini dibuat secara otomatis dari sistem</p>
            <p>&copy; {{ date('Y') }} - Toko Online</p>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.print();
    </script>
</body>
</html>
